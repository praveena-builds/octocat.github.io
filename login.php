<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';

$defaultRole = ($_GET['role'] ?? 'Customer') === 'Admin' ? 'Admin' : 'Customer';
$next = $_GET['next'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf(url_for('login.php'));

    $username = trim($_POST['txtUserName'] ?? '');
    $password = $_POST['txtPassword'] ?? '';
    $userType = ($_POST['rdType'] ?? 'Customer') === 'Admin' ? 'Admin' : 'Customer';
    $nextPost = trim($_POST['next'] ?? '');

    if ($username === '' || $password === '') {
        set_flash('error', 'Please enter both username and password.');
        header('Location: ' . url_for('login.php?role=' . urlencode($userType)));
        exit;
    }

    $pdo = db();

    if ($userType === 'Admin') {
        $stmt = $pdo->prepare('SELECT * FROM `admin_master` WHERE `UserName` = ? LIMIT 1');
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && verify_and_upgrade_password($password, $admin['Password'], 'admin_master', 'AdminId', (int)$admin['AdminId'])) {
            session_regenerate_id(true);
            $_SESSION['UserRole']  = 'Admin';
            $_SESSION['AdminId']   = (int)$admin['AdminId'];
            $_SESSION['AdminName'] = $admin['FullName'] ?: $admin['UserName'];
            unset($_SESSION['ID'], $_SESSION['Name']);
            set_flash('success', 'Welcome back, ' . $_SESSION['AdminName'] . '!');
            header('Location: ' . url_for('Admin/index.php'));
            exit;
        }

        set_flash('error', 'Invalid administrator username or password.');
        header('Location: ' . url_for('login.php?role=Admin'));
        exit;
    }

    // Customer login
    $stmt = $pdo->prepare('SELECT * FROM `customer_registration` WHERE `UserName` = ? LIMIT 1');
    $stmt->execute([$username]);
    $customer = $stmt->fetch();

    if ($customer && verify_and_upgrade_password($password, $customer['Password'], 'customer_registration', 'CustomerId', (int)$customer['CustomerId'])) {
        if (isset($customer['IsActive']) && (int)$customer['IsActive'] === 0) {
            set_flash('error', 'Your customer account has been deactivated. Please contact support.');
            header('Location: ' . url_for('login.php?role=Customer'));
            exit;
        }

        session_regenerate_id(true);
        $_SESSION['UserRole'] = 'Customer';
        $_SESSION['ID']       = (int)$customer['CustomerId'];
        $_SESSION['Name']     = $customer['CustomerName'];
        unset($_SESSION['AdminId'], $_SESSION['AdminName']);

        set_flash('success', 'Welcome back, ' . $customer['CustomerName'] . '!');
        if ($nextPost !== '' && str_starts_with($nextPost, '/') && !str_starts_with($nextPost, '//')) {
            header('Location: ' . $nextPost);
        } else {
            header('Location: ' . url_for('Customer/index.php'));
        }
        exit;
    }

    set_flash('error', 'Invalid customer username or password.');
    header('Location: ' . url_for('login.php?role=Customer'));
    exit;
}

$pageTitle = 'Sign In';
require_once __DIR__ . '/includes/store_header.php';
?>

<main class="container my-5">
  <div class="row justify-content-center">
    <div class="col-md-7 col-lg-5">
      <div class="surface-card p-4 p-md-5">
        <div class="text-center mb-4">
          <h1 class="h2 fw-bold mb-1">Welcome Back</h1>
          <p class="text-muted small mb-0">Sign in to your Velure account</p>
        </div>

        <form method="post" action="<?= e(url_for('login.php')) ?>" data-loading-form>
          <?= csrf_field() ?>
          <input type="hidden" name="next" value="<?= e($next) ?>">

          <div class="mb-3">
            <label class="form-label fw-semibold small">Account Type</label>
            <div class="btn-group w-100" role="group">
              <input type="radio" class="btn-check" name="rdType" id="roleCustomer" value="Customer" <?= $defaultRole === 'Customer' ? 'checked' : '' ?>>
              <label class="btn btn-outline-success" for="roleCustomer"><i class="bi bi-person me-1"></i>Customer</label>

              <input type="radio" class="btn-check" name="rdType" id="roleAdmin" value="Admin" <?= $defaultRole === 'Admin' ? 'checked' : '' ?>>
              <label class="btn btn-outline-success" for="roleAdmin"><i class="bi bi-shield-lock me-1"></i>Admin</label>
            </div>
          </div>

          <div class="mb-3">
            <label for="txtUserName" class="form-label fw-semibold small">Username</label>
            <input type="text" class="form-control" id="txtUserName" name="txtUserName" required autocomplete="username">
          </div>

          <div class="mb-4">
            <label for="txtPassword" class="form-label fw-semibold small">Password</label>
            <input type="password" class="form-control" id="txtPassword" name="txtPassword" required autocomplete="current-password">
          </div>

          <button type="submit" class="btn btn-brand w-100 btn-lg mb-3">Sign In</button>
        </form>

        <div class="text-center small text-muted">
          New to Velure? <a href="<?= e(url_for('Register.php')) ?>" class="fw-semibold text-success">Create an account</a>
        </div>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/store_footer.php'; ?>
