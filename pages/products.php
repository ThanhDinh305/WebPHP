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
    $db->prepare("DELETE FROM products WHERE id=?")->execute([$id]);
    $msg = 'Đã xóa sản phẩm!';
}

// ADD / EDIT
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id   = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $price= (int)str_replace([',','.'], '', $_POST['price'] ?? 0);
    $stock= (int)($_POST['stock'] ?? 0);
    $cat  = trim($_POST['category'] ?? '');

    if (!$name) { $err = 'Tên sản phẩm không được trống!'; }
    else {
        if ($id > 0) {
            $db->prepare("UPDATE products SET name=?,description=?,price=?,stock=?,category=? WHERE id=?")
               ->execute([$name,$desc,$price,$stock,$cat,$id]);
            $msg = 'Cập nhật sản phẩm thành công!';
        } else {
            $db->prepare("INSERT INTO products (name,description,price,stock,category) VALUES (?,?,?,?,?)")
               ->execute([$name,$desc,$price,$stock,$cat]);
            $msg = 'Thêm sản phẩm thành công!';
        }
    }
}

// Search & Filter
$search    = trim($_GET['q'] ?? '');
$catFilter = trim($_GET['cat'] ?? '');

$sql = "SELECT * FROM products WHERE 1=1";
$params = [];
if ($search)    { $sql .= " AND name LIKE ?";     $params[] = "%$search%"; }
if ($catFilter) { $sql .= " AND category=?";      $params[] = $catFilter; }
$sql .= " ORDER BY created_at DESC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$categories = $db->query("SELECT DISTINCT category FROM products WHERE category IS NOT NULL AND category!='' ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);

// Edit prefill
$editProduct = null;
if (isset($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM products WHERE id=?");
    $stmt->execute([(int)$_GET['edit']]);
    $editProduct = $stmt->fetch();
}

$pageTitle = 'Sản phẩm';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/views/products_view.php';
