<!-- STATS -->
<div class="stat-grid">
  <div class="stat-card">
    <div class="stat-ic si-o">📦</div>
    <div><div class="stat-val"><?= $stats['todays_orders'] ?></div><div class="stat-lbl">Today's Orders</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-ic si-g">⏳</div>
    <div><div class="stat-val"><?= $stats['pending_orders'] ?></div><div class="stat-lbl">Pending</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-ic si-gr">💰</div>
    <div><div class="stat-val">₱<?= number_format($stats['todays_revenue'], 2) ?></div><div class="stat-lbl">Today's Revenue</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-ic si-s">👥</div>
    <div><div class="stat-val"><?= $stats['total_customers'] ?></div><div class="stat-lbl">Customers</div></div>
  </div>
</div>

<!-- RECENT ORDERS -->
<div class="apanel">
  <div class="apanel-head">
    <h3>Recent Orders</h3>
    <a href="<?= base_url('admin/orders') ?>" class="bsm secondary">View All</a>
  </div>
  <?php if (empty($recent_orders)): ?>
    <p style="text-align:center;padding:28px;color:var(--muted)">No orders yet.</p>
  <?php else: ?>
  <div class="tbl-wrap">
    <table class="dtable">
      <thead>
        <tr><th>Order #</th><th>Customer</th><th>Items</th><th>Total</th><th>Status</th><th>Date</th><th></th></tr>
      </thead>
      <tbody>
        <?php foreach ($recent_orders as $o): ?>
        <tr>
          <td><b style="color:var(--flame)"><?= $o['order_number'] ?></b></td>
          <td><?= htmlspecialchars($o['customer_name']) ?></td>
          <td><?= $o['item_count'] ?> item(s)</td>
          <td><b>₱<?= number_format($o['total_amount'], 2) ?></b></td>
          <td><span class="badge badge-<?= $o['status'] ?>"><?= str_replace('_',' ',$o['status']) ?></span></td>
          <td><?= date('M d, Y g:i A', strtotime($o['created_at'])) ?></td>
          <td>
            <a href="<?= base_url('admin/orders?status=') ?>" class="bsm primary">View</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>
