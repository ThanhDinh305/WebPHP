<?php if ($msg): ?><div class="alert alert-success animate-in"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-danger animate-in"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($err) ?></div><?php endif; ?>

<!-- Tabs lọc trạng thái -->
<div class="status-tabs">
  <?php
  $tabs = [''=> 'Tất cả','pending'=>'Chờ xử lý','processing'=>'Đang xử lý','shipped'=>'Đang giao','delivered'=>'Đã giao','cancelled'=>'Đã hủy'];
  foreach ($tabs as $val => $lbl):
    $cnt = $val ? ($statusCounts[$val] ?? 0) : array_sum($statusCounts);
    $active = $statusFilter === $val ? 'btn-primary' : 'btn-secondary';
  ?>
  <a href="?status=<?= $val ?>" class="btn <?= $active ?> btn-sm">
    <?= $lbl ?> <span style="opacity:.7">(<?= $cnt ?>)</span>
  </a>
  <?php endforeach; ?>
</div>

<div class="toolbar">
  <form method="GET" style="flex:1" id="searchForm">
    <input type="hidden" name="status" value="<?= htmlspecialchars($statusFilter) ?>"/>
    <div class="search-box">
      <i class="fas fa-search"></i>
      <input type="text" name="q" placeholder="Tìm theo tên khách / mã đơn..." value="<?= htmlspecialchars($search) ?>"/>
    </div>
  </form>
  <button class="btn btn-primary" onclick="document.getElementById('newOrderModal').classList.add('open')">
    <i class="fas fa-plus"></i> Tạo đơn hàng
  </button>
</div>

<div class="card animate-in">
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>#ID</th><th>Khách hàng</th><th>Tổng tiền</th><th>Trạng thái</th><th>Ngày tạo</th><th>Thao tác</th></tr>
      </thead>
      <tbody>
        <?php if (empty($orders)): ?>
        <tr><td colspan="6"><div class="empty-state"><i class="fas fa-shopping-cart"></i><p>Không có đơn hàng nào</p></div></td></tr>
        <?php else: ?>
        <?php foreach ($orders as $o): ?>
        <tr>
          <td><strong>#<?= $o['id'] ?></strong></td>
          <td><?= htmlspecialchars($o['customer_name']) ?></td>
          <td><strong><?= fmtPrice($o['total']) ?></strong></td>
          <td><?= statusBadge($o['status']) ?></td>
          <td><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td>
          <td style="display:flex;gap:6px;align-items:center;flex-wrap:wrap">
            <a href="/order-management/pages/order_detail.php?id=<?= $o['id'] ?>" class="btn btn-secondary btn-sm btn-icon" title="Xem chi tiết"><i class="fas fa-eye"></i></a>
            <a href="?edit=<?= $o['id'] ?>&status=<?= $statusFilter ?>" class="btn btn-primary btn-sm btn-icon" title="Sửa đơn hàng"><i class="fas fa-edit"></i></a>
            <!-- Đổi trạng thái nhanh -->
            <form method="POST" style="display:inline">
              <input type="hidden" name="update_status" value="1"/>
              <input type="hidden" name="order_id" value="<?= $o['id'] ?>"/>
              <select name="status" class="filter-select" style="padding:5px 8px;font-size:12px;min-width:130px" onchange="this.form.submit()">
                <?php foreach (['pending'=>'Chờ xử lý','processing'=>'Đang xử lý','shipped'=>'Đang giao','delivered'=>'Đã giao','cancelled'=>'Đã hủy'] as $v=>$l): ?>
                <option value="<?= $v ?>" <?= $o['status']===$v?'selected':'' ?>><?= $l ?></option>
                <?php endforeach; ?>
              </select>
            </form>
            <a href="?delete=<?= $o['id'] ?>&status=<?= $statusFilter ?>" class="btn btn-danger btn-sm btn-icon" title="Xóa" onclick="return confirm('Xóa đơn #<?= $o['id'] ?>?')"><i class="fas fa-trash"></i></a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal tạo đơn hàng mới -->
<div class="modal-overlay" id="newOrderModal">
  <div class="modal" style="max-width:680px">
    <div class="modal-header">
      <div class="modal-title"><i class="fas fa-cart-plus"></i> Tạo đơn hàng mới</div>
      <button class="modal-close" onclick="document.getElementById('newOrderModal').classList.remove('open')"><i class="fas fa-times"></i></button>
    </div>
    <form method="POST">
      <input type="hidden" name="create_order" value="1"/>
      <div class="modal-body">
        <div class="form-group">
          <label>Khách hàng *</label>
          <select name="customer_id" required>
            <option value="">-- Chọn khách hàng --</option>
            <?php foreach ($customers as $c): ?>
            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Ghi chú</label>
          <textarea name="note" placeholder="Ghi chú đơn hàng..."></textarea>
        </div>
        <label>Sản phẩm *</label>
        <div id="itemsContainer"></div>
        <button type="button" class="btn btn-secondary btn-sm" onclick="addItem()" style="margin-top:4px">
          <i class="fas fa-plus"></i> Thêm sản phẩm
        </button>
        <div class="order-total-line" id="orderTotal">
          Tổng: <span id="totalDisplay">0₫</span>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="document.getElementById('newOrderModal').classList.remove('open')">Hủy</button>
        <button type="submit" class="btn btn-success"><i class="fas fa-check"></i> Tạo đơn hàng</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal sửa đơn hàng -->
<div class="modal-overlay" id="editOrderModal">
  <div class="modal" style="max-width:680px">
    <div class="modal-header">
      <div class="modal-title"><i class="fas fa-edit"></i> Sửa đơn hàng <span id="editOrderId"></span></div>
      <button class="modal-close" onclick="closeEditModal()"><i class="fas fa-times"></i></button>
    </div>
    <form method="POST" action="?status=<?= $statusFilter ?>">
      <input type="hidden" name="update_order" value="1"/>
      <input type="hidden" name="order_id" id="editOrderIdInput" value=""/>
      <div class="modal-body">
        <div class="form-group">
          <label>Khách hàng *</label>
          <select name="customer_id" id="editCustomerId" required>
            <option value="">-- Chọn khách hàng --</option>
            <?php foreach ($customers as $c): ?>
            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Ghi chú</label>
          <textarea name="note" id="editNote" placeholder="Ghi chú đơn hàng..."></textarea>
        </div>
        <label>Sản phẩm *</label>
        <div id="editItemsContainer"></div>
        <button type="button" class="btn btn-secondary btn-sm" onclick="addEditItem()" style="margin-top:4px">
          <i class="fas fa-plus"></i> Thêm sản phẩm
        </button>
        <div class="order-total-line" id="editOrderTotal">
          Tổng: <span id="editTotalDisplay">0₫</span>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeEditModal()">Hủy</button>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Lưu thay đổi</button>
      </div>
    </form>
  </div>
</div>

    </div></div></div>
<script>
const products = <?= json_encode(array_map(fn($p)=>['id'=>$p['id'],'name'=>$p['name'],'price'=>(int)$p['price'],'stock'=>$p['stock']], $products)) ?>;

function addItem() {
  const container = document.getElementById('itemsContainer');
  const idx = container.children.length;
  const row = document.createElement('div');
  row.className = 'order-item-row';
  row.innerHTML = `
    <div class="form-group" style="margin:0">
      <select name="product_id[]" onchange="onProductChange(this,${idx})" required>
        <option value="">-- Chọn sản phẩm --</option>
        ${products.map(p=>`<option value="${p.id}" data-price="${p.price}">${p.name} (${p.price.toLocaleString('vi-VN')}₫)</option>`).join('')}
      </select>
    </div>
    <div class="form-group" style="margin:0">
      <input type="number" name="quantity[]" value="1" min="1" placeholder="SL" oninput="calcTotal()"/>
    </div>
    <div class="form-group" style="margin:0">
      <input type="hidden" name="unit_price[]" id="uprice_${idx}" value="0"/>
      <input type="text" id="upriceDisplay_${idx}" placeholder="Giá" readonly style="background:var(--bg-hover)"/>
    </div>
    <button type="button" class="btn btn-danger btn-icon" onclick="this.closest('.order-item-row').remove();calcTotal()">
      <i class="fas fa-times"></i>
    </button>`;
  container.appendChild(row);
}

function onProductChange(sel, idx) {
  const opt = sel.selectedOptions[0];
  const price = parseInt(opt?.dataset.price || 0);
  document.getElementById('uprice_'+idx).value = price;
  document.getElementById('upriceDisplay_'+idx).value = price.toLocaleString('vi-VN') + '₫';
  calcTotal();
}

function calcTotal() {
  const rows = document.querySelectorAll('#itemsContainer .order-item-row');
  let total = 0;
  rows.forEach(row => {
    const price = parseInt(row.querySelector('input[name="unit_price[]"]')?.value || 0);
    const qty   = parseInt(row.querySelector('input[name="quantity[]"]')?.value || 1);
    total += price * qty;
  });
  document.getElementById('totalDisplay').textContent = total.toLocaleString('vi-VN') + '₫';
}

// ==================== EDIT ORDER MODAL ====================
let editItemIdx = 0;

function addEditItem(preselect) {
  const container = document.getElementById('editItemsContainer');
  const idx = editItemIdx++;
  const row = document.createElement('div');
  row.className = 'order-item-row';
  const opts = products.map(p =>
    `<option value="${p.id}" data-price="${p.price}" ${preselect && preselect.pid==p.id ? 'selected' : ''}>${p.name} (${p.price.toLocaleString('vi-VN')}₫)</option>`
  ).join('');
  row.innerHTML = `
    <div class="form-group" style="margin:0">
      <select name="product_id[]" onchange="onEditProductChange(this,${idx})" required>
        <option value="">-- Chọn sản phẩm --</option>
        ${opts}
      </select>
    </div>
    <div class="form-group" style="margin:0">
      <input type="number" name="quantity[]" value="${preselect ? preselect.qty : 1}" min="1" placeholder="SL" oninput="calcEditTotal()"/>
    </div>
    <div class="form-group" style="margin:0">
      <input type="hidden" name="unit_price[]" id="euprice_${idx}" value="${preselect ? preselect.price : 0}"/>
      <input type="text" id="eupriceDisplay_${idx}" placeholder="Giá" readonly style="background:var(--bg-hover)" value="${preselect ? Number(preselect.price).toLocaleString('vi-VN')+'₫' : ''}"/>
    </div>
    <button type="button" class="btn btn-danger btn-icon" onclick="this.closest('.order-item-row').remove();calcEditTotal()">
      <i class="fas fa-times"></i>
    </button>`;
  container.appendChild(row);
  calcEditTotal();
}

function onEditProductChange(sel, idx) {
  const opt = sel.selectedOptions[0];
  const price = parseInt(opt?.dataset.price || 0);
  document.getElementById('euprice_'+idx).value = price;
  document.getElementById('eupriceDisplay_'+idx).value = price.toLocaleString('vi-VN') + '₫';
  calcEditTotal();
}

function calcEditTotal() {
  const rows = document.querySelectorAll('#editItemsContainer .order-item-row');
  let total = 0;
  rows.forEach(row => {
    const price = parseInt(row.querySelector('input[name="unit_price[]"]')?.value || 0);
    const qty   = parseInt(row.querySelector('input[name="quantity[]"]')?.value || 1);
    total += price * qty;
  });
  document.getElementById('editTotalDisplay').textContent = total.toLocaleString('vi-VN') + '₫';
}

function openEditModal(orderId, customerId, note, items) {
  editItemIdx = 0;
  document.getElementById('editOrderId').textContent = '#' + orderId;
  document.getElementById('editOrderIdInput').value = orderId;
  document.getElementById('editCustomerId').value = customerId;
  document.getElementById('editNote').value = note || '';
  document.getElementById('editItemsContainer').innerHTML = '';
  items.forEach(item => addEditItem(item));
  document.getElementById('editOrderModal').classList.add('open');
}

function closeEditModal() {
  document.getElementById('editOrderModal').classList.remove('open');
  const url = new URL(window.location);
  url.searchParams.delete('edit');
  window.history.replaceState({}, '', url);
}

document.getElementById('sidebarToggle')?.addEventListener('click', () => {
  document.getElementById('sidebar').classList.toggle('open');
  document.getElementById('sidebarOverlay').classList.toggle('open');
});
document.getElementById('sidebarOverlay')?.addEventListener('click', () => {
  document.getElementById('sidebar').classList.remove('open');
  document.getElementById('sidebarOverlay').classList.remove('open');
});
document.getElementById('newOrderModal')?.addEventListener('click', e => {
  if (e.target.id === 'newOrderModal') e.target.classList.remove('open');
});
document.getElementById('editOrderModal')?.addEventListener('click', e => {
  if (e.target.id === 'editOrderModal') closeEditModal();
});

addItem();

<?php if ($editOrder): ?>
openEditModal(
  <?= json_encode($editOrder['id']) ?>,
  <?= json_encode($editOrder['customer_id']) ?>,
  <?= json_encode($editOrder['note'] ?? '') ?>,
  <?= json_encode(array_map(fn($i)=>['pid'=>$i['product_id'],'qty'=>$i['quantity'],'price'=>$i['price']], $editItems)) ?>
);
<?php endif; ?>
</script>
</body></html>
