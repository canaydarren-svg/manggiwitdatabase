<div class="apanel">
  <div class="apanel-head">
    <h3>Customers <span style="font-size:.8rem;color:var(--muted);font-weight:400">(<?= count($customers) ?> total)</span></h3>
    <input type="text" class="psearch" placeholder="Search customers…" oninput="filterCusts(this.value)">
  </div>

  <?php if (empty($customers)): ?>
    <p style="text-align:center;padding:28px;color:var(--muted)">No customers yet.</p>
  <?php else: ?>
  <div class="tbl-wrap">
    <table class="dtable">
      <thead>
        <tr><th>Name</th><th>Phone</th><th>Email</th><th>Address</th><th>Orders</th><th>Spent</th><th>Since</th></tr>
      </thead>
      <tbody>
        <?php foreach ($customers as $c): ?>
        <tr class="cust-row" data-name="<?= strtolower(htmlspecialchars($c['full_name'])) ?>">
          <td><b><?= htmlspecialchars($c['full_name']) ?></b></td>
          <td><?= htmlspecialchars($c['phone'] ?? '—') ?></td>
          <td><?= htmlspecialchars($c['email'] ?? '—') ?></td>
          <td style="max-width:180px;font-size:.8rem"><?= htmlspecialchars($c['address'] ?? '—') ?></td>
          <td><?= $c['total_orders'] ?></td>
          <td><b>₱<?= number_format($c['total_spent'], 2) ?></b></td>
          <td><?= date('M d, Y', strtotime($c['created_at'])) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<script>
function filterCusts(q) {
  q = q.toLowerCase();
  document.querySelectorAll('.cust-row').forEach(function(r){
    r.style.display = r.dataset.name.includes(q) ? '' : 'none';
  });
}
</script>
