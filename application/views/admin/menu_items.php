<div class="apanel">
  <div class="apanel-head">
    <h3>Menu Items</h3>
    <div style="display:flex;gap:10px;align-items:center">
      <input type="text" id="item-search" class="psearch" placeholder="Search items…" oninput="filterItems(this.value)">
      <button class="bsm primary" onclick="openAddModal()">+ Add Item</button>
    </div>
  </div>

  <?php if (empty($items)): ?>
    <p style="text-align:center;padding:28px;color:var(--muted)">No items yet. Click "+ Add Item".</p>
  <?php else: ?>
  <div class="tbl-wrap">
    <table class="dtable" id="items-table">
      <thead>
        <tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Status</th><th>⭐</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach ($items as $it): ?>
        <tr class="item-row" data-name="<?= strtolower(htmlspecialchars($it['name'])) ?>">
          <td>
            <div class="ithumb">
              <?php if ($it['image']): ?>
                <img src="<?= base_url('assets/images/food/'.$it['image']) ?>" alt="" onerror="this.parentElement.innerHTML='🍽️'">
              <?php else: ?>
                🍽️
              <?php endif; ?>
            </div>
          </td>
          <td><b><?= htmlspecialchars($it['name']) ?></b></td>
          <td><?= htmlspecialchars($it['category_name']) ?></td>
          <td>₱<?= number_format($it['price'], 2) ?></td>
          <td>
            <span class="badge <?= $it['is_available'] ? 'badge-delivered' : 'badge-cancelled' ?>">
              <?= $it['is_available'] ? 'Available' : 'Hidden' ?>
            </span>
          </td>
          <td><?= $it['is_featured'] ? '⭐' : '' ?></td>
          <td>
            <button class="bsm secondary" onclick='openEditModal(<?= json_encode($it) ?>)'>Edit</button>
            <a href="<?= base_url('admin/menu/delete/'.$it['id']) ?>"
               class="bsm danger" style="margin-left:6px"
               onclick="return confirm('Delete this item?')">Del</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<!-- ADD / EDIT ITEM MODAL -->
<div class="amodal-overlay" id="item-modal" style="display:none">
  <div class="amodal">
    <div class="amodal-head">
      <h3 id="item-modal-title">Add Menu Item</h3>
      <button class="mx" onclick="document.getElementById('item-modal').style.display='none'">✕</button>
    </div>
    <div class="amodal-body">
      <form method="POST" id="item-form" enctype="multipart/form-data" action="<?= base_url('admin/menu/add') ?>">
        <input type="hidden" name="item_id" id="item-id">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
          <div class="form-group" style="grid-column:1/-1">
            <label>Item Name *</label>
            <input type="text" name="name" id="f-name" class="fc" required placeholder="e.g. Chicken Inasal Paa">
          </div>
          <div class="form-group">
            <label>Category *</label>
            <select name="category_id" id="f-cat" class="fc" required>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Price (₱) *</label>
            <input type="number" name="price" id="f-price" class="fc" step="0.01" min="0" required placeholder="0.00">
          </div>
          <div class="form-group" style="grid-column:1/-1">
            <label>Description</label>
            <textarea name="description" id="f-desc" class="fc" style="min-height:75px" placeholder="Short description…"></textarea>
          </div>
          <div class="form-group" style="grid-column:1/-1">
            <label>Food Image</label>
            <input type="file" name="image" id="f-image" class="fc" accept="image/jpeg,image/png,image/webp" onchange="previewImg(this)">
            <small style="font-size:.75rem;color:var(--muted)">JPG, PNG or WEBP. Max 5MB.</small>
            <div id="f-img-preview" style="margin-top:8px"></div>
          </div>
          <div class="form-group">
            <div style="display:flex;align-items:center;gap:10px">
              <input type="checkbox" name="is_available" id="f-avail" value="1" checked>
              <label for="f-avail" style="margin:0">Available on menu</label>
            </div>
          </div>
          <div class="form-group">
            <div style="display:flex;align-items:center;gap:10px">
              <input type="checkbox" name="is_featured" id="f-featured" value="1">
              <label for="f-featured" style="margin:0">Mark as Featured ⭐</label>
            </div>
          </div>
        </div>
        <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:6px">
          <button type="button" class="bsm secondary" onclick="document.getElementById('item-modal').style.display='none'">Cancel</button>
          <button type="submit" class="bsm primary">Save Item</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function filterItems(q) {
  q = q.toLowerCase();
  document.querySelectorAll('.item-row').forEach(function(r){
    r.style.display = r.dataset.name.includes(q) ? '' : 'none';
  });
}

function openAddModal() {
  document.getElementById('item-modal-title').textContent = 'Add Menu Item';
  document.getElementById('item-form').action = BASE_URL + 'admin/menu/add';
  document.getElementById('item-id').value = '';
  document.getElementById('f-name').value  = '';
  document.getElementById('f-price').value = '';
  document.getElementById('f-desc').value  = '';
  document.getElementById('f-avail').checked    = true;
  document.getElementById('f-featured').checked = false;
  document.getElementById('f-img-preview').innerHTML = '';
  document.getElementById('item-modal').style.display = 'flex';
}

function openEditModal(item) {
  document.getElementById('item-modal-title').textContent = 'Edit Menu Item';
  document.getElementById('item-form').action = BASE_URL + 'admin/menu/edit/' + item.id;
  document.getElementById('item-id').value  = item.id;
  document.getElementById('f-name').value   = item.name;
  document.getElementById('f-price').value  = item.price;
  document.getElementById('f-desc').value   = item.description || '';
  document.getElementById('f-cat').value    = item.category_id;
  document.getElementById('f-avail').checked    = item.is_available == 1;
  document.getElementById('f-featured').checked = item.is_featured == 1;
  var prev = document.getElementById('f-img-preview');
  prev.innerHTML = item.image
    ? '<img src="'+BASE_URL+'assets/images/food/'+item.image+'" style="height:90px;border-radius:8px;object-fit:cover;border:1px solid #ddd">'
    : '';
  document.getElementById('item-modal').style.display = 'flex';
}

function previewImg(input) {
  var file = input.files[0];
  if (!file) return;
  var reader = new FileReader();
  reader.onload = function(e) {
    document.getElementById('f-img-preview').innerHTML =
      '<img src="'+e.target.result+'" style="height:90px;border-radius:8px;object-fit:cover;border:1px solid #ddd;display:block">';
  };
  reader.readAsDataURL(file);
}

// Close modal on overlay click
document.getElementById('item-modal').addEventListener('click', function(e) {
  if (e.target === this) this.style.display = 'none';
});
document.getElementById('order-modal') && document.getElementById('order-modal').addEventListener('click', function(e) {
  if (e.target === this) this.style.display = 'none';
});
</script>
