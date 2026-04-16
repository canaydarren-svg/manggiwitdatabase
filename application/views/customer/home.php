<!-- HERO -->
<section class="hero" id="hero">
  <div class="hero-inner">
    <span class="hero-badge">🔥 Authentic Filipino Flavors</span>
    <h1>Taste the <em>Heart</em><br>of the Grill</h1>
    <p>From our charcoal pit to your doorstep — smoky, savory, and cooked with love.</p>
    <div class="hero-btns">
      <a href="<?= base_url('menu') ?>" class="btn btn-primary">🍗 Order Now</a>
      <a href="<?= base_url('track') ?>" class="btn btn-outline">📦 Track My Order</a>
    </div>
  </div>
</section>

<!-- FEATURED -->
<?php if (!empty($featured)): ?>
<section class="featured-band">
  <div class="section">
    <div class="section-label">⭐ Top Picks</div>
    <h2 class="section-title">Customer Favorites</h2>
    <p class="section-sub">Our most-loved dishes, ordered again and again</p>
    <div class="food-grid">
      <?php foreach ($featured as $item): ?>
      <div class="food-card">
        <div class="food-card-img-wrap">
          <?php if ($item['image']): ?>
            <img src="<?= base_url('assets/images/food/' . $item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>"
                 onerror="this.parentElement.innerHTML='<div class=\'emoji-ph\'>🍽️</div>'">
          <?php else: ?>
            <div class="emoji-ph">🍽️</div>
          <?php endif; ?>
          <span class="food-badge">⭐ Popular</span>
        </div>
        <div class="food-card-body">
          <div class="food-cat"><?= htmlspecialchars($item['category_name']) ?></div>
          <div class="food-name"><?= htmlspecialchars($item['name']) ?></div>
          <div class="food-desc"><?= htmlspecialchars($item['description']) ?></div>
          <div class="food-footer">
            <span class="food-price">₱<?= number_format($item['price'], 2) ?></span>
            <button class="add-btn"
              data-id="<?= $item['id'] ?>"
              data-name="<?= htmlspecialchars($item['name']) ?>"
              data-price="<?= $item['price'] ?>"
              data-image="<?= $item['image'] ?>">+ Add</button>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- WHY US -->
<section>
  <div class="section">
    <div class="why-grid">
      <div class="why-card fade-in">
        <span class="why-icon">🔥</span>
        <h3>Authentic Inasal</h3>
        <p>Marinated the traditional way using a secret family blend of spices and citrus.</p>
      </div>
      <div class="why-card fade-in">
        <span class="why-icon">🛵</span>
        <h3>Fast Delivery</h3>
        <p>Hot and fresh to your door. We take every order seriously and aim for speed.</p>
      </div>
      <div class="why-card fade-in">
        <span class="why-icon">❤️</span>
        <h3>Cooked with Love</h3>
        <p>Every dish is prepared with care, fresh ingredients, and a whole lot of passion.</p>
      </div>
      <div class="why-card fade-in">
        <span class="why-icon">💳</span>
        <h3>Easy Payment</h3>
        <p>Pay via cash on delivery or GCash — whatever is most convenient for you.</p>
      </div>
    </div>
  </div>
</section>

<!-- QUICK TRACK -->
<section class="track-section" id="track-quick">
  <div class="section">
    <div class="section-label">📦 Order Status</div>
    <h2 class="section-title">Track Your Order</h2>
    <p class="section-sub">Enter your order number to see live status</p>
    <form action="<?= base_url('track') ?>" method="get" style="display:flex;gap:12px;max-width:480px">
      <input type="text" name="order" class="form-control" placeholder="e.g. MI-ABC12345" style="flex:1;text-transform:uppercase">
      <button type="submit" class="btn btn-primary" style="flex-shrink:0">Track</button>
    </form>
  </div>
</section>
