<!-- CART SIDEBAR -->
<div class="cart-overlay" id="cart-overlay"></div>
<aside class="cart-sidebar" id="cart-sidebar">
  <div class="cart-head">
    <h3>🛒 Your Order</h3>
    <button class="cart-x" id="cart-close">✕</button>
  </div>
  <div class="cart-body" id="cart-body">
    <div class="cart-empty-msg">
      <span class="big-icon">🛒</span>
      <p style="font-weight:700">Your cart is empty</p>
      <p style="font-size:.82rem;margin-top:6px;opacity:.6">Browse the menu and add your favorites!</p>
    </div>
  </div>
  <div class="cart-foot" id="cart-foot" style="display:none">
    <div class="tot-row"><span>Subtotal</span><span id="cart-subtotal">₱0.00</span></div>
    <div class="tot-row"><span>Delivery Fee</span><span id="cart-delivery">₱50.00</span></div>
    <div class="tot-row grand"><span>Total</span><span id="cart-grand">₱0.00</span></div>
    <button class="checkout-btn" id="checkout-btn">Proceed to Checkout →</button>
  </div>
</aside>

<!-- CHECKOUT MODAL -->
<div class="modal-overlay" id="checkout-modal">
  <div class="modal">
    <div class="modal-head">
      <h3>📋 Complete Your Order</h3>
      <button class="modal-x" data-modal="checkout-modal">✕</button>
    </div>
    <div class="modal-body">
      <div class="order-summary-box">
        <div class="os-head">Order Summary</div>
        <div id="co-items"></div>
        <div class="os-totals">
          <div class="os-row"><span>Subtotal</span><span id="co-sub">₱0.00</span></div>
          <div class="os-row"><span>Delivery Fee</span><span id="co-del">₱50.00</span></div>
          <div class="os-row grand"><span>Total</span><span id="co-tot">₱0.00</span></div>
        </div>
      </div>
      <h4 class="form-section-title">Your Details</h4>
      <div class="form-row-2">
        <div class="form-group">
          <label>Full Name <span class="req">*</span></label>
          <input type="text" id="co-name" class="form-control" placeholder="Juan dela Cruz"
            value="<?= isset($customer) && $customer ? htmlspecialchars($customer['name']) : '' ?>">
        </div>
        <div class="form-group">
          <label>Phone <span class="req">*</span></label>
          <input type="tel" id="co-phone" class="form-control" placeholder="09XX XXX XXXX"
            value="<?= isset($customer) && $customer ? htmlspecialchars($customer['phone']) : '' ?>">
        </div>
      </div>
      <div class="form-group">
        <label>Delivery Address <span class="req">*</span></label>
        <textarea id="co-address" class="form-control" placeholder="House #, Street, Barangay, City"><?= isset($customer) && $customer ? htmlspecialchars($customer['address']) : '' ?></textarea>
      </div>
      <div class="form-group">
        <label>Email <small style="color:var(--muted);font-weight:400">(optional)</small></label>
        <input type="email" id="co-email" class="form-control" placeholder="you@email.com"
          value="<?= isset($customer) && $customer ? htmlspecialchars($customer['email']) : '' ?>">
      </div>
      <div class="form-group">
        <label>Delivery Notes <small style="color:var(--muted);font-weight:400">(optional)</small></label>
        <input type="text" id="co-notes" class="form-control" placeholder="e.g. Ring the bell, 3rd floor">
      </div>
      <h4 class="form-section-title">Payment Method</h4>
      <div class="pay-grid">
        <div class="pay-opt sel" data-method="cash"><span class="pi">💵</span>Cash on Delivery</div>
        <div class="pay-opt" data-method="gcash"><span class="pi">📱</span>GCash</div>
      </div>
      <div id="pay-details-wrap"></div>
      <button class="place-order-btn" id="place-order-btn">🔥 Place Order</button>
    </div>
  </div>
</div>

<!-- SUCCESS MODAL -->
<div class="modal-overlay" id="success-modal">
  <div class="modal">
    <div class="modal-body">
      <div class="success-box">
        <span class="success-icon">🎉</span>
        <h2>Order Placed!</h2>
        <p style="color:var(--muted);margin:10px 0 4px">Your order number is:</p>
        <div class="order-num-display" id="suc-num"></div>
        <p style="color:var(--muted);font-size:.88rem;margin-bottom:4px">Total Amount</p>
        <p style="font-size:1.35rem;font-weight:800;color:var(--smoke)" id="suc-total"></p>
        <p style="font-size:.85rem;color:var(--muted);margin:12px 0 22px">
          📞 We'll call to confirm. Estimated delivery: <b>30–45 minutes</b>.
        </p>
        <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
          <button class="btn btn-primary" id="track-from-success">📦 Track My Order</button>
          <button class="btn btn-outline modal-x" data-modal="success-modal">Continue Shopping</button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- FOOTER -->
<footer class="site-footer">
  <div class="footer-inner">
    <div class="footer-brand">
      <div class="logo-text"><?= isset($settings['restaurant_name']) ? $settings['restaurant_name'] : 'Mang Inasar' ?></div>
      <p>The taste of home-grilled Filipino favorites, served with pride. Experience the smoky, authentic flavors that keep our customers coming back.</p>
    </div>
    <div class="footer-col">
      <h4>Menu</h4>
      <ul>
        <li><a href="<?= base_url('menu') ?>">Inasal Classics</a></li>
        <li><a href="<?= base_url('menu') ?>">Rice Meals</a></li>
        <li><a href="<?= base_url('menu') ?>">Soups</a></li>
        <li><a href="<?= base_url('menu') ?>">Drinks &amp; Desserts</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Links</h4>
      <ul>
        <li><a href="<?= base_url() ?>">Home</a></li>
        <li><a href="<?= base_url('track') ?>">Track Order</a></li>
        <li><a href="<?= base_url('admin') ?>">Admin Panel</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Contact</h4>
      <ul>
        <li><a href="#">📞 <?= isset($settings['restaurant_phone']) ? $settings['restaurant_phone'] : '+63 912 345 6789' ?></a></li>
        <li><a href="#">📍 <?= isset($settings['restaurant_address']) ? $settings['restaurant_address'] : 'Your Address Here' ?></a></li>
        <li><a href="#">⏰ <?= isset($settings['restaurant_hours']) ? $settings['restaurant_hours'] : '10AM - 9PM Daily' ?></a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <span>© <?= date('Y') ?> <?= isset($settings['restaurant_name']) ? $settings['restaurant_name'] : 'Mang Inasar' ?>. All rights reserved.</span>
    <span>Made with ❤️ for Filipino food lovers</span>
  </div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
  var BASE_URL  = '<?= base_url() ?>';
  var DELIVERY_FEE = 50;
  var GCASH_INFO = {
    number: '<?= isset($settings['gcash_number']) ? addslashes($settings['gcash_number']) : '0917 XXX XXXX' ?>',
    name:   '<?= isset($settings['gcash_name'])   ? addslashes($settings['gcash_name'])   : 'Mang Inasar' ?>',
    qr:     '<?= isset($settings['gcash_qr'])     ? addslashes($settings['gcash_qr'])     : '' ?>'
  };
</script>
<script src="<?= base_url('assets/js/app.js') ?>"></script>
<?php if (isset($window_flashSuccess) || isset($_SESSION)): ?>
<script>
  <?php if (isset($window_flashSuccess)): ?>
    $(function(){ toast('<?= addslashes($window_flashSuccess) ?>', 'success'); });
  <?php endif; ?>
  <?php if (isset($_SERVER) && !empty($_SESSION['_ci_flashdata']['success'])): ?>
    $(function(){ if(window._flashSuccess) toast(window._flashSuccess,'success'); });
  <?php endif; ?>
</script>
<?php endif; ?>
<script>$(function(){ if(window._flashSuccess) toast(window._flashSuccess,'success'); });</script>
</body>
</html>
