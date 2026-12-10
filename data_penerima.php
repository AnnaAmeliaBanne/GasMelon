<?php
require_once __DIR__ . '/includes/layout.php';
require_role('instansi');
$pdo = db();

$q = trim($_GET['q'] ?? '');

$s = $pdo->prepare("
    SELECT k.nik, pd.nama, pd.alamat, pd.jenis_kelamin, k.created_at
    FROM konsumen_lpj k
    JOIN penduduk pd ON pd.nik = k.nik
    WHERE pd.nama LIKE :q1 OR k.nik LIKE :q2
    ORDER BY k.created_at DESC, pd.nama
    LIMIT 500");
$like = '%' . $q . '%';
$s->execute([':q1' => $like, ':q2' => $like]);
$list = $s->fetchAll();

$total = (int)$pdo->query("SELECT COUNT(*) FROM konsumen_lpj")->fetchColumn();

render_start('Data Penerima LPJ 3Kg');
?>
<section class="card">
    <div class="card-head">
        <h2 class="card-title">Daftar Penerima</h2>
        <span class="muted"><?= count($list) ?> dari <?= $total ?> penerima<?= $q !== '' ? ' untuk "' . e($q) . '"' : '' ?></span>
    </div>
    <form method="get" class="search-bar">
        <input name="q" placeholder="Cari nama atau NIK" value="<?= e($q) ?>" autofocus>
        <button class="btn">Cari</button>
        <?php if ($q !== ''): ?>
            <a class="btn btn-outline-dark" href="<?= BASE_URL ?>/data_penerima.php">Reset</a>
        <?php endif; ?>
    </form>
</section>

<section class="card">
    <div class="table-wrap">
    <table>
        <thead>
            <tr><th>NIK</th><th>Nama</th><th>Jenis Kelamin</th><th>Alamat</th><th>Didaftarkan</th></tr>
        </thead>
        <tbody>
        <?php foreach ($list as $r): ?>
            <tr>
                <td><?= e($r['nik']) ?></td>
                <td><strong><?= e($r['nama']) ?></strong></td>
                <td><?= $r['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                <td><?= e($r['alamat']) ?></td>
                <td><?= e(date('d/m/Y', strtotime($r['created_at']))) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$list): ?>
            <tr><td colspan="5" class="muted">Tidak ada penerima yang cocok.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</section>
<?php render_end(); ?>