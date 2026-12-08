<?php
$pageTitle = 'Special Offers';
$activeNav = 'offers';
require_once __DIR__ . '/includes/store_header.php';

$pdo = db();
$activeOffers = get_active_offers();
$trendingItems = $pdo->query("
    SELECT i.*, c.CategoryName
    FROM item_master i
    LEFT JOIN category_master c ON c.CategoryId = i.CategoryId
    WHERE i.IsActive = 1 AND (i.IsTrending = 1 OR i.Discount > 0)
    ORDER BY i.IsTrending DESC, i.ItemId DESC
    LIMIT 8
")->fetchAll();
?>

<main class="container my-4 my-lg-5">
  <section class="hero-banner p-4 p-md-5 mb-5">
    <span class="hero-badge mb-2">Limited-Time Deals</span>
    <h1 class="display-5 fw-bold mb-2">Festival, Trending &amp; Special Offers</h1>
    <p class="lead opacity-75 mb-0">Admin-curated discounts automatically reflected across eligible dresses. Expired offers are hidden automatically.</p>
  </section>

  <!-- Active Offers -->
  <section class="mb-5">
    <h2 class="h3 fw-bold mb-3">Active Promotions</h2>
    <?php if (empty($activeOffers)): ?>
      <div class="surface-card p-4 text-center text-muted">
        No active offers right now. Check back soon or browse our <a href="<?= e(url_for('Products.php')) ?>">full catalog</a>!
      </div>
    <?php else: ?>
      <div class="row g-4">
        <?php foreach ($activeOffers as $offer): ?>
          <?php
            $scopeLabel = 'All Dresses';
            $targetUrl = url_for('Products.php');
            if (($offer['ApplyScope'] ?? '') === 'category' && !empty($offer['CategoryId'])) {
                $scopeLabel = 'Selected Category';
                $targetUrl = url_for('Products.php?CategoryId=' . (int)$offer['CategoryId']);
            } elseif (($offer['ApplyScope'] ?? '') === 'product' && !empty($offer['ItemId'])) {
                $scopeLabel = 'Selected Dress';
                $targetUrl = url_for('ProductDetail.php?id=' . (int)$offer['ItemId']);
            }
          ?>
          <div class="col-md-6 col-lg-4">
            <div class="offer-card d-flex flex-column">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge bg-danger rounded-pill px-3 py-1"><?= e($offer['OfferType'] ?? 'Special') ?></span>
                <?php if ((float)$offer['DiscountPercent'] > 0): ?>
                  <span class="badge bg-success fs-6 rounded-pill px-3"><?= (int)$offer['DiscountPercent'] ?>% OFF</span>
                <?php endif; ?>
              </div>
              <h3 class="h4 fw-bold mb-2"><?= e($offer['Offer']) ?></h3>
              <p class="text-muted small mb-3 flex-grow-1"><?= e($offer['Detail']) ?></p>
              <div class="border-top pt-3 d-flex justify-content-between align-items-center small">
                <div>
                  <div class="text-muted"><i class="bi bi-tag me-1"></i><?= e($scopeLabel) ?></div>
                  <div class="text-danger fw-semibold"><i class="bi bi-calendar-event me-1"></i>Expires: <?= e($offer['Valid']) ?></div>
                </div>
                <a href="<?= e($targetUrl) ?>" class="btn btn-sm btn-accent px-3">Shop Now</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

  <!-- Discounted & Trending Dresses -->
  <?php if (!empty($trendingItems)): ?>
    <section>
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h3 fw-bold mb-0">Trending &amp; Discounted Dresses</h2>
        <a href="<?= e(url_for('Products.php')) ?>" class="btn btn-sm btn-outline-dark rounded-pill px-3">View All</a>
      </div>
      <div class="row g-3 g-md-4">
        <?php foreach ($trendingItems as $item): ?>
          <?php include __DIR__ . '/includes/product_card.php'; ?>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>
</main>

<?php require_once __DIR__ . '/includes/store_footer.php'; ?>
