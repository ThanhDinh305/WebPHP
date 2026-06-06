<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$navItems = [
    ['icon' => 'fas fa-chart-pie',       'label' => 'Thống kê',      'href' => '/order-management/index.php',           'match' => 'index.php'],
    ['icon' => 'fas fa-shopping-cart',   'label' => 'Đơn hàng',       'href' => '/order-management/pages/orders.php',    'match' => 'orders.php'],
    ['icon' => 'fas fa-box',             'label' => 'Sản phẩm',       'href' => '/order-management/pages/products.php',  'match' => 'products.php'],
    ['icon' => 'fas fa-users',           'label' => 'Khách hàng',     'href' => '/order-management/pages/customers.php', 'match' => 'customers.php'],
];

// Get pending orders count for badge
$pendingCount = 0;
try {
    $pendingCount = getDB()->query("SELECT COUNT(*) FROM orders WHERE status='pending'")->fetchColumn();
} catch(Exception $e) {}
?>
<nav class="sidebar" id="sidebar">
  <div class="sidebar-header">
    <div class="sidebar-logo">
      <span class="logo-icon">TD</span>
      <span class="logo-text">ThanhDinh</span>
    </div>
  </div>
  <ul class="nav-list">
    <?php foreach ($navItems as $item): ?>
    <li class="nav-item <?= $currentPage === $item['match'] ? 'active' : '' ?>">
      <a href="<?= $item['href'] ?>" class="nav-link">
        <i class="<?= $item['icon'] ?> nav-icon"></i>
        <span class="nav-label"><?= $item['label'] ?></span>
        <?php if ($item['match'] === 'orders.php' && $pendingCount > 0): ?>
        <span class="nav-badge"><?= $pendingCount ?></span>
        <?php endif; ?>
      </a>
    </li>
    <?php endforeach; ?>
  </ul>
  <div class="sidebar-footer">
    <a href="/order-management/logout.php" class="nav-link logout-link">
      <i class="fas fa-sign-out-alt nav-icon"></i>
      <span class="nav-label">Đăng xuất</span>
    </a>
  </div>

</nav>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
