<?php
require_once __DIR__ . '/includes/security.php';
$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Security-Policy" content="default-src 'self'; img-src 'self' https: data:; style-src 'self' https://fonts.googleapis.com https://unpkg.com 'unsafe-inline'; font-src 'self' https://fonts.gstatic.com https://unpkg.com; script-src 'self' 'unsafe-inline'; object-src 'none'; base-uri 'self'; form-action 'self';">
    <link rel="stylesheet" href="webtaikhoan.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <title>Cửa Hàng Áo Quần Nam</title>
</head>

<body>
    <?php if ($success): ?>
        <div style="position:fixed;top:15px;left:50%;transform:translateX(-50%);background:#d1fae5;color:#065f46;padding:10px 16px;border-radius:8px;z-index:9999;">
            <?= h($success) ?>
        </div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div style="position:fixed;top:15px;left:50%;transform:translateX(-50%);background:#fee2e2;color:#991b1b;padding:10px 16px;border-radius:8px;z-index:9999;">
            <?= h($error) ?>
        </div>
    <?php endif; ?>

    <div class="container" id="container">
        <div class="form-container sign-up">
            <form action="register.php" method="post" autocomplete="on">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <h1>Tạo tài khoản</h1>
                <div class="social-icons">
                    <a href="#" class="icons"><i class='bx bxl-google'></i></a>
                    <a href="#" class="icons"><i class='bx bxl-facebook'></i></a>
                    <a href="#" class="icons"><i class='bx bxl-github'></i></a>
                    <a href="#" class="icons"><i class='bx bxl-linkedin'></i></a>
                </div>
                <span>Đăng kí với E-mail</span>
                <input type="text" name="fullname" placeholder="Tên" required maxlength="100" autocomplete="name">
                <input type="email" name="email" placeholder="Nhập E-mail" required maxlength="150" autocomplete="email">
                <input type="password" name="password" placeholder="Mật khẩu" required minlength="8" maxlength="72" autocomplete="new-password">
                <button type="submit">Đăng kí</button>
            </form>
        </div>

        <div class="form-container sign-in">
            <form action="login.php" method="post" autocomplete="on">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <h1>Đăng nhập</h1>
                <div class="social-icons">
                    <a href="#" class="icons"><i class='bx bxl-google'></i></a>
                    <a href="#" class="icons"><i class='bx bxl-facebook'></i></a>
                    <a href="#" class="icons"><i class='bx bxl-github'></i></a>
                    <a href="#" class="icons"><i class='bx bxl-linkedin'></i></a>
                </div>
                <span>Nhập tài khoản và mật khẩu</span>
                <input type="email" name="email" placeholder="Email" required maxlength="150" autocomplete="email">
                <input type="password" name="password" placeholder="Mật khẩu" required minlength="8" maxlength="72" autocomplete="current-password">
                <a href="#">Quên mật khẩu?</a>
                <button type="submit">Đăng nhập</button>
            </form>
        </div>

        <div class="toggle-container">
            <div class="toggle">
                <div class="toggle-panel toggle-left">
                    <h1>Chào mừng bạn đến với <br>Shop MVISU</h1>
                    <p>Đăng nhâp với tài khoản và mật khẩu</p>
                    <button class="hidden" id="login">Đăng nhập</button>
                </div>
                <div class="toggle-panel toggle-right">
                    <p>Chưa có tài khoản </p>
                    <button class="hidden" id="register">Đăng Kí</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const container = document.getElementById('container');
        const registerBtn = document.getElementById('register');
        const loginBtn = document.getElementById('login');

        registerBtn.addEventListener('click', () => {
            container.classList.add("active");
        });

        loginBtn.addEventListener('click', () => {
            container.classList.remove("active");
        });
    </script>
</body>
</html>
