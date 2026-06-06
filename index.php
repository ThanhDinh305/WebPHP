<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';
requireLogin();

$db = getDB();

// Thống kê tổng quan
$totalRevenue   = $db->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE status='delivered'")->fetchColumn();
$totalOrders    = $db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalCustomers = $db->query("SELECT COUNT(*) FROM customers")->fetchColumn();
$totalProducts  = $db->query("SELECT COUNT(*) FROM products")->fetchColumn();
$pendingOrders  = $db->query("SELECT COUNT(*) FROM orders WHERE status='pending'")->fetchColumn();

// Doanh thu 7 ngày gần nhất
$revenue7 = $db->query("
  SELECT DATE(created_at) AS d, COALESCE(SUM(total),0) AS rev
  FROM orders
  WHERE status='delivered' AND created_at >= CURDATE() - INTERVAL 6 DAY
  GROUP BY DATE(created_at)
  ORDER BY d ASC
")->fetchAll();

$labels7 = []; $data7 = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-{$i} day"));
    $labels7[] = date('d/m', strtotime($date));
    $found = array_filter($revenue7, fn($r) => $r['d'] === $date);
    $data7[] = $found ? (int)array_values($found)[0]['rev'] : 0;
}

// Phân bố trạng thái đơn hàng
$statusData = $db->query("SELECT status, COUNT(*) AS cnt FROM orders GROUP BY status")->fetchAll();

$statusLabels = []; $statusCounts = [];
foreach ($statusData as $s) {
    $statusLabels[] = match($s['status']) {
        'pending'    => 'Chờ xử lý',
        'processing' => 'Đang xử lý',
        'shipped'    => 'Đang giao',
        'delivered'  => 'Đã giao',
        'cancelled'  => 'Đã hủy',
        default      => $s['status']
    };
    $statusCounts[] = (int)$s['cnt'];
}

// Đơn hàng mới nhất
$latestOrders = $db->query("
  SELECT o.*, c.name AS customer_name
  FROM orders o JOIN customers c ON o.customer_id = c.id
  ORDER BY o.created_at DESC LIMIT 8
")->fetchAll();

function fmtPrice($v): string {
    return number_format($v, 0, ',', '.') . '₫';
}

function statusBadge(string $s): string {
    $map = [
        'pending'    => ['badge-pending',    'Chờ xử lý'],
        'processing' => ['badge-processing', 'Đang xử lý'],
        'shipped'    => ['badge-shipped',    'Đang giao'],
        'delivered'  => ['badge-delivered',  'Đã giao'],
        'cancelled'  => ['badge-cancelled',  'Đã hủy'],
    ];
    [$cls, $lbl] = $map[$s] ?? ['badge-pending', $s];
    return "<span class='badge {$cls}'>{$lbl}</span>";
}

// Lời chào theo giờ
$hour = (int)date('H');
if ($hour < 12)      $greeting = 'Chào buổi sáng';
elseif ($hour < 18)  $greeting = 'Chào buổi chiều';
else                 $greeting = 'Chào buổi tối';
$adminName = currentAdmin()['name'] ?? 'Admin';

$pageTitle = 'Thống kê';
include __DIR__ . '/includes/header.php';
include __DIR__ . '/pages/views/dashboard_view.php';
