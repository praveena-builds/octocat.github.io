<?php
$pageTitle = 'Create Account';
$activeNav = '';
require_once __DIR__ . '/includes/store_header.php';
?>

<main class="container my-5">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="surface-card p-4 p-md-5">
        <div class="mb-4">
          <h1 class="h2 fw-bold mb-1">Create Customer Account</h1>
          <p class="text-muted small mb-0">Join Velure to shop dresses, save delivery addresses, and track your orders.</p>
        </div>

        <form action="<?= e(url_for('Insert.php')) ?>" method="post" data-loading-form>
          <?= csrf_field() ?>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Full Name *</label>
              <input type="text" name="txtName" class="form-control" required maxlength="100">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Email Address *</label>
              <input type="email" name="txtEmail" class="form-control" required maxlength="120">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Mobile Number *</label>
              <input type="tel" name="txtMobile" class="form-control" required pattern="[0-9]{10,15}" placeholder="10-digit mobile">
            </div>
            <div class="col-md-3">
              <label class="form-label small fw-semibold">Gender *</label>
              <select name="rdGender" class="form-select" required>
                <option value="Female">Female</option>
                <option value="Male">Male</option>
                <option value="Other">Other</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label small fw-semibold">Birth Date *</label>
              <input type="date" name="txtDate" class="form-control" required>
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold">Street Address *</label>
              <textarea name="txtAddress" class="form-control" rows="2" required maxlength="255"></textarea>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">City *</label>
              <input type="text" name="cmbCity" class="form-control" required maxlength="100" placeholder="e.g. Ahmedabad">
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">State</label>
              <input type="text" name="txtState" class="form-control" maxlength="100">
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Postal Code</label>
              <input type="text" name="txtPostal" class="form-control" maxlength="20">
            </div>
            <hr class="my-2">
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Username *</label>
              <input type="text" name="txtUserName" class="form-control" required minlength="3" maxlength="60">
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Password *</label>
              <input type="password" name="txtPassword" class="form-control" required minlength="6">
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Confirm Password *</label>
              <input type="password" name="txtConfirmPassword" class="form-control" required minlength="6">
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center mt-4">
            <span class="small text-muted">Already registered? <a href="<?= e(url_for('login.php')) ?>" class="fw-semibold text-success">Sign in</a></span>
            <button type="submit" class="btn btn-brand btn-lg px-5">Register</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/store_footer.php'; ?>
