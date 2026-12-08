<?php
$pageTitle = 'Home';
$activeNav = 'home';
require_once __DIR__ . '/includes/store_header.php';

$pdo = db();
$activeOffers = get_active_offers();

$categories = $pdo->query("
    SELECT c.*, COUNT(i.ItemId) AS ProductCount
    FROM category_master c
    LEFT JOIN item_master i ON i.CategoryId = c.CategoryId AND i.IsActive = 1
    WHERE c.IsActive = 1
    GROUP BY c.CategoryId
    ORDER BY c.CategoryId ASC
")->fetchAll();

$featuredItems = $pdo->query("
    SELECT i.*, c.CategoryName
    FROM item_master i
    LEFT JOIN category_master c ON c.CategoryId = i.CategoryId
    WHERE i.IsActive = 1
    ORDER BY i.IsTrending DESC, i.ItemId DESC
    LIMIT 8
")->fetchAll();
?>

<main class="container my-4 my-lg-5">
  <!-- Hero Section -->
  <section class="hero-banner p-4 p-md-5 mb-5">
    <div class="row align-items-center g-4">
      <div class="col-lg-6">
        <span class="hero-badge mb-3">New Season Collection</span>
        <h1 class="display-4 fw-bold mb-3">Effortless Style, Crafted for Every Occasion.</h1>
        <p class="lead opacity-75 mb-4">
          Discover curated dresses, crisp cotton shirts, everyday denim, and sporty essentials—with transparent pricing and Cash on Delivery.
        </p>
        <div class="d-flex flex-wrap gap-3">
          <a href="<?= e(url_for('Products.php')) ?>" class="btn btn-accent btn-lg px-4">
            Shop Dresses <i class="bi bi-arrow-right ms-1"></i>
          </a>
          <a href="<?= e(url_for('Offers.php')) ?>" class="btn btn-outline-light btn-lg rounded-pill px-4">
            View Active Offers
          </a>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="row g-3">
          <div class="col-6">
            <img src="<?= e(url_for('img/Jeans.jpg')) ?>" alt="Denim Collection" class="hero-collage-img">
          </div>
          <div class="col-6">
            <img src="<?= e(url_for('Products/1594.jpg')) ?>" alt="Cotton Shirts" class="hero-collage-img">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Active Offers Banner Strip -->
  <?php if (!empty($activeOffers)): ?>
    <section class="mb-5">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
          <h2 class="h3 fw-bold mb-1">Active Offers &amp; Deals</h2>
          <p class="text-muted small mb-0">Limited-time savings automatically applied at checkout.</p>
        </div>
        <a href="<?= e(url_for('Offers.php')) ?>" class="btn btn-sm btn-outline-dark rounded-pill px-3">All Offers</a>
      </div>
      <div class="row g-3">
        <?php foreach (array_slice($activeOffers, 0, 3) as $offer): ?>
          <div class="col-md-4">
            <div class="offer-card d-flex flex-column">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge bg-danger rounded-pill px-3 py-1"><?= e($offer['OfferType'] ?? 'Special') ?></span>
                <?php if ((float)$offer['DiscountPercent'] > 0): ?>
                  <span class="fw-bold text-success"><?= (int)$offer['DiscountPercent'] ?>% OFF</span>
                <?php endif; ?>
              </div>
              <h3 class="h5 fw-bold mb-2"><?= e($offer['Offer']) ?></h3>
              <p class="small text-muted mb-3 flex-grow-1"><?= e($offer['Detail']) ?></p>
              <div class="d-flex justify-content-between align-items-center small">
                <span class="text-muted"><i class="bi bi-clock me-1"></i>Valid until <?= e($offer['Valid']) ?></span>
                <a href="<?= e(url_for('Offers.php')) ?>" class="fw-semibold text-decoration-none">Explore &rarr;</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>

  <!-- Categories -->
  <section class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h2 class="h3 fw-bold mb-1">Shop by Category</h2>
        <p class="text-muted small mb-0">Browse our curated clothing departments.</p>
      </div>
      <a href="<?= e(url_for('Category.php')) ?>" class="btn btn-sm btn-outline-dark rounded-pill px-3">View All</a>
    </div>
    <div class="row g-3 g-md-4">
      <?php foreach ($categories as $cat): ?>
        <div class="col-6 col-md-4 col-lg-3">
          <a href="<?= e(url_for('Products.php?CategoryId=' . (int)$cat['CategoryId'])) ?>" class="category-card h-100">
            <img src="<?= e(category_image_url($cat['Image'])) ?>" alt="<?= e($cat['CategoryName']) ?>">
            <div class="p-3">
              <div class="d-flex justify-content-between align-items-center">
                <h3 class="h6 fw-bold mb-0"><?= e($cat['CategoryName']) ?></h3>
                <span class="badge bg-light text-dark border rounded-pill"><?= (int)$cat['ProductCount'] ?></span>
              </div>
              <p class="small text-muted mt-1 mb-0 text-truncate"><?= e($cat['Description']) ?></p>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- Featured Dresses -->
  <section class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h2 class="h3 fw-bold mb-1">Featured &amp; New Arrivals</h2>
        <p class="text-muted small mb-0">Freshly stocked styles ready to ship.</p>
      </div>
      <a href="<?= e(url_for('Products.php')) ?>" class="btn btn-sm btn-outline-dark rounded-pill px-3">Browse All</a>
    </div>
    <div class="row g-3 g-md-4">
      <?php foreach ($featuredItems as $item): ?>
        <?php include __DIR__ . '/includes/product_card.php'; ?>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- Store Promises -->
  <section class="surface-card p-4 p-md-5">
    <div class="row g-4 text-center text-md-start">
      <div class="col-md-4">
        <div class="d-flex align-items-center gap-3 justify-content-center justify-content-md-start">
          <div class="fs-2 text-success"><i class="bi bi-cash-coin"></i></div>
          <div>
            <h4 class="h6 fw-bold mb-1">Cash on Delivery</h4>
            <p class="small text-muted mb-0">Pay conveniently at your doorstep when your dress arrives.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="d-flex align-items-center gap-3 justify-content-center justify-content-md-start">
          <div class="fs-2 text-success"><i class="bi bi-patch-check"></i></div>
          <div>
            <h4 class="h6 fw-bold mb-1">Quality Fabric</h4>
            <p class="small text-muted mb-0">Inspected cotton, denim, and breathable blends.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="d-flex align-items-center gap-3 justify-content-center justify-content-md-start">
          <div class="fs-2 text-success"><i class="bi bi-truck"></i></div>
          <div>
            <h4 class="h6 fw-bold mb-1">Live Order Tracking</h4>
            <p class="small text-muted mb-0">Track every step from confirmation to delivery.</p>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/store_footer.php'; ?>
