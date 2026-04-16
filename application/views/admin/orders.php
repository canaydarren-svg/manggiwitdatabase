<div class="apanel">
  <div class="apanel-head">
    <h3>All Orders</h3>
    <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
      <form method="GET" action="<?= base_url('admin/orders') ?>" style="display:flex;gap:8px">
        <select name="status" class="psearch" onchange="this.form.submit()" style="width:160px">
          <option value="">All Statuses</option>
          <?php foreach (['pending','confirmed','preparing','out_for_delivery','delivered','cancelled'] as $s): ?>
            <option value="<?= $s ?>" <?= ($status==$s)?'selected':'' ?>><?= ucwords(str_replace('_',' ',$s)) ?></option>
          <?php endforeach; ?>
        </select>
      </form>
      <a href="<?= base_url('admin/orders') ?>" class="bsm secondary">🔄 Refresh</a>
    </div>
  </div>

  <?php if (empty($orders)): ?>
    <p style="text-align:center;padding:28px;color:var(--muted)">No orders found.</p>
  <?php else: ?>
  <div class="tbl-wrap">
    <table class="dtable">
      <thead>
        <tr><th>Order #</th><th>Customer</th><th>Items</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach ($orders as $o): ?>
        <tr>
          <td><b style="color:var(--flame)"><?= $o['order_number'] ?></b></td>
          <td>
            <b><?= htmlspecialchars($o['customer_name']) ?></b><br>
            <span style="font-size:.76rem;color:var(--muted)"><?= htmlspecialchars($o['customer_phone']) ?></span>
          </td>
          <td><?= $o['item_count'] ?> item(s)</td>
          <td><b>₱<?= number_format($o['total_amount'], 2) ?></b></td>
          <td>
            <span style="text-transform:capitalize"><?= $o['payment_method'] ?></span><br>
            <span class="badge badge-<?= $o['payment_status'] ?>"><?= $o['payment_status'] ?></span>
          </td>
          <td>
            <select class="status-sel" data-id="<?= $o['id'] ?>" onchange="updateStatus(this)">
              <?php foreach (['pending','confirmed','preparing','out_for_delivery','delivered','cancelled'] as $s): ?>
                <option value="<?= $s ?>" <?= ($o['status']==$s)?'selected':'' ?>><?= ucwords(str_replace('_',' ',$s)) ?></option>
              <?php endforeach; ?>
            </select>
          </td>
          <td><?= date('M d, Y', strtotime($o['created_at'])) ?><br><span style="font-size:.75rem;color:var(--muted)"><?= date('g:i A', strtotime($o['created_at'])) ?></span></td>
          <td>
            <button class="bsm primary" onclick="viewOrder(<?= $o['id'] ?>)">Details</button>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<!-- ORDER DETAIL MODAL -->
<div class="amodal-overlay" id="order-modal" style="display:none">
  <div class="amodal">
    <div class="amodal-head">
      <h3>Order Details</h3>
      <button class="mx" onclick="document.getElementById('order-modal').style.display='none'">✕</button>
    </div>
    <div class="amodal-body" id="order-detail-body">Loading…</div>
    <div class="amodal-foot">
      <button class="bsm secondary" onclick="document.getElementById('order-modal').style.display='none'">Close</button>
    </div>
  </div>
</div>

<script>
function updateStatus(sel) {
  var id = sel.dataset.id, status = sel.value;
  $.ajax({
    url: BASE_URL + 'admin/orders/update_status',
    method: 'POST',
    contentType: 'application/json',
    data: JSON.stringify({ order_id: parseInt(id), status: status }),
    success: function(r) { if(r.success) adminToast('Status updated ✓'); else adminToast('Failed', false); },
    error: function() { adminToast('Error updating status', false); }
  });
}

function viewOrder(id) {
  $('#order-detail-body').html('<div style="text-align:center;padding:30px"><div class="spinner"></div></div>');
  document.getElementById('order-modal').style.display = 'flex';
  $.get(BASE_URL + 'admin/orders/detail/' + id, function(r) {
    if (!r.success) { $('#order-detail-body').html('<p style="text-align:center">Failed to load.</p>'); return; }
    var o = r.order;
    var items = '';
    (o.items||[]).forEach(function(it) {
      items += '<div class="oi-row"><span class="oi-name">'+it.quantity+'× '+it.item_name+'</span><span class="oi-sub">₱'+parseFloat(it.subtotal).toFixed(2)+'</span></div>';
    });
    $('#order-detail-body').html(
      '<p><b>Order:</b> <span style="color:var(--flame)">'+o.order_number+'</span></p>'+
      '<p style="margin:6px 0"><b>Customer:</b> '+o.customer_name+'</p>'+
      '<p style="margin-bottom:5px"><b>Phone:</b> '+o.customer_phone+'</p>'+
      '<p style="margin-bottom:5px"><b>Address:</b> '+o.customer_address+'</p>'+
      (o.delivery_notes ? '<p style="margin-bottom:5px"><b>Notes:</b> '+o.delivery_notes+'</p>' : '')+
      '<p style="margin-bottom:5px"><b>Payment:</b> '+o.payment_method+(o.gcash_reference ? ' | Ref: '+o.gcash_reference : '')+'</p>'+
      '<p style="margin-bottom:14px"><b>Status:</b> <span class="badge badge-'+o.status+'">'+o.status.replace('_',' ')+'</span></p>'+
      '<div>'+items+'</div>'+
      '<div class="order-tots">'+
        '<div class="otr"><span>Subtotal</span><span>₱'+parseFloat(o.subtotal).toFixed(2)+'</span></div>'+
        '<div class="otr"><span>Delivery</span><span>₱'+parseFloat(o.delivery_fee).toFixed(2)+'</span></div>'+
        '<div class="otr grand"><span>Total</span><span>₱'+parseFloat(o.total_amount).toFixed(2)+'</span></div>'+
      '</div>'
    );
  });
}
</script>
