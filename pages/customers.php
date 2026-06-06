<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
requireLogin();

$db  = getDB();
$msg = '';
$err = '';

// DELETE
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $db->prepare("DELETE FROM customers WHERE id=?")->execute([$id]);
    $msg = 'Đã xóa khách hàng!';
}

// ADD / EDIT
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id      = (int)($_POST['id'] ?? 0);
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if (!$name || !$email) {
        $err = 'Họ tên và email là bắt buộc!';
    } else {
        if ($id > 0) {
            $db->prepare("UPDATE customers SET name=?,email=?,phone=?,address=? WHERE id=?")
               ->execute([$name,$email,$phone,$address,$id]);
            $msg = 'Cập nhật khách hàng thành công!';
        } else {
            try {
                $db->prepare("INSERT INTO customers (name,email,phone,address) VALUES (?,?,?,?)")
                   ->execute([$name,$email,$phone,$address]);
                $msg = 'Thêm khách hàng thành công!';
            } catch (PDOException $e) {
                $err = 'Email đã tồn tại!';
            }
        }
    }
}

$search = trim($_GET['q'] ?? '');
$sql    = "SELECT c.*, (SELECT COUNT(*) FROM orders o WHERE o.customer_id=c.id) AS order_count FROM customers c WHERE 1=1";
$params = [];
if ($search) { $sql .= " AND (c.name LIKE ? OR c.email LIKE ? OR c.phone LIKE ?)"; $params = array_fill(0,3,"%$search%"); }
$sql .= " ORDER BY c.created_at DESC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$customers = $stmt->fetchAll();

$editCustomer = null;
if (isset($_GET['edit'])) {
    $stmt2 = $db->prepare("SELECT * FROM customers WHERE id=?");
    $stmt2->execute([(int)$_GET['edit']]);
    $editCustomer = $stmt2->fetch();
}

$pageTitle = 'Khách hàng';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/views/customers_view.php';
