<?php if ($msg): ?><div class="alert alert-success animate-in"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?></div><?php endif; ?>

<div style="margin-bottom:16px;display:flex;gap:10px;align-items:center" class="animate-in">
  <a href="/order-management/pages/orders.php" class="btn btn-secondary btn-sm">
    <i class="fas fa-arrow-left"></i> Quay lại danh sách
  </a>
  <a href="/order-management/pages/orders.php?edit=<?= $id ?>" class="btn btn-primary btn-sm">
    <i class="fas fa-edit"></i> Sửa đơn hàng
  </a>
</div>

<div style="display:grid;grid-template-columns:1fr 320px;gap:20px">
  <!-- Cột trái: Sản phẩm trong đơn -->
  <div>
    <div class="card animate-in" style="margin-bottom:20px">
      <div class="card-header">
        <div class="card-title"><i class="fas fa-list-ul"></i> Sản phẩm trong đơn</div>
        <div style="font-size:13px;color:var(--text-muted)"><?= count($items) ?> sản phẩm</div>
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>Sản phẩm</th><th>Danh mục</th><th>Đơn giá</th><th>SL</th><th>Thành tiền</th></tr>
          </thead>
          <tbody>
            <?php foreach ($items as $item): ?>
            <tr>
              <td><strong><?= htmlspecialchars($item['product_name']) ?></strong></td>
              <td><?= $item['category'] ? "<span class='badge badge-processing'>".htmlspecialchars($item['category'])."</span>" : '—' ?></td>
              <td><?= fmtPrice($item['price']) ?></td>
              <td><span class="badge badge-shipped"><?= $item['quantity'] ?></span></td>
              <td><strong><?= fmtPrice($item['price'] * $item['quantity']) ?></strong></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div style="padding:16px;border-top:1px solid var(--border);display:flex;justify-content:flex-end;gap:12px;font-size:16px;font-weight:800">
        <span style="color:var(--text-secondary)">Tổng cộng:</span>
        <span style="color:var(--accent-light)"><?= fmtPrice($order['total']) ?></span>
      </div>
    </div>

    <?php if ($order['note']): ?>
    <div class="card animate-in">
      <div class="card-title" style="margin-bottom:10px"><i class="fas fa-sticky-note"></i> Ghi chú</div>
      <p style="color:var(--text-secondary)"><?= nl2br(htmlspecialchars($order['note'])) ?></p>
    </div>
    <?php endif; ?>
  </div>

  <!-- Cột phải: Thông tin đơn + Khách hàng -->
  <div>
    <!-- Thông tin đơn hàng -->
    <div class="card animate-in" style="margin-bottom:16px">
      <div class="card-title" style="margin-bottom:16px"><i class="fas fa-receipt"></i> Thông tin đơn hàng</div>
      <div class="detail-row" style="margin-bottom:12px">
        <div class="detail-label">Mã đơn</div>
        <div class="detail-value" style="font-size:18px;font-weight:800">#<?= $order['id'] ?></div>
      </div>
      <div class="detail-row" style="margin-bottom:12px">
        <div class="detail-label">Trạng thái</div>
        <div class="detail-value"><?= statusBadge($order['status']) ?></div>
      </div>
      <div class="detail-row" style="margin-bottom:12px">
        <div class="detail-label">Ngày tạo</div>
        <div class="detail-value"><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></div>
      </div>
      <div class="detail-row" style="margin-bottom:16px">
        <div class="detail-label">Tổng tiền</div>
        <div class="detail-value" style="font-size:16px;font-weight:800;color:var(--accent-light)"><?= fmtPrice($order['total']) ?></div>
      </div>

      <!-- Form cập nhật trạng thái -->
      <form method="POST">
        <label>Cập nhật trạng thái</label>
        <select name="status" style="margin-bottom:10px">
          <?php foreach (['pending'=>'Chờ xử lý','processing'=>'Đang xử lý','shipped'=>'Đang giao','delivered'=>'Đã giao','cancelled'=>'Đã hủy'] as $v=>$l): ?>
          <option value="<?= $v ?>" <?= $order['status']===$v?'selected':'' ?>><?= $l ?></option>
          <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary" style="width:100%">
          <i class="fas fa-sync-alt"></i> Cập nhật
        </button>
      </form>
    </div>

    <!-- Thông tin khách hàng -->
    <div class="card animate-in">
      <div class="card-title" style="margin-bottom:16px"><i class="fas fa-user"></i> Thông tin khách hàng</div>
      <div class="detail-row" style="margin-bottom:10px">
        <div class="detail-label">Họ tên</div>
        <div class="detail-value" style="font-weight:700"><?= htmlspecialchars($order['customer_name']) ?></div>
      </div>
      <div class="detail-row" style="margin-bottom:10px">
        <div class="detail-label">Email</div>
        <div class="detail-value"><?= htmlspecialchars($order['customer_email']) ?></div>
      </div>
      <?php if ($order['customer_phone']): ?>
      <div class="detail-row" style="margin-bottom:10px">
        <div class="detail-label">Điện thoại</div>
        <div class="detail-value"><?= htmlspecialchars($order['customer_phone']) ?></div>
      </div>
      <?php endif; ?>
      <?php if ($order['customer_address']): ?>
      <div class="detail-row">
        <div class="detail-label">Địa chỉ</div>
        <div class="detail-value"><?= htmlspecialchars($order['customer_address']) ?></div>
      </div>
      <?php endif; ?>
      <div style="margin-top:14px">
        <a href="/order-management/pages/customers.php?edit=<?= $order['customer_id'] ?>" class="btn btn-secondary btn-sm" style="width:100%;justify-content:center">
          <i class="fas fa-edit"></i> Sửa khách hàng
        </a>
      </div>
    </div>
  </div>
</div>

    </div></div></div>
<script>
document.getElementById('sidebarToggle')?.addEventListener('click', () => {
  document.getElementById('sidebar').classList.toggle('open');
  document.getElementById('sidebarOverlay').classList.toggle('open');
});
document.getElementById('sidebarOverlay')?.addEventListener('click', () => {
  document.getElementById('sidebar').classList.remove('open');
  document.getElementById('sidebarOverlay').classList.remove('open');
});
</script>
</body></html>
