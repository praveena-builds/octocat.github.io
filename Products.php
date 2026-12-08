<?php
$pageTitle = 'Browse Dresses';
$activeNav = 'products';
require_once __DIR__ . '/includes/store_header.php';

$pdo = db();
$activeOffers = get_active_offers();

$q          = trim($_GET['q'] ?? '');
$categoryId = isset($_GET['CategoryId']) && $_GET['CategoryId'] !== '' ? (int)$_GET['CategoryId'] : 0;
$minPrice   = isset($_GET['min_price']) && $_GET['min_price'] !== '' ? (float)$_GET['min_price'] : null;
$maxPrice   = isset($_GET['max_price']) && $_GET['max_price'] !== '' ? (float)$_GET['max_price'] : null;
$size       = trim($_GET['size'] ?? '');
$color      = trim($_GET['color'] ?? '');
$sort       = $_GET['sort'] ?? 'newest';

$where = ['i.IsActive = 1'];
$params = [];

if ($q !== '') {
    $where[] = '(i.ItemName LIKE ? OR i.Brand LIKE ? OR i.Description LIKE ?)';
    $like = '%' . $q . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}
if ($categoryId > 0) {
    $where[] = 'i.CategoryId = ?';
    $params[] = $categoryId;
}
if ($minPrice !== null) {
    $where[] = 'i.Total >= ?';
    $params[] = $minPrice;
}
if ($maxPrice !== null) {
    $where[] = 'i.Total <= ?';
    $params[] = $maxPrice;
}
if ($size !== '') {
    $where[] = 'FIND_IN_SET(?, REPLACE(i.Size, " ", "")) > 0';
    $params[] = $size;
}
if ($color !== '') {
    $where[] = 'i.Colors LIKE ?';
    $params[] = '%' . $color . '%';
}

$orderBy = match ($sort) {
    'price_asc'  => 'i.Total ASC',
    'price_desc' => 'i.Total DESC',
    'name_asc'   => 'i.ItemName ASC',
    default      => 'i.ItemId DESC',
};

$sql = "SELECT i.*, c.CategoryName
        FROM item_master i
        LEFT JOIN category_master c ON c.CategoryId = i.CategoryId
        WHERE " . implode(' AND ', $where) . "
        ORDER BY {$orderBy}";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll();

$categories = $pdo->query("SELECT CategoryId, CategoryName FROM category_master WHERE IsActive = 1 ORDER BY CategoryName")->fetchAll();
?>

<main class="container my-4 my-lg-5">
  <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
    <div>
      <h1 class="h2 fw-bold mb-1">All Dresses &amp; Apparel</h1>
      <p class="text-muted small mb-0"><?= count($items) ?> item<?= count($items) === 1 ? '' : 's' ?> found</p>
    </div>
    <a href="<?= e(url_for('Offers.php')) ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3 align-self-start">
      <i class="bi bi-stars me-1"></i>View Active Offers
    </a>
  </div>

  <!-- Filter Bar -->
  <form method="get" action="<?= e(url_for('Products.php')) ?>" class="surface-card p-3 p-md-4 mb-4">
    <div class="row g-3 align-items-end">
      <div class="col-md-3">
        <label class="form-label small fw-semibold">Search Name or Brand</label>
        <input type="text" name="q" class="form-control" placeholder="e.g. Denim, CottonCraft" value="<?= e($q) ?>">
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label small fw-semibold">Category</label>
        <select name="CategoryId" class="form-select">
          <option value="">All Categories</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= (int)$cat['CategoryId'] ?>" <?= $categoryId === (int)$cat['CategoryId'] ? 'selected' : '' ?>>
              <?= e($cat['CategoryName']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-6 col-md-1">
        <label class="form-label small fw-semibold">Size</label>
        <select name="size" class="form-select">
          <option value="">Any</option>
          <?php foreach (['S', 'M', 'L', 'XL', 'XXL', '32'] as $sz): ?>
            <option value="<?= e($sz) ?>" <?= $size === $sz ? 'selected' : '' ?>><?= e($sz) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label small fw-semibold">Colour</label>
        <input type="text" name="color" class="form-control" placeholder="e.g. Black, Blue" value="<?= e($color) ?>">
      </div>
      <div class="col-3 col-md-1">
        <label class="form-label small fw-semibold">Min <?= e(APP_CURRENCY) ?></label>
        <input type="number" name="min_price" class="form-control" min="0" value="<?= $minPrice !== null ? e((string)$minPrice) : '' ?>">
      </div>
      <div class="col-3 col-md-1">
        <label class="form-label small fw-semibold">Max <?= e(APP_CURRENCY) ?></label>
        <input type="number" name="max_price" class="form-control" min="0" value="<?= $maxPrice !== null ? e((string)$maxPrice) : '' ?>">
      </div>
      <div class="col-md-2">
        <label class="form-label small fw-semibold">Sort By</label>
        <select name="sort" class="form-select">
          <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest</option>
          <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
          <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
          <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : '' ?>>Name: A-Z</option>
        </select>
      </div>
    </div>
    <div class="d-flex justify-content-end gap-2 mt-3">
      <a href="<?= e(url_for('Products.php')) ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Reset</a>
      <button type="submit" class="btn btn-sm btn-brand px-4">Apply Filters</button>
    </div>
  </form>

  <?php if (empty($items)): ?>
    <div class="surface-card p-5 text-center">
      <i class="bi bi-search fs-1 text-muted mb-3 d-block"></i>
      <h3 class="h5 fw-bold">No dresses matched your filters</h3>
      <p class="text-muted small mb-3">Try clearing some filters or searching with a different keyword.</p>
      <a href="<?= e(url_for('Products.php')) ?>" class="btn btn-brand px-4">Show All Dresses</a>
    </div>
  <?php else: ?>
    <div class="row g-3 g-md-4">
      <?php foreach ($items as $item): ?>
        <?php include __DIR__ . '/includes/product_card.php'; ?>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>

<?php require_once __DIR__ . '/includes/store_footer.php'; ?>
