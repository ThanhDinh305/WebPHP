<?php if ($msg): ?><div class="alert alert-success animate-in"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-danger animate-in"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($err) ?></div><?php endif; ?>

<div class="toolbar">
  <form method="GET" style="display:flex;gap:10px;flex:1;flex-wrap:wrap;">
    <div class="search-box">
      <i class="fas fa-search"></i>
      <input type="text" name="q" placeholder="Tìm kiếm sản phẩm..." value="<?= htmlspecialchars($search) ?>"/>
    </div>
    <select name="cat" class="filter-select" onchange="this.form.submit()">
      <option value="">-- Tất cả danh mục --</option>
      <?php foreach ($categories as $c): ?>
      <option value="<?= htmlspecialchars($c) ?>" <?= $catFilter===$c?'selected':'' ?>><?= htmlspecialchars($c) ?></option>
      <?php endforeach; ?>
    </select>
  </form>
  <button class="btn btn-primary" onclick="openModal()">
    <i class="fas fa-plus"></i> Thêm sản phẩm
  </button>
</div>

<div class="card animate-in">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#ID</th><th>Tên sản phẩm</th><th>Danh mục</th>
          <th>Giá</th><th>Tồn kho</th><th>Ngày thêm</th><th>Thao tác</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($products)): ?>
        <tr><td colspan="7"><div class="empty-state"><i class="fas fa-box-open"></i><p>Chưa có sản phẩm nào</p></div></td></tr>
        <?php else: ?>
        <?php foreach ($products as $p): ?>
        <tr>
          <td><strong>#<?= $p['id'] ?></strong></td>
          <td>
            <div style="font-weight:600"><?= htmlspecialchars($p['name']) ?></div>
            <?php if ($p['description']): ?>
            <div style="color:var(--text-muted);font-size:12px;max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars($p['description']) ?></div>
            <?php endif; ?>
          </td>
          <td><?= $p['category'] ? "<span class='badge badge-processing'>".htmlspecialchars($p['category'])."</span>" : '<span style="color:var(--text-muted)">—</span>' ?></td>
          <td><strong><?= number_format($p['price'],0,',','.') ?>₫</strong></td>
          <td>
            <span class="badge <?= $p['stock'] > 0 ? 'badge-delivered' : 'badge-cancelled' ?>">
              <?= $p['stock'] ?>
            </span>
          </td>
          <td><?= date('d/m/Y', strtotime($p['created_at'])) ?></td>
          <td style="display:flex;gap:6px;align-items:center">
            <button class="btn btn-secondary btn-sm btn-icon" title="Sửa"
              onclick='openModal(<?= json_encode($p) ?>)'>
              <i class="fas fa-edit"></i>
            </button>
            <a href="?delete=<?= $p['id'] ?>" class="btn btn-danger btn-sm btn-icon" title="Xóa"
               onclick="return confirm('Xóa sản phẩm này?')">
              <i class="fas fa-trash"></i>
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Thêm / Sửa -->
<div class="modal-overlay" id="productModal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title" id="modalTitle"><i class="fas fa-box"></i> Thêm sản phẩm</div>
      <button class="modal-close" onclick="closeModal()"><i class="fas fa-times"></i></button>
    </div>
    <form method="POST" action="">
      <div class="modal-body">
        <input type="hidden" name="id" id="fId"/>
        <div class="form-group">
          <label>Tên sản phẩm *</label>
          <input type="text" name="name" id="fName" required placeholder="Nhập tên sản phẩm"/>
        </div>
        <div class="form-group">
          <label>Mô tả</label>
          <textarea name="description" id="fDesc" placeholder="Mô tả sản phẩm..."></textarea>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Giá (₫) *</label>
            <input type="number" name="price" id="fPrice" required placeholder="0" min="0"/>
          </div>
          <div class="form-group">
            <label>Tồn kho</label>
            <input type="number" name="stock" id="fStock" placeholder="0" min="0"/>
          </div>
        </div>
        <div class="form-group">
          <label>Danh mục</label>
          <input type="text" name="category" id="fCat" list="catList" placeholder="Nhập hoặc chọn danh mục"/>
          <datalist id="catList">
            <?php foreach ($categories as $c): ?>
            <option value="<?= htmlspecialchars($c) ?>"/>
            <?php endforeach; ?>
          </datalist>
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
function openModal(p) {
  document.getElementById('productModal').classList.add('open');
  if (p) {
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Sửa sản phẩm';
    document.getElementById('fId').value    = p.id;
    document.getElementById('fName').value  = p.name;
    document.getElementById('fDesc').value  = p.description || '';
    document.getElementById('fPrice').value = p.price;
    document.getElementById('fStock').value = p.stock;
    document.getElementById('fCat').value   = p.category || '';
  } else {
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-plus"></i> Thêm sản phẩm';
    document.getElementById('fId').value = '';
    document.getElementById('fName').value = document.getElementById('fDesc').value = '';
    document.getElementById('fPrice').value = document.getElementById('fStock').value = '';
    document.getElementById('fCat').value = '';
  }
}
function closeModal() {
  document.getElementById('productModal').classList.remove('open');
}
document.getElementById('productModal').addEventListener('click', e => {
  if (e.target === document.getElementById('productModal')) closeModal();
});
document.getElementById('sidebarToggle')?.addEventListener('click', () => {
  document.getElementById('sidebar').classList.toggle('open');
  document.getElementById('sidebarOverlay').classList.toggle('open');
});
document.getElementById('sidebarOverlay')?.addEventListener('click', () => {
  document.getElementById('sidebar').classList.remove('open');
  document.getElementById('sidebarOverlay').classList.remove('open');
});
<?php if ($editProduct): ?>
openModal(<?= json_encode($editProduct) ?>);
<?php endif; ?>
</script>
</body></html>
