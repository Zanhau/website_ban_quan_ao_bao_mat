<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/security.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('webtaikhoan.php');
}

if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    redirect('webtaikhoan.php?error=' . urlencode('CSRF token không hợp lệ.'));
}

$email = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';
$ip = $_SERVER['REMOTE_ADDR'] ?? null;
$userAgent = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255);

if (!validate_email_input($email) || !validate_password_input($password)) {
    log_login($pdo, $email, $ip, $userAgent, false);
    redirect('webtaikhoan.php?error=' . urlencode('Email hoặc mật khẩu không hợp lệ.'));
}


$stmt = $pdo->prepare('SELECT id, fullname, email, password_hash, role FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password_hash'])) {
    log_login($pdo, $email, $ip, $userAgent, false);
    redirect('webtaikhoan.php?error=' . urlencode('Sai email hoặc mật khẩu.'));
}


session_regenerate_id(true);

$_SESSION['user_id'] = (int)$user['id'];
$_SESSION['fullname'] = $user['fullname'];
$_SESSION['email'] = $user['email'];
$_SESSION['role'] = $user['role'];

log_login($pdo, $email, $ip, $userAgent, true);

if ($user['role'] === 'admin') {
    redirect('admin/dashboard.php');
}

redirect('profile.php');

function log_login(PDO $pdo, string $email, ?string $ip, string $userAgent, bool $success): void {
    $stmt = $pdo->prepare('INSERT INTO login_logs (email, ip_address, user_agent, success) VALUES (?, ?, ?, ?)');
    $stmt->execute([$email, $ip, $userAgent, $success ? 1 : 0]);
}
