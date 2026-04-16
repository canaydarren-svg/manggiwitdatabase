<section id="menu-page">
  <div class="section">
    <div class="section-label">🍽️ Full Menu</div>
    <h2 class="section-title">Our Menu</h2>
    <p class="section-sub">Browse all our offerings — something for everyone</p>

    <!-- Search Bar -->
    <div class="menu-search-wrap">
      <div class="menu-search-box">
        <span class="search-icon">🔍</span>
        <input type="text" id="menu-search" class="menu-search-input" placeholder="Search for a dish… e.g. Chicken, Bulalo, Halo-Halo">
        <button class="search-clear" id="search-clear" style="display:none">✕</button>
      </div>
      <div id="search-count" class="search-count" style="display:none"></div>
    </div>

    <!-- Category Tabs -->
    <div class="cat-tabs" id="cat-tabs">
      <button class="cat-tab active" data-cat="0">🍽️ All</button>
      <?php foreach ($categories as $cat): ?>
        <button class="cat-tab" data-cat="<?= $cat['id'] ?>">
          <?= $cat['emoji'] ?> <?= htmlspecialchars($cat['name']) ?>
        </button>
      <?php endforeach; ?>
    </div>

    <!-- Menu Grid -->
    <div id="menu-grid">
      <?php foreach ($categories as $cat): ?>
        <?php if (!empty($cat['items'])): ?>
        <div class="menu-cat-block fade-in" id="cat-<?= $cat['id'] ?>" data-cat="<?= $cat['id'] ?>">
          <div style="margin-bottom:18px">
            <div class="section-label"><?= $cat['emoji'] ?> <?= htmlspecialchars($cat['name']) ?></div>
            <h3 class="section-title"><?= htmlspecialchars($cat['name']) ?></h3>
            <?php if ($cat['description']): ?>
              <p class="section-sub"><?= htmlspecialchars($cat['description']) ?></p>
            <?php endif; ?>
          </div>
          <div class="food-grid">
            <?php foreach ($cat['items'] as $item): ?>
            <div class="food-card" data-name="<?= strtolower(htmlspecialchars($item['name'])) ?>" data-desc="<?= strtolower(htmlspecialchars($item['description'])) ?>">
              <div class="food-card-img-wrap">
                <?php if ($item['image']): ?>
                  <img src="<?= base_url('assets/images/food/' . $item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>"
                       onerror="this.parentElement.innerHTML='<div class=\'emoji-ph\'>🍽️</div>'">
                <?php else: ?>
                  <div class="emoji-ph">🍽️</div>
                <?php endif; ?>
                <?php if ($item['is_featured']): ?>
                  <span class="food-badge">⭐ Popular</span>
                <?php endif; ?>
              </div>
              <div class="food-card-body">
                <div class="food-cat"><?= htmlspecialchars($cat['name']) ?></div>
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
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
