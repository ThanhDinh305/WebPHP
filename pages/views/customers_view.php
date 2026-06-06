<?php if ($msg): ?><div class="alert alert-success animate-in"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-danger animate-in"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($err) ?></div><?php endif; ?>

<div class="toolbar">
  <form method="GET" style="flex:1">
    <div class="search-box">
      <i class="fas fa-search"></i>
      <input type="text" name="q" placeholder="Tìm theo tên, email, SĐT..." value="<?= htmlspecialchars($search) ?>"/>
    </div>
  </form>
  <button class="btn btn-primary" onclick="openModal()">
    <i class="fas fa-user-plus"></i> Thêm khách hàng
  </button>
</div>

<div class="card animate-in">
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>#ID</th><th>Họ tên</th><th>Email</th><th>SĐT</th><th>Địa chỉ</th><th>Đơn hàng</th><th>Ngày tạo</th><th>Thao tác</th></tr>
      </thead>
      <tbody>
        <?php if (empty($customers)): ?>
        <tr><td colspan="8"><div class="empty-state"><i class="fas fa-users"></i><p>Chưa có khách hàng</p></div></td></tr>
        <?php else: ?>
        <?php foreach ($customers as $c): ?>
        <tr>
          <td><strong>#<?= $c['id'] ?></strong></td>
          <td><div style="font-weight:600"><?= htmlspecialchars($c['name']) ?></div></td>
          <td><?= htmlspecialchars($c['email']) ?></td>
          <td><?= htmlspecialchars($c['phone'] ?: '—') ?></td>
          <td style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars($c['address'] ?: '—') ?></td>
          <td><span class="badge badge-processing"><?= $c['order_count'] ?> đơn</span></td>
          <td><?= date('d/m/Y', strtotime($c['created_at'])) ?></td>
          <td style="display:flex;gap:6px">
            <button class="btn btn-secondary btn-sm btn-icon" onclick='openModal(<?= json_encode($c) ?>)' title="Sửa"><i class="fas fa-edit"></i></button>
            <a href="?delete=<?= $c['id'] ?>" class="btn btn-danger btn-sm btn-icon" title="Xóa" onclick="return confirm('Xóa khách hàng này?')"><i class="fas fa-trash"></i></a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Thêm / Sửa -->
<div class="modal-overlay" id="custModal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title" id="modalTitle"><i class="fas fa-user-plus"></i> Thêm khách hàng</div>
      <button class="modal-close" onclick="closeModal()"><i class="fas fa-times"></i></button>
    </div>
    <form method="POST">
      <div class="modal-body">
        <input type="hidden" name="id" id="fId"/>
        <div class="form-row">
          <div class="form-group">
            <label>Họ tên *</label>
            <input type="text" name="name" id="fName" required placeholder="Nguyễn Văn A"/>
          </div>
          <div class="form-group">
            <label>Email *</label>
            <input type="email" name="email" id="fEmail" required placeholder="email@gmail.com"/>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Số điện thoại</label>
            <input type="tel" name="phone" id="fPhone" placeholder="09xxxxxxxx"/>
          </div>
          <div class="form-group"><label>&nbsp;</label></div>
        </div>
        <div class="form-group">
          <label>Địa chỉ</label>
          <textarea name="address" id="fAddress" placeholder="Địa chỉ giao hàng..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal()">Hủy</button>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Lưu</button>
      </div>
    </form>
  </div>
</div>

    </div></div></div>
<script>
function openModal(c) {
  document.getElementById('custModal').classList.add('open');
  if (c) {
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Sửa khách hàng';
    document.getElementById('fId').value      = c.id;
    document.getElementById('fName').value    = c.name;
    document.getElementById('fEmail').value   = c.email;
    document.getElementById('fPhone').value   = c.phone || '';
    document.getElementById('fAddress').value = c.address || '';
  } else {
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-user-plus"></i> Thêm khách hàng';
    ['fId','fName','fEmail','fPhone','fAddress'].forEach(id => document.getElementById(id).value = '');
  }
}
function closeModal() { document.getElementById('custModal').classList.remove('open'); }
document.getElementById('custModal').addEventListener('click', e => {
  if (e.target === document.getElementById('custModal')) closeModal();
});
document.getElementById('sidebarToggle')?.addEventListener('click', () => {
  document.getElementById('sidebar').classList.toggle('open');
  document.getElementById('sidebarOverlay').classList.toggle('open');
});
document.getElementById('sidebarOverlay')?.addEventListener('click', () => {
  document.getElementById('sidebar').classList.remove('open');
  document.getElementById('sidebarOverlay').classList.remove('open');
});
<?php if ($editCustomer): ?>openModal(<?= json_encode($editCustomer) ?>);<?php endif; ?>
</script>
</body></html>
