<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (!empty($_SESSION['user'])) redirect('/dashboard.php');

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $s = db()->prepare("SELECT * FROM users WHERE username = ?");
    $s->execute([trim($_POST['username'] ?? '')]);
    $u = $s->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $u['id'], 'nama' => $u['nama'], 'role' => $u['role']];
        redirect('/dashboard.php');
    }
    $err = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | LPG kita</title>
    <meta name="theme-color" content="#1f4e89">
    <link rel="manifest" href="<?= BASE_URL ?>/manifest.json">
    <link rel="stylesheet" href="<?= BASE_URL ?>/style.css">
</head>
<body data-base="<?= BASE_URL ?>" class="loaded">
<div class="login-wrap">
    <div class="login-card">
        <div class="login-head">
            <img src="<?= BASE_URL ?>/logo.jpg" alt="Logo LPJ kita" class="logo-login">
            <h1 class="brand-title">LPG kita</h1>
            <p class="muted">Verifikasi penyaluran gas LPG 3 Kg</p>
        </div>
        <?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
        <form method="post">
            <?= csrf_field() ?>
            <label>Username</label>
            <input name="username" required autofocus>
            <label style="margin-top:14px">Password</label>
            <input name="password" type="password" required>
            <button class="btn login-btn">Masuk</button>
        </form>
    </div>
</div>
<script src="<?= BASE_URL ?>/app.js"></script>
</body>
</html>