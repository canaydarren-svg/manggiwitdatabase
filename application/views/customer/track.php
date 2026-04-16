<?php
$status_steps  = ['pending','confirmed','preparing','out_for_delivery','delivered'];
$status_labels = ['Order Placed','Confirmed','Preparing','On the Way','Delivered'];
$status_icons  = ['📋','✅','👨‍🍳','🛵','🏠'];
$step_idx = $order ? array_search($order['status'], $status_steps) : -1;
?>
<section class="track-section" style="min-height:60vh">
  <div class="section">
    <div class="section-label">📦 Order Status</div>
    <h2 class="section-title">Track Your Order</h2>
    <p class="section-sub">Enter your order number to see live status</p>

    <form action="<?= base_url('track') ?>" method="get" style="display:flex;gap:12px;max-width:480px;margin-bottom:28px">
      <input type="text" name="order" class="form-control" placeholder="e.g. MI-ABC12345"
        value="<?= htmlspecialchars($order_number ?? '') ?>" style="flex:1;text-transform:uppercase">
      <button type="submit" class="btn btn-primary" style="flex-shrink:0">Track</button>
    </form>

    <?php if ($order_number && !$order): ?>
    <div style="background:#fff5f5;border:1px solid #ffccc7;border-radius:12px;padding:20px;text-align:center;color:#c0392b;max-width:500px">
      ❌ Order <b><?= htmlspecialchars($order_number) ?></b> not found. Please check the number.
    </div>

    <?php elseif ($order): ?>
    <div class="track-box">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px">
        <h3 style="font-size:1.05rem">Order <span style="color:var(--flame)"><?= $order['order_number'] ?></span></h3>
        <span class="badge badge-<?= $order['status'] ?>"><?= str_replace('_',' ', $order['status']) ?></span>
      </div>
      <p style="font-size:.82rem;color:var(--muted);margin-bottom:6px">
        <?= htmlspecialchars($order['customer_name']) ?> · <?= htmlspecialchars($order['customer_phone']) ?>
      </p>

      <!-- Status Steps -->
      <div class="status-steps">
        <?php foreach ($status_steps as $i => $step): ?>
          <?php
            $cls = '';
            if ($step_idx > $i) $cls = 'done';
            elseif ($step_idx == $i) $cls = 'active';
          ?>
          <div class="sstep <?= $cls ?>">
            <div class="sstep-dot"><?= ($step_idx >= $i) ? $status_icons[$i] : '' ?></div>
            <div class="sstep-label"><?= $status_labels[$i] ?></div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Items -->
      <p style="font-size:.76rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:var(--muted);margin-bottom:8px">Items Ordered</p>
      <?php foreach ($order['items'] as $it): ?>
      <div style="display:flex;justify-content:space-between;font-size:.86rem;padding:5px 0;border-bottom:1px solid #f5ede3">
        <span><b><?= $it['quantity'] ?>×</b> <?= htmlspecialchars($it['item_name']) ?></span>
        <span>₱<?= number_format($it['subtotal'], 2) ?></span>
      </div>
      <?php endforeach; ?>

      <div style="margin-top:12px;border-top:2px solid #f5ede3;padding-top:10px">
        <div style="display:flex;justify-content:space-between;font-size:.84rem;color:var(--muted);margin-bottom:4px">
          <span>Subtotal</span><span>₱<?= number_format($order['subtotal'], 2) ?></span>
        </div>
        <div style="display:flex;justify-content:space-between;font-size:.84rem;color:var(--muted);margin-bottom:6px">
          <span>Delivery Fee</span><span>₱<?= number_format($order['delivery_fee'], 2) ?></span>
        </div>
        <div style="display:flex;justify-content:space-between;font-size:1rem;font-weight:800;color:var(--smoke)">
          <span>Total</span><span>₱<?= number_format($order['total_amount'], 2) ?></span>
        </div>
      </div>

      <div style="margin-top:14px;padding:12px;background:var(--offwhite);border-radius:8px;font-size:.82rem;color:var(--muted)">
        💳 Payment: <b><?= ucfirst($order['payment_method']) ?></b> ·
        Status: <span class="badge badge-<?= $order['payment_status'] ?>"><?= $order['payment_status'] ?></span>
      </div>

      <?php if ($order['status'] === 'cancelled'): ?>
      <div style="background:#fff5f5;border:1px solid #ffccc7;border-radius:8px;padding:12px;margin-top:14px;text-align:center;font-size:.84rem;color:#c0392b">
        This order has been cancelled.
      </div>
      <?php endif; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
