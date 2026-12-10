<?php
// setup.php - siapkan tabel users dan dua akun:
//   admin  / admin123   (kelola pengguna)
//   admin2 / admin2123  (kelola stok dan laporan rekap)
// Buka sekali di browser: localhost/GasMelon/setup.php
// HAPUS file ini setelah berhasil.

require_once __DIR__ . '/config/db.php';

$pdo = db();
$log = [];

// 1. Tabel users
$pdo->exec("
    CREATE TABLE IF NOT EXISTS users (
        id          INT AUTO_INCREMENT PRIMARY KEY,
        username    VARCHAR(50)  NOT NULL UNIQUE,
        password    VARCHAR(255) NOT NULL,
        nama        VARCHAR(150) NOT NULL,
        role        ENUM('admin','admin2','pangkalan','instansi') NOT NULL,
        created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");
$log[] = 'Tabel users siap.';

// 2. Pastikan enum role mencakup admin2 (aman diulang)
$pdo->exec("ALTER TABLE users MODIFY role ENUM('admin','admin2','pangkalan','instansi') NOT NULL");
$log[] = 'Enum role sudah diperbarui.';

// 3. Buat atau perbarui kedua akun admin
$akun = [
    ['admin',  'admin123',  'Admin Pengguna',     'admin'],
    ['admin2', 'admin2123', 'Admin Stok & Rekap', 'admin2'],
];

$simpan = $pdo->prepare("
    INSERT INTO users (username, password, nama, role)
    VALUES (?, ?, ?, ?)
    ON DUPLICATE KEY UPDATE password = VALUES(password), nama = VALUES(nama), role = VALUES(role)");

foreach ($akun as [$username, $password, $nama, $role]) {
    $simpan->execute([$username, password_hash($password, PASSWORD_DEFAULT), $nama, $role]);
    $log[] = "Akun $username siap (password: $password, peran: $role).";
}

// Tampilkan hasil
echo '<h3>Setup selesai</h3><ul>';
foreach ($log as $baris) echo '<li>' . htmlspecialchars($baris) . '</li>';
echo '</ul><p>Login di <a href="index.php">index.php</a>. Hapus setup.php dan hash.php setelah ini.</p>';