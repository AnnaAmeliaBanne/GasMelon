<?php
require_once __DIR__ . '/includes/layout.php';
require_role('instansi');
$pdo = db();

$q = trim($_GET['q'] ?? '');

$sql = "SELECT k.nik, pd.nama, pd.alamat,
               COUNT(py.id) AS kali,
               COALESCE(SUM(py.jumlah), 0) AS total,
               MAX(CONCAT(py.tanggal, ' ', py.waktu)) AS terakhir
        FROM konsumen_lpj k
        JOIN penduduk pd ON pd.nik = k.nik
        LEFT JOIN penyaluran py ON py.nik = k.nik
        WHERE pd.nama LIKE :q1 OR k.nik LIKE :q2
        GROUP BY k.nik, pd.nama, pd.alamat
        ORDER BY pd.nama
        LIMIT 500";
$params = [':q1' => "%$q%", ':q2' => "%$q%"];

if (($_GET['export'] ?? '') === 'csv') {
    $st = $pdo->prepare($sql);
    $st->execute($params);
    csv_download('daftar_penerima_lpj.csv', ['NIK', 'Nama', 'Alamat', 'Frekuensi', 'Total Tabung', 'Terakhir Beli'], $st);
    exit;
}

$st = $pdo->prepare($sql);
$st->execute($params);
$list = $st->fetchAll();

render_start('Pencarian Penerima LPJ');
?>
<section class="card">
    <div class="card-head">
        <h2 class="card-title">Pencarian Penerima LPJ 3 Kg</h2>
        <div class="export-btns">
            <a class="btn btn-sm btn-outline-dark" href="?<?= e(http_build_query(['q' => $q, 'export' => 'csv'])) ?>">⬇ Unduh CSV</a>
        </div>
    </div>
    <form method="get" class="search-bar">
        <input name="q" placeholder="Cari nama atau NIK" value="<?= e($q) ?>">
        <button class="btn">Cari</button>
    </form>
    <p class="muted" style="margin-top:14px"><?= count($list) ?> penerima ditemukan<?= $q !== '' ? ' untuk "' . e($q) . '"' : '' ?>.</p>
</section>

<section class="card">
    <div class="table-wrap">
    <table>
        <thead><tr><th>NIK</th><th>Nama</th><th>Alamat</th><th>Frekuensi</th><th>Total Tabung</th><th>Terakhir Beli</th></tr></thead>
        <tbody>
        <?php foreach ($list as $r): ?>
            <tr>
                <td><?= e($r['nik']) ?></td>
                <td><strong><?= e($r['nama']) ?></strong></td>
                <td><?= e($r['alamat']) ?></td>
                <td><?= (int)$r['kali'] ?> kali</td>
                <td><?= (int)$r['total'] ?> tabung</td>
                <td><?= $r['terakhir'] ? e(date('d/m/Y H:i', strtotime($r['terakhir']))) : '<span class="muted">Belum pernah</span>' ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$list): ?><tr><td colspan="6" class="muted">Tidak ada data yang cocok.</td></tr><?php endif; ?>
        </tbody>
    </table>
    </div>
</section>
<?php render_end(); ?>