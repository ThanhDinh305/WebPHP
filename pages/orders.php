<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
requireLogin();

$db  = getDB();
$msg = '';
$err = '';

function fmtPrice($v): string { return number_format($v,0,',','.') . '₫'; }
function statusBadge(string $s): string {
    $map = ['pending'=>['badge-pending','Chờ xử lý'],'processing'=>['badge-processing','Đang xử lý'],
            'shipped'=>['badge-shipped','Đang giao'],'delivered'=>['badge-delivered','Đã giao'],'cancelled'=>['badge-cancelled','Đã hủy']];
    [$cls,$lbl] = $map[$s] ?? ['badge-pending',$s];
    return "<span class='badge {$cls}'>{$lbl}</span>";
}

// DELETE
if (isset($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    // Hoàn lại stock trước khi xóa
    $oldItems = $db->prepare("SELECT product_id, quantity FROM order_items WHERE order_id=?");
    $oldItems->execute([$delId]);
    foreach ($oldItems->fetchAll() as $oi) {
        $db->prepare("UPDATE products SET stock=stock+? WHERE id=?")->execute([$oi['quantity'], $oi['product_id']]);
    }
    $db->prepare("DELETE FROM orders WHERE id=?")->execute([$delId]);
    $msg = 'Đã xóa đơn hàng!';
}

// UPDATE ORDER (sửa đơn hàng)
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['update_order'])) {
    $oid    = (int)$_POST['order_id'];
    $cid    = (int)$_POST['customer_id'];
    $note   = trim($_POST['note'] ?? '');
    $pids   = $_POST['product_id'] ?? [];
    $qtys   = $_POST['quantity']   ?? [];
    $prices = $_POST['unit_price'] ?? [];

    if (!$oid || !$cid || empty($pids)) {
        $err = 'Vui lòng chọn khách hàng và ít nhất 1 sản phẩm!';
    } else {
        // Hoàn lại stock các item cũ
        $oldItems = $db->prepare("SELECT product_id, quantity FROM order_items WHERE order_id=?");
        $oldItems->execute([$oid]);
        foreach ($oldItems->fetchAll() as $oi) {
            $db->prepare("UPDATE products SET stock=stock+? WHERE id=?")->execute([$oi['quantity'], $oi['product_id']]);
        }
        // Xóa items cũ
        $db->prepare("DELETE FROM order_items WHERE order_id=?")->execute([$oid]);

        // Tính total & chèn items mới
        $total = 0;
        $items = [];
        foreach ($pids as $i => $pid) {
            $pid    = (int)$pid;
            $qty    = max(1, (int)($qtys[$i] ?? 1));
            $uprice = (int)($prices[$i] ?? 0);
            if ($pid && $uprice) {
                $items[] = [$pid, $qty, $uprice];
                $total  += $qty * $uprice;
            }
        }
        if (empty($items)) {
            $err = 'Không có sản phẩm hợp lệ!';
        } else {
            $ins = $db->prepare("INSERT INTO order_items (order_id,product_id,quantity,price) VALUES (?,?,?,?)");
            foreach ($items as [$pid,$qty,$uprice]) {
                $ins->execute([$oid,$pid,$qty,$uprice]);
                $db->prepare("UPDATE products SET stock=stock-? WHERE id=? AND stock>=?")->execute([$qty,$pid,$qty]);
            }
            $db->prepare("UPDATE orders SET customer_id=?, total=?, note=? WHERE id=?")
               ->execute([$cid, $total, $note, $oid]);
            $msg = "Cập nhật đơn hàng #$oid thành công!";
        }
    }
}

// UPDATE STATUS
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['update_status'])) {
    $oid    = (int)$_POST['order_id'];
    $status = $_POST['status'];
    $allowed = ['pending','processing','shipped','delivered','cancelled'];
    if (in_array($status, $allowed)) {
        $db->prepare("UPDATE orders SET status=? WHERE id=?")->execute([$status,$oid]);
        $msg = 'Cập nhật trạng thái thành công!';
    }
}

// CREATE NEW ORDER
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['create_order'])) {
    $cid    = (int)$_POST['customer_id'];
    $note   = trim($_POST['note'] ?? '');
    $pids   = $_POST['product_id'] ?? [];
    $qtys   = $_POST['quantity'] ?? [];
    $prices = $_POST['unit_price'] ?? [];

    if (!$cid || empty($pids)) {
        $err = 'Vui lòng chọn khách hàng và ít nhất 1 sản phẩm!';
    } else {
        $total = 0;
        $items = [];
        foreach ($pids as $i => $pid) {
            $pid    = (int)$pid;
            $qty    = max(1, (int)($qtys[$i] ?? 1));
            $uprice = (int)($prices[$i] ?? 0);
            if ($pid && $uprice) {
                $items[] = [$pid, $qty, $uprice];
                $total  += $qty * $uprice;
            }
        }
        if (empty($items)) {
            $err = 'Không có sản phẩm hợp lệ!';
        } else {
            $db->prepare("INSERT INTO orders (customer_id,total,note) VALUES (?,?,?)")
               ->execute([$cid,$total,$note]);
            $oid = $db->lastInsertId();
            $ins = $db->prepare("INSERT INTO order_items (order_id,product_id,quantity,price) VALUES (?,?,?,?)");
            foreach ($items as [$pid,$qty,$uprice]) {
                $ins->execute([$oid,$pid,$qty,$uprice]);
                $db->prepare("UPDATE products SET stock=stock-? WHERE id=? AND stock>=?")->execute([$qty,$pid,$qty]);
            }
            $msg = "Tạo đơn hàng #$oid thành công!";
        }
    }
}

// Filters
$statusFilter = $_GET['status'] ?? '';
$search       = trim($_GET['q'] ?? '');

$sql = "SELECT o.*, c.name AS customer_name FROM orders o JOIN customers c ON o.customer_id=c.id WHERE 1=1";
$params = [];
if ($statusFilter) { $sql .= " AND o.status=?";                    $params[] = $statusFilter; }
if ($search)       { $sql .= " AND (c.name LIKE ? OR o.id LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; }
$sql .= " ORDER BY o.created_at DESC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

$statusCounts = $db->query("SELECT status, COUNT(*) AS cnt FROM orders GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);
$customers    = $db->query("SELECT id,name FROM customers ORDER BY name")->fetchAll();
$products     = $db->query("SELECT id,name,price,stock FROM products ORDER BY name")->fetchAll();

// Lấy dữ liệu đơn hàng cần sửa (nếu có)
$editOrder = null;
$editItems = [];
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $es = $db->prepare("SELECT * FROM orders WHERE id=?");
    $es->execute([$editId]);
    $editOrder = $es->fetch();
    if ($editOrder) {
        $ei = $db->prepare("SELECT oi.*, p.name AS product_name FROM order_items oi JOIN products p ON oi.product_id=p.id WHERE oi.order_id=?");
        $ei->execute([$editId]);
        $editItems = $ei->fetchAll();
    }
}

$pageTitle = 'Đơn hàng';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/views/orders_view.php';
