<?php
require_once __DIR__ . '/includes/security.php';
require_login();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="shopaoquan.css">
    <title>Tài khoản của tôi</title>
</head>
<body>
    <main style="max-width: 800px; margin: 40px auto; padding: 24px;">
        <h1>Xin chào, <?= h($_SESSION['fullname'] ?? '') ?></h1>
        <p>Email: <?= h($_SESSION['email'] ?? '') ?></p>
        <p>Vai trò: <?= h($_SESSION['role'] ?? '') ?></p>
        <?php if (is_admin()): ?>
            <p><a href="admin/dashboard.php">Vào trang quản trị</a></p>
        <?php endif; ?>
        <p><a href="shopaoquan.html">Về trang chủ</a> | <a href="logout.php">Đăng xuất</a></p>
    </main>
</body>
</html>
