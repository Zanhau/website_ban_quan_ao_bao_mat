<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/security.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('webtaikhoan.php');
}

if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    redirect('webtaikhoan.php?error=' . urlencode('CSRF token không hợp lệ.'));
}

$fullname = trim($_POST['fullname'] ?? '');
$email = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';

if ($fullname === '' || mb_strlen($fullname) > 100) {
    redirect('webtaikhoan.php?error=' . urlencode('Họ tên không hợp lệ.'));
}

if (!validate_email_input($email)) {
    redirect('webtaikhoan.php?error=' . urlencode('Email không hợp lệ.'));
}

if (!validate_password_input($password)) {
    redirect('webtaikhoan.php?error=' . urlencode('Mật khẩu phải từ 8 đến 72 ký tự.'));
}

// Prepared statement: dữ liệu email không được nối trực tiếp vào câu SQL.
$stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
if ($stmt->fetch()) {
    redirect('webtaikhoan.php?error=' . urlencode('Email đã tồn tại.'));
}

// Hash mật khẩu bằng password_hash. PHP hiện dùng bcrypt cho PASSWORD_DEFAULT.
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare('INSERT INTO users (fullname, email, password_hash, role) VALUES (?, ?, ?, ?)');
$stmt->execute([$fullname, $email, $passwordHash, 'user']);

redirect('webtaikhoan.php?success=' . urlencode('Đăng ký thành công. Em có thể đăng nhập.'));
