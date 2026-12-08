<?php
$pageTitle = 'Product Details';
$activeNav = 'products';
require_once __DIR__ . '/includes/store_header.php';

$pdo = db();
$id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_GET['ItemId']) ? (int)$_GET['ItemId'] : 0);

$stmt = $pdo->prepare("
    SELECT i.*, c.CategoryName
    FROM item_master i
    LEFT JOIN category_master c ON c.CategoryId = i.CategoryId
    WHERE i.ItemId = ? AND i.IsActive = 1
");
$stmt->execute([$id]);
$item = $stmt->fetch();

if (!$item) {
    echo '<main class="container my-5"><div class="surface-card p-5 text-center"><h2 class="h4">Product Not Found</h2><p class="text-muted">This dress is unavailable or has been removed.</p><a href="' . e(url_for('Products.php')) . '" class="btn btn-brand">Back to Shop</a></div></main>';
    require_once __DIR__ . '/includes/store_footer.php';
    exit;
}

$activeOffers = get_active_offers();
$pricing = calculate_effective_pricing($item, $activeOffers);

$sizes = array_values(array_filter(array_map('trim', explode(',', (string)$item['Size']))));
if (empty($sizes)) {
    $sizes = ['Free Size'];
}
$colors = array_values(array_filter(array_map('trim', explode(',', (string)($item['Colors'] ?? '')))));
if (empty($colors)) {
    $colors = ['Standard'];
}

$stockQty = (int)$item['StockQty'];
$inStock = $stockQty > 0;

$relStmt = $pdo->prepare("
    SELECT i.*, c.CategoryName
    FROM item_master i
    LEFT JOIN category_master c ON c.CategoryId = i.CategoryId
    WHERE i.IsActive = 1 AND i.CategoryId = ? AND i.ItemId != ?
    ORDER BY i.ItemId DESC
    LIMIT 4
");
$relStmt->execute([$item['CategoryId'], $item['ItemId']]);
$related = $relStmt->fetchAll();
?>

<main class="container my-4 my-lg-5">
  <nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb small">
      <li class="breadcrumb-item"><a href="<?= e(url_for('index.php')) ?>">Home</a></li>
      <li class="breadcrumb-item"><a href="<?= e(url_for('Products.php')) ?>">Dresses</a></li>
      <?php if (!empty($item['CategoryName'])): ?>
        <li class="breadcrumb-item"><a href="<?= e(url_for('Products.php?CategoryId=' . (int)$item['CategoryId'])) ?>"><?= e($item['CategoryName']) ?></a></li>
      <?php endif; ?>
      <li class="breadcrumb-item active" aria-current="page"><?= e($item['ItemName']) ?></li>
    </ol>
  </nav>

  <div class="surface-card p-3 p-md-5 mb-5">
    <div class="row g-4 g-lg-5 align-items-start">
      <div class="col-lg-6">
        <div class="position-relative rounded-4 overflow-hidden bg-light border">
          <img src="<?= e(product_image_url($item['Image'])) ?>" alt="<?= e($item['ItemName']) ?>" class="w-100" style="max-height:540px; object-fit:cover;">
          <?php if ($pricing['discount_percent'] > 0): ?>
            <span class="badge-sale fs-6 px-3 py-2"><?= $pricing['discount_percent'] ?>% OFF</span>
          <?php endif; ?>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="d-flex align-items-center gap-2 mb-2">
          <span class="product-brand"><?= e($item['Brand'] ?: 'Velure') ?></span>
          <?php if (!empty($item['CategoryName'])): ?>
            <span class="badge bg-light text-dark border rounded-pill"><?= e($item['CategoryName']) ?></span>
          <?php endif; ?>
        </div>

        <h1 class="display-6 fw-bold mb-3"><?= e($item['ItemName']) ?></h1>

        <div class="d-flex align-items-baseline gap-3 mb-3">
          <span class="fs-2 fw-bold text-success"><?= format_price($pricing['final_price']) ?></span>
          <?php if ($pricing['final_price'] < $pricing['original_price']): ?>
            <span class="fs-5 text-muted text-decoration-line-through"><?= format_price($pricing['original_price']) ?></span>
            <span class="badge bg-danger-subtle text-danger-emphasis border border-danger-subtle rounded-pill">
              Save <?= format_price($pricing['savings']) ?> (<?= $pricing['discount_percent'] ?>% OFF)
            </span>
          <?php endif; ?>
        </div>

        <?php if (!empty($pricing['applied_offer'])): ?>
          <div class="alert alert-success py-2 px-3 small d-inline-flex align-items-center gap-2 mb-3">
            <i class="bi bi-stars"></i>
            <span>Offer Applied: <strong><?= e($pricing['applied_offer']['Offer']) ?></strong> (valid until <?= e($pricing['applied_offer']['Valid']) ?>)</span>
          </div>
        <?php endif; ?>

        <p class="text-muted mb-4"><?= nl2br(e($item['Description'])) ?></p>

        <div class="mb-3">
          <?php if ($inStock): ?>
            <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle px-3 py-2 rounded-pill">
              <i class="bi bi-check-circle-fill me-1"></i>In Stock (<?= $stockQty ?> available)
            </span>
          <?php else: ?>
            <span class="badge bg-danger-subtle text-danger-emphasis border border-danger-subtle px-3 py-2 rounded-pill">
              <i class="bi bi-x-circle-fill me-1"></i>Out of Stock — Cannot be ordered right now
            </span>
          <?php endif; ?>
        </div>

        <form action="<?= e(url_for('Customer/Insert.php?Id=' . (int)$item['ItemId'])) ?>" method="post" data-loading-form>
          <?= csrf_field() ?>
          <input type="hidden" name="item_id" value="<?= (int)$item['ItemId'] ?>">

          <!-- Sizes -->
          <div class="mb-3">
            <label class="form-label fw-semibold small text-uppercase">Select Size</label>
            <div class="d-flex flex-wrap gap-2">
              <?php foreach ($sizes as $idx => $sz): ?>
                <input type="radio" class="btn-check" name="selected_size" id="size_<?= $idx ?>" value="<?= e($sz) ?>" <?= $idx === 0 ? 'checked' : '' ?> <?= !$inStock ? 'disabled' : '' ?>>
                <label class="size-pill" for="size_<?= $idx ?>"><?= e($sz) ?></label>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Colors -->
          <div class="mb-4">
            <label class="form-label fw-semibold small text-uppercase">Select Colour</label>
            <div class="d-flex flex-wrap gap-2">
              <?php foreach ($colors as $idx => $col): ?>
                <input type="radio" class="btn-check" name="selected_color" id="color_<?= $idx ?>" value="<?= e($col) ?>" <?= $idx === 0 ? 'checked' : '' ?> <?= !$inStock ? 'disabled' : '' ?>>
                <label class="color-swatch" for="color_<?= $idx ?>"><?= e($col) ?></label>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Quantity & Actions -->
          <div class="row g-3 align-items-center mb-4">
            <div class="col-auto">
              <label class="form-label fw-semibold small text-uppercase d-block">Quantity</label>
              <div class="input-group" style="width:136px;" data-qty-stepper>
                <button class="btn btn-outline-secondary" type="button" data-qty-dec <?= !$inStock ? 'disabled' : '' ?>>-</button>
                <input type="number" name="txtQty" class="form-control text-center fw-bold" value="1" min="1" max="<?= max(1, $stockQty) ?>" <?= !$inStock ? 'disabled' : '' ?>>
                <button class="btn btn-outline-secondary" type="button" data-qty-inc <?= !$inStock ? 'disabled' : '' ?>>+</button>
              </div>
            </div>
          </div>

          <div class="d-flex flex-wrap gap-3">
            <button type="submit" name="action" value="add" class="btn btn-brand btn-lg px-4 flex-grow-1" <?= !$inStock ? 'disabled' : '' ?>>
              <i class="bi bi-bag-plus me-2"></i><?= $inStock ? 'Add to Cart' : 'Out of Stock' ?>
            </button>
            <button type="submit" name="action" value="buy_now" class="btn btn-accent btn-lg px-4 flex-grow-1" <?= !$inStock ? 'disabled' : '' ?>>
              <i class="bi bi-lightning-charge me-1"></i>Buy Now (COD)
            </button>
          </div>
          <?php if (!is_customer()): ?>
            <div class="form-text mt-2">You will be asked to sign in as a customer to add items to your cart.</div>
          <?php endif; ?>
        </form>
      </div>
    </div>
  </div>

  <?php if (!empty($related)): ?>
    <section>
      <h2 class="h3 fw-bold mb-3">Related Dresses</h2>
      <div class="row g-3 g-md-4">
        <?php foreach ($related as $item): ?>
          <?php include __DIR__ . '/includes/product_card.php'; ?>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>
</main>

<?php require_once __DIR__ . '/includes/store_footer.php'; ?>
