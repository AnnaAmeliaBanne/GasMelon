<?php
require_once __DIR__ . '/bootstrap.php';

function render_start(string $title): void
{
    $u    = $_SESSION['user'] ?? ['nama' => '', 'role' => ''];
    $cur  = basename($_SERVER['SCRIPT_NAME']);
    $menu = [
        'admin'     => [['dashboard.php', 'Dashboard'], ['pengguna.php', 'Kelola Pengguna']],
        'admin2'    => [['dashboard.php', 'Dashboard'], ['stok.php', 'Stok Tabung'], ['laporan.php', 'Laporan Rekap']],
        'pangkalan' => [['dashboard.php', 'Dashboard'], ['penerimaan.php', 'Konfirmasi Penerimaan'],
                        ['penyaluran.php', 'Catat Penyaluran'], ['cari.php', 'Cari Konsumen'], ['laporan.php', 'Laporan']],
        'instansi'  => [['dashboard.php', 'Dashboard'], ['pencarian.php', 'Pencarian Penerima LPJ'],
                        ['konsumen.php', 'Data Penerima LPJ'], ['laporan.php', 'Laporan']],
    ];
    $links = $menu[$u['role']] ?? [];

    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | LPJ kita</title>
    <meta name="theme-color" content="#1f4e89">
    <link rel="manifest" href="<?= BASE_URL ?>/manifest.json">
    <link rel="stylesheet" href="<?= BASE_URL ?>/style.css">
</head>
<body data-base="<?= BASE_URL ?>" class="loaded role-<?= e($u['role']) ?>">
<header class="topbar">
    <div class="brand">
        <img src="<?= BASE_URL ?>/logo.jpg" class="brand-logo" alt="Logo LPJ kita">
        <span class="brand-name">LPJ kita</span>
    </div>
    <div class="topbar-right">
        <span class="user-info"><?= e($u['nama']) ?></span>
        <span id="netStatus" class="net online">● Online</span>
        <a class="btn btn-sm btn-outline-dark" href="<?= BASE_URL ?>/logout.php">Keluar</a>
    </div>
</header>
<div class="layout">
    <nav class="sidebar">
        <?php foreach ($links as [$href, $label]): ?>
            <a class="nav-link <?= $cur === $href ? 'active' : '' ?>" href="<?= BASE_URL ?>/<?= $href ?>"><?= e($label) ?></a>
        <?php endforeach; ?>
    </nav>
    <main class="content">
        <h1 class="page-title"><?= e($title) ?></h1>
        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type'] ?? 'success') ?>"><?= e($flash['msg'] ?? '') ?></div>
        <?php endif; ?>
<?php
}

function render_end(): void
{
    ?>
    </main>
</div>
<script src="<?= BASE_URL ?>/app.js"></script>
</body>
</html>
<?php
}