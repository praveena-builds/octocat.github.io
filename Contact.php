<?php
$pageTitle = 'Contact Us';
$activeNav = 'contact';
require_once __DIR__ . '/includes/store_header.php';
?>

<main class="container my-5">
  <div class="row g-4 align-items-stretch">
    <div class="col-lg-6">
      <div class="surface-card p-4 p-md-5 h-100">
        <h1 class="h2 fw-bold mb-3">Contact Velure Cloth Store</h1>
        <p class="text-muted mb-4">Have a question about dress sizing, Cash on Delivery, or your recent order? Reach out to our team.</p>
        <div class="d-flex flex-column gap-3">
          <div class="d-flex align-items-start gap-3">
            <i class="bi bi-geo-alt-fill fs-4 text-success"></i>
            <div>
              <h6 class="fw-bold mb-0">Storefront &amp; Dispatch</h6>
              <p class="small text-muted mb-0">Online Cloth Shopping Complex, Navrangpura, Ahmedabad</p>
            </div>
          </div>
          <div class="d-flex align-items-start gap-3">
            <i class="bi bi-telephone-fill fs-4 text-success"></i>
            <div>
              <h6 class="fw-bold mb-0">Customer Support</h6>
              <p class="small text-muted mb-0">+91 79 2658 0000 (Mon–Sat, 9 AM – 7 PM)</p>
            </div>
          </div>
          <div class="d-flex align-items-start gap-3">
            <i class="bi bi-envelope-fill fs-4 text-success"></i>
            <div>
              <h6 class="fw-bold mb-0">Email</h6>
              <p class="small text-muted mb-0">support@velurecloths.local</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="surface-card p-4 p-md-5 h-100 d-flex flex-column justify-content-center">
        <h2 class="h4 fw-bold mb-2">Send Order Feedback</h2>
        <p class="text-muted small mb-4">Signed-in customers can submit feedback directly to our administration team.</p>
        <?php if (is_customer()): ?>
          <a href="<?= e(url_for('Customer/Feedback.php')) ?>" class="btn btn-brand btn-lg align-self-start px-4">Open Feedback Form</a>
        <?php else: ?>
          <a href="<?= e(url_for('login.php?role=Customer')) ?>" class="btn btn-accent btn-lg align-self-start px-4">Sign In to Send Feedback</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/store_footer.php'; ?>
