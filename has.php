<?php
// hash.php - lihat hash password untuk akun admin dan admin2.
// Buka di browser: localhost/GasMelon/hash.php
// Hapus file ini setelah tidak dibutuhkan.

$akun = [
    'admin'  => 'admin123',
    'admin2' => 'admin2123',
];

foreach ($akun as $username => $password) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    echo '<p><strong>' . htmlspecialchars($username) . '</strong> | Password: '
       . htmlspecialchars($password) . '</p>';
    echo '<textarea rows="3" cols="80" readonly onclick="this.select()">'
       . htmlspecialchars($hash) . '</textarea><br><br>';
}