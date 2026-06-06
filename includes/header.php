<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= $pageTitle ?? 'Quản Lý Bán Hàng' ?> | ThanhDinh</title>
  <meta name="description" content="Hệ thống quản lý đơn hàng chuyên nghiệp"/>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="/order-management/assets/css/style.css?v=4"/>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body>
<div class="app-layout">
  <!-- Sidebar -->
  <?php include __DIR__ . '/sidebar.php'; ?>

  <!-- Main content -->
  <div class="main-content">
    <!-- Topbar -->
    <header class="topbar">
      <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle menu">
        <i class="fas fa-bars"></i>
      </button>
      <div class="topbar-title"><?= $pageTitle ?? 'Dashboard' ?></div>
      <div class="topbar-right">
        <button class="topbar-icon-btn" title="Thông báo">
          <i class="fas fa-bell"></i>
          <span class="notif-dot"></span>
        </button>
        <div class="admin-info">
          <div class="admin-avatar">
            <i class="fas fa-user-shield"></i>
            <span class="online-dot"></span>
          </div>
          <div class="admin-details">
            <span class="admin-name"><?= htmlspecialchars(currentAdmin()['name'] ?? 'Admin') ?></span>
            <span class="admin-role">Quản trị viên</span>
          </div>
          <a href="/order-management/logout.php" class="btn-logout" title="Đăng xuất">
            <i class="fas fa-sign-out-alt"></i>
          </a>
        </div>
      </div>
    </header>
    <!-- Page body -->
    <div class="page-body">
