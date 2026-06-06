<!-- Welcome -->
<div class="welcome-header">
  <div class="welcome-title"><?= $greeting ?>, <span><?= htmlspecialchars($adminName) ?></span> 👋</div>
</div>

<!-- Thống kê tổng quan -->
<div class="stats-grid">
  <div class="stat-card animate-in">
    <div class="stat-icon purple"><i class="fas fa-sack-dollar"></i></div>
    <div class="stat-info">
      <div class="stat-value" data-count="<?= $totalRevenue ?>"><?= fmtPrice($totalRevenue) ?></div>
      <div class="stat-label">Doanh thu (đã giao)</div>
    </div>
  </div>
  <div class="stat-card animate-in">
    <div class="stat-icon green"><i class="fas fa-shopping-cart"></i></div>
    <div class="stat-info">
      <div class="stat-value"><?= number_format($totalOrders) ?></div>
      <div class="stat-label">Tổng đơn hàng</div>
      <?php if ($pendingOrders > 0): ?>
      <div class="stat-change up"><i class="fas fa-clock"></i> <?= $pendingOrders ?> chờ xử lý</div>
      <?php endif; ?>
    </div>
  </div>
  <div class="stat-card animate-in">
    <div class="stat-icon orange"><i class="fas fa-users"></i></div>
    <div class="stat-info">
      <div class="stat-value"><?= number_format($totalCustomers) ?></div>
      <div class="stat-label">Khách hàng</div>
    </div>
  </div>
  <div class="stat-card animate-in">
    <div class="stat-icon blue"><i class="fas fa-box"></i></div>
    <div class="stat-info">
      <div class="stat-value"><?= number_format($totalProducts) ?></div>
      <div class="stat-label">Sản phẩm</div>
    </div>
  </div>
</div>

<!-- Biểu đồ -->
<div class="charts-grid">
  <div class="card animate-in">
    <div class="card-header">
      <div class="card-title"><i class="fas fa-chart-line"></i> Doanh thu 7 ngày</div>
    </div>
    <div class="chart-container">
      <canvas id="revenueChart"></canvas>
    </div>
  </div>
  <div class="card animate-in">
    <div class="card-header">
      <div class="card-title"><i class="fas fa-chart-pie"></i> Trạng thái đơn</div>
    </div>
    <div class="chart-container">
      <canvas id="statusChart"></canvas>
    </div>
  </div>
</div>

<!-- Đơn hàng mới nhất -->
<div class="card animate-in">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-list"></i> Đơn hàng mới nhất</div>
    <a href="/order-management/pages/orders.php" class="btn btn-secondary btn-sm">Xem tất cả</a>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#ID</th><th>Khách hàng</th><th>Tổng tiền</th><th>Trạng thái</th><th>Ngày tạo</th><th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($latestOrders as $o): ?>
        <tr>
          <td><strong>#<?= $o['id'] ?></strong></td>
          <td><?= htmlspecialchars($o['customer_name']) ?></td>
          <td><strong><?= fmtPrice($o['total']) ?></strong></td>
          <td><?= statusBadge($o['status']) ?></td>
          <td><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td>
          <td>
            <a href="/order-management/pages/order_detail.php?id=<?= $o['id'] ?>" class="btn btn-secondary btn-sm">
              <i class="fas fa-eye"></i>
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

    </div><!-- end .page-body -->
  </div><!-- end .main-content -->
</div><!-- end .app-layout -->

<script>
// Biểu đồ doanh thu 7 ngày
const rCtx = document.getElementById('revenueChart').getContext('2d');
const gradient = rCtx.createLinearGradient(0, 0, 0, 260);
gradient.addColorStop(0, 'rgba(124,58,237,.25)');
gradient.addColorStop(1, 'rgba(124,58,237,0)');
new Chart(rCtx, {
  type: 'line',
  data: {
    labels: <?= json_encode($labels7) ?>,
    datasets: [{
      label: 'Doanh thu',
      data: <?= json_encode($data7) ?>,
      borderColor: '#a78bfa',
      backgroundColor: gradient,
      borderWidth: 2.5,
      fill: true,
      tension: 0.4,
      pointBackgroundColor: '#a78bfa',
      pointBorderColor: '#7c3aed',
      pointBorderWidth: 2,
      pointRadius: 5,
      pointHoverRadius: 7,
    }]
  },
  options: {
    responsive: true, maintainAspectRatio: false,
    plugins: { legend: { display: false } },
    scales: {
      x: { grid: { color: 'rgba(255,255,255,.04)' }, ticks: { color: '#94a3b8' } },
      y: { grid: { color: 'rgba(255,255,255,.04)' }, ticks: { color: '#94a3b8',
            callback: v => v >= 1e6 ? (v/1e6).toFixed(0)+'M' : v } }
    }
  }
});

// Biểu đồ trạng thái đơn
const sCtx = document.getElementById('statusChart').getContext('2d');
new Chart(sCtx, {
  type: 'doughnut',
  data: {
    labels: <?= json_encode($statusLabels) ?>,
    datasets: [{
      data: <?= json_encode($statusCounts) ?>,
      backgroundColor: ['#f59e0b','#3b82f6','#a78bfa','#10b981','#ef4444'],
      borderWidth: 0, hoverOffset: 8,
    }]
  },
  options: {
    responsive: true, maintainAspectRatio: false,
    cutout: '68%',
    plugins: { legend: { position: 'bottom', labels: { color: '#94a3b8', padding: 14, usePointStyle: true } } }
  }
});

// Sidebar toggle
document.getElementById('sidebarToggle').addEventListener('click', () => {
  document.getElementById('sidebar').classList.toggle('open');
  document.getElementById('sidebarOverlay').classList.toggle('open');
});
document.getElementById('sidebarOverlay').addEventListener('click', () => {
  document.getElementById('sidebar').classList.remove('open');
  document.getElementById('sidebarOverlay').classList.remove('open');
});
</script>
</body></html>
