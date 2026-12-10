<?php
require_once __DIR__ . '/includes/layout.php';
require_role('admin', 'admin2', 'pangkalan', 'instansi');

$u = $_SESSION['user'];
$pdo = db();
$pk = null;
$cards = [];
$recent = [];

if ($u['role'] === 'admin') {
    $cards = [
        ['Total Pengguna', (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn()],
        ['Total Pangkalan', (int)$pdo->query("SELECT COUNT(*) FROM pangkalan")->fetchColumn()],
        ['Akun Instansi', (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'instansi'")->fetchColumn()],
        ['Penerima LPJ', (int)$pdo->query("SELECT COUNT(*) FROM konsumen_lpj")->fetchColumn()],
    ];
} elseif ($u['role'] === 'admin2') {
    $cards = [
        ['Total Stok (tabung)', (int)$pdo->query("SELECT COALESCE(SUM(stok),0) FROM pangkalan")->fetchColumn()],
        ['Tersalur Hari Ini', (int)$pdo->query("SELECT COALESCE(SUM(jumlah),0) FROM penyaluran WHERE tanggal = CURDATE()")->fetchColumn()],
        ['Menunggu Konfirmasi', (int)$pdo->query("SELECT COUNT(*) FROM pasokan WHERE status = 'menunggu'")->fetchColumn()],
        ['Penerima LPJ', (int)$pdo->query("SELECT COUNT(*) FROM konsumen_lpj")->fetchColumn()],
    ];
} elseif ($u['role'] === 'pangkalan') {
    $pk = get_pangkalan($u['id']);
    if ($pk) {
        $s = $pdo->prepare("SELECT COALESCE(SUM(jumlah),0) FROM penyaluran WHERE pangkalan_id = ? AND tanggal = CURDATE()");
        $s->execute([$pk['id']]);
        $tersalur = (int)$s->fetchColumn();

        $p = $pdo->prepare("SELECT COUNT(*) FROM pasokan WHERE pangkalan_id = ? AND status = 'menunggu'");
        $p->execute([$pk['id']]);

        $cards = [
            ['Sisa Stok (tabung)', (int)$pk['stok']],
            ['Jatah Tabung', (int)$pk['jatah_tabung']],
            ['Tersalur Hari Ini', $tersalur],
            ['Pasokan Menunggu', (int)$p->fetchColumn()],
        ];

        $r = $pdo->prepare("SELECT py.tanggal, py.waktu, py.jumlah, pd.nama AS penerima
                            FROM penyaluran py LEFT JOIN penduduk pd ON pd.nik = py.nik
                            WHERE py.pangkalan_id = ? ORDER BY py.tanggal DESC, py.waktu DESC LIMIT 5");
        $r->execute([$pk['id']]);
        $recent = $r->fetchAll();
    }
} else {
    $cards = [
        ['Tersalur Bulan Ini', (int)$pdo->query("SELECT COALESCE(SUM(jumlah),0) FROM penyaluran WHERE YEAR(tanggal)=YEAR(CURDATE()) AND MONTH(tanggal)=MONTH(CURDATE())")->fetchColumn()],
        ['Tersalur Tahun Ini', (int)$pdo->query("SELECT COALESCE(SUM(jumlah),0) FROM penyaluran WHERE YEAR(tanggal)=YEAR(CURDATE())")->fetchColumn()],
        ['Pangkalan Aktif', (int)$pdo->query("SELECT COUNT(*) FROM pangkalan")->fetchColumn()],
        ['Penerima LPJ', (int)$pdo->query("SELECT COUNT(*) FROM konsumen_lpj")->fetchColumn()],
    ];
}

render_start('Dashboard');
?>
<section class="card welcome">
    <h2>Selamat datang, <?= e($u['nama']) ?> 👋</h2>
    <p class="muted"><?= date('l, d F Y') ?></p>
    <?php if ($u['role'] === 'pangkalan' && !$pk): ?>
        <div class="alert alert-danger">Akun ini belum terhubung ke data pangkalan. Hubungi admin.</div>
    <?php endif; ?>
    <?php if ($pk): ?>
        <p>Lokasi: <strong>Pangkalan ke-<?= e($pk['nomor_pangkalan']) ?></strong>, Desa <?= e($pk['desa']) ?>,
           Kec. <?= e($pk['kecamatan']) ?>, <?= e($pk['kabupaten']) ?>, <?= e($pk['provinsi']) ?></p>
    <?php endif; ?>
</section>

<div class="grid">
    <?php foreach ($cards as $i => [$label, $val]): ?>
        <div class="stat-card" style="--d: <?= $i * 0.1 ?>s">
            <div class="stat-label"><?= e($label) ?></div>
            <div class="stat-value" <?= is_int($val) ? 'data-count="' . $val . '"' : '' ?>><?= e($val) ?></div>
        </div>
    <?php endforeach; ?>
</div>

<?php if ($recent): ?>
<section class="card">
    <h2 class="card-title">Penyaluran Terakhir</h2>
    <div class="table-wrap">
    <table>
        <thead><tr><th>Tanggal</th><th>Waktu</th><th>Jumlah</th><th>Penerima</th></tr></thead>
        <tbody>
        <?php foreach ($recent as $r): ?>
            <tr>
                <td><?= e(date('d/m/Y', strtotime($r['tanggal']))) ?></td>
                <td><?= e(substr($r['waktu'], 0, 5)) ?></td>
                <td><?= e($r['jumlah']) ?> tabung</td>
                <td><?= e($r['penerima'] ?? 'Umum') ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</section>
<?php endif; ?>
<?php render_end(); ?>