<?php
$pageTitle = 'Categories';
$activeNav = 'categories';
require_once __DIR__ . '/includes/store_header.php';

$categories = db()->query("
    SELECT c.*, COUNT(i.ItemId) AS ProductCount
    FROM category_master c
    LEFT JOIN item_master i ON i.CategoryId = c.CategoryId AND i.IsActive = 1
    WHERE c.IsActive = 1
    GROUP BY c.CategoryId
    ORDER BY c.CategoryName ASC
")->fetchAll();
?>

<main class="container my-4 my-lg-5">
  <div class="mb-4">
    <h1 class="h2 fw-bold mb-1">Clothing Categories</h1>
    <p class="text-muted small mb-0">Explore dresses and apparel organized by style.</p>
  </div>

  <div class="row g-4">
    <?php foreach ($categories as $cat): ?>
      <div class="col-sm-6 col-md-4 col-lg-3">
        <a href="<?= e(url_for('Products.php?CategoryId=' . (int)$cat['CategoryId'])) ?>" class="category-card h-100">
          <img src="<?= e(category_image_url($cat['Image'])) ?>" alt="<?= e($cat['CategoryName']) ?>">
          <div class="p-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <h2 class="h5 fw-bold mb-0"><?= e($cat['CategoryName']) ?></h2>
              <span class="badge bg-success-subtle text-success-emphasis rounded-pill"><?= (int)$cat['ProductCount'] ?> items</span>
            </div>
            <p class="small text-muted mb-2"><?= e($cat['Description']) ?></p>
            <span class="small fw-semibold text-success">Browse Category &rarr;</span>
          </div>
        </a>
      </div>
    <?php endforeach; ?>
  </div>
</main>

<?php require_once __DIR__ . '/includes/store_footer.php'; ?>
