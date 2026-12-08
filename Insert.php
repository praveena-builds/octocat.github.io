<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . url_for('Register.php'));
    exit;
}

verify_csrf(url_for('Register.php'));

$name      = trim($_POST['txtName'] ?? '');
$address   = trim($_POST['txtAddress'] ?? '');
$city      = trim($_POST['cmbCity'] ?? '');
$state     = trim($_POST['txtState'] ?? '');
$postal    = trim($_POST['txtPostal'] ?? '');
$email     = trim($_POST['txtEmail'] ?? '');
$mobile    = trim($_POST['txtMobile'] ?? '');
$gender    = trim($_POST['rdGender'] ?? 'Female');
$birthDate = trim($_POST['txtDate'] ?? '');
$username  = trim($_POST['txtUserName'] ?? '');
$password  = $_POST['txtPassword'] ?? '';
$confirm   = $_POST['txtConfirmPassword'] ?? '';

if ($name === '' || $address === '' || $city === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $username === '' || strlen($password) < 6) {
    set_flash('error', 'Please complete all required fields with a valid email and a password of at least 6 characters.');
    header('Location: ' . url_for('Register.php'));
    exit;
}

if ($confirm !== '' && $password !== $confirm) {
    set_flash('error', 'Passwords do not match.');
    header('Location: ' . url_for('Register.php'));
    exit;
}

$pdo = db();

$chk = $pdo->prepare('SELECT COUNT(*) FROM `customer_registration` WHERE `UserName` = ? OR `Email` = ?');
$chk->execute([$username, $email]);
if ((int)$chk->fetchColumn() > 0) {
    set_flash('error', 'Username or email is already registered. Please choose another or sign in.');
    header('Location: ' . url_for('Register.php'));
    exit;
}

$hashed = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare('
    INSERT INTO `customer_registration`
    (`CustomerName`, `Address`, `City`, `State`, `PostalCode`, `Email`, `Mobile`, `Gender`, `BirthDate`, `UserName`, `Password`, `IsActive`)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)
');
$stmt->execute([
    $name,
    $address,
    $city,
    $state,
    $postal,
    $email,
    $mobile,
    $gender,
    $birthDate ?: '2000-01-01',
    $username,
    $hashed,
]);

set_flash('success', 'Registration completed successfully! You can now sign in.');
header('Location: ' . url_for('login.php?role=Customer'));
exit;
