<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
requireLogin();

$db  = getDB();
$id  = (int)($_GET['id'] ?? 0);
$msg = '';

if (!$id) { header('Location: /order-management/pages/orders.php'); exit; }

// Update status
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['status'])) {
    $allowed = ['pending','processing','shipped','delivered','cancelled'];
    $status  = $_POST['status'];
    if (in_array($status, $allowed)) {
        $db->prepare("UPDATE orders SET status=? WHERE id=?")->execute([$status, $id]);
        $msg = 'Cập nhật trạng thái thành công!';
    }
}

// Fetch order + customer info
$stmt = $db->prepare("SELECT o.*, c.name AS customer_name, c.email AS customer_email, c.phone AS customer_phone, c.address AS customer_address FROM orders o JOIN customers c ON o.customer_id=c.id WHERE o.id=?");
$stmt->execute([$id]);
$order = $stmt->fetch();

if (!$order) { header('Location: /order-management/pages/orders.php'); exit; }

// Fetch order items
$items = $db->prepare("SELECT oi.*, p.name AS product_name, p.category FROM order_items oi JOIN products p ON oi.product_id=p.id WHERE oi.order_id=?");
$items->execute([$id]);
$items = $items->fetchAll();

function fmtPrice($v): string { return number_format($v,0,',','.') . '₫'; }
function statusBadge(string $s): string {
    $map = ['pending'=>['badge-pending','Chờ xử lý'],'processing'=>['badge-processing','Đang xử lý'],
            'shipped'=>['badge-shipped','Đang giao'],'delivered'=>['badge-delivered','Đã giao'],'cancelled'=>['badge-cancelled','Đã hủy']];
    [$cls,$lbl] = $map[$s] ?? ['badge-pending',$s];
    return "<span class='badge {$cls}'>{$lbl}</span>";
}

$pageTitle = "Chi tiết đơn #$id";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/views/order_detail_view.php';
