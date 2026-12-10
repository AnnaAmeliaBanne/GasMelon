<?php
require_once __DIR__ . '/includes/layout.php';
require_role('admin2', 'pangkalan', 'instansi');
$pdo = db();
$u   = $_SESSION['user'];

// ---------- PARAMETER ----------
$periode = in_array($_GET['periode'] ?? '', ['harian','mingguan','bulanan','tahunan'], true) ? $_GET['periode'] : 'harian';
$tgl     = $_GET['tanggal'] ?? date('Y-m-d');
if (!strtotime($tgl)) $tgl = date('Y-m-d');
$level   = in_array($_GET['level'] ?? '', ['provinsi','kabupaten','kecamatan','desa','pangkalan'], true) ? $_GET['level'] : 'provinsi';
$prov  = (int)($_GET['prov'] ?? 0);
$kab   = (int)($_GET['kab'] ?? 0);
$kec   = (int)($_GET['kec'] ?? 0);
$desa  = (int)($_GET['desa'] ?? 0);

[$start, $end, $label] = periode_range($periode, $tgl);

$from = "FROM penyaluran py
    JOIN pangkalan pk ON pk.id = py.pangkalan_id
    JOIN desa d       ON d.id = pk.desa_id
    JOIN kecamatan kc ON kc.id = d.kecamatan_id
    JOIN kabupaten kb ON kb.id = kc.kabupaten_id
    JOIN provinsi pv  ON pv.id = kb.provinsi_id
    LEFT JOIN penduduk pd ON pd.nik = py.nik";

$where  = ['py.tanggal BETWEEN ? AND ?'];
$params = [$start, $end];
$isPangkalan = $u['role'] === 'pangkalan';
$provList = $kabList = $kecList = $desaList = [];

if ($isPangkalan) {
    $pk = get_pangkalan($u['id']);
    $where[]  = 'py.pangkalan_id = ?';
    $params[] = $pk['id'] ?? 0;
} else {
    $provList = $pdo->query("SELECT id, nama FROM provinsi ORDER BY nama")->fetchAll();
    if ($prov) {
        $s = $pdo->prepare("SELECT id, nama FROM kabupaten WHERE provinsi_id = ? ORDER BY nama");
        $s->execute([$prov]); $kabList = $s->fetchAll();
    }
    if ($kab && !in_array($kab, array_column($kabList, 'id'))) $kab = 0;
    if ($kab) {
        $s = $pdo->prepare("SELECT id, nama FROM kecamatan WHERE kabupaten_id = ? ORDER BY nama");
        $s->execute([$kab]); $kecList = $s->fetchAll();
    }
    if ($kec && !in_array($kec, array_column($kecList, 'id'))) $kec = 0;
    if ($kec) {
        $s = $pdo->prepare("SELECT id, nama FROM desa WHERE kecamatan_id = ? ORDER BY nama");
        $s->execute([$kec]); $desaList = $s->fetchAll();
    }
    if ($desa && !in_array($desa, array_column($desaList, 'id'))) $desa = 0;

    if ($prov) { $where[] = 'pv.id = ?'; $params[] = $prov; }
    if ($kab)  { $where[] = 'kb.id = ?'; $params[] = $kab; }
    if ($kec)  { $where[] = 'kc.id = ?'; $params[] = $kec; }
    if ($desa) { $where[] = 'd.id = ?';  $params[] = $desa; }
}
$wsql = implode(' AND ', $where);

// ---------- QUERY REKAP PER LEVEL ----------
$grp = [
    'provinsi'  => ['pv.id', 'pv.nama'],
    'kabupaten' => ['kb.id', 'kb.nama'],
    'kecamatan' => ['kc.id', 'kc.nama'],
    'desa'      => ['d.id',  'd.nama'],
    'pangkalan' => ['pk.id', "CONCAT('Pangkalan ke-', pk.nomor_pangkalan, ' - ', d.nama)"],
][$level];

$rekapSql = "SELECT {$grp[1]} AS nama, SUM(py.jumlah) AS total, COUNT(*) AS transaksi
             $from WHERE $wsql
             GROUP BY {$grp[0]}, {$grp[1]} ORDER BY total DESC";

$detailSql = "SELECT py.tanggal, py.waktu, pv.nama AS provinsi, kb.nama AS kabupaten, kc.nama AS kecamatan,
                     d.nama AS desa, pk.nomor_pangkalan, py.nik, pd.nama AS penerima, py.jumlah, py.catatan
              $from WHERE $wsql ORDER BY py.tanggal DESC, py.waktu DESC";

// ---------- EKSPOR CSV ----------
if (in_array($_GET['export'] ?? '', ['rekap', 'detail'], true)) {
    $file = 'laporan_' . $periode . '_' . $tgl . '_' . $_GET['export'] . '.csv';
    if ($_GET['export'] === 'rekap') {
        $st = $pdo->prepare($rekapSql); $st->execute($params);
        csv_download($file, ['Wilayah', 'Total Tabung', 'Jumlah Transaksi'], $st);
    } else {
        $st = $pdo->prepare($detailSql); $st->execute($params);
        csv_download($file, ['Tanggal','Waktu','Provinsi','Kabupaten','Kecamatan','Desa','Pangkalan','NIK','Penerima','Jumlah Tabung','Catatan'], $st);
    }
}

$st = $pdo->prepare($rekapSql); $st->execute($params);
$rekap = $st->fetchAll();
$st = $pdo->prepare($detailSql . ' LIMIT 300'); $st->execute($params);
$detail = $st->fetchAll();

$totalTabung = array_sum(array_column($rekap, 'total'));
$totalTrx    = array_sum(array_column($rekap, 'transaksi'));
$maxTotal    = max(array_column($rekap, 'total') ?: [1]);
$qs          = $_GET;

render_start('Laporan Penyaluran');
?>
<form method="get" class="card filter-bar">
    <div>
        <label>Periode</label>
        <select name="periode" onchange="this.form.submit()">
            <?php foreach (['harian'=>'Harian','mingguan'=>'Mingguan','bulanan'=>'Bulanan','tahunan'=>'Tahunan'] as $k => $v): ?>
                <option value="<?= $k ?>" <?= $periode === $k ? 'selected' : '' ?>><?= $v ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label>Tanggal Acuan</label>
        <input type="date" name="tanggal" value="<?= e($tgl) ?>" onchange="this.form.submit()">
    </div>
    <?php if (!$isPangkalan): ?>
    <div>
        <label>Provinsi</label>
        <select name="prov" onchange="this.form.submit()">
            <option value="0">Semua</option>
            <?php foreach ($provList as $r): ?>
                <option value="<?= $r['id'] ?>" <?= $prov == $r['id'] ? 'selected' : '' ?>><?= e($r['nama']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label>Kabupaten/Kota</label>
        <select name="kab" onchange="this.form.submit()">
            <option value="0">Semua</option>
            <?php foreach ($kabList as $r): ?>
                <option value="<?= $r['id'] ?>" <?= $kab == $r['id'] ? 'selected' : '' ?>><?= e($r['nama']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label>Kecamatan</label>
        <select name="kec" onchange="this.form.submit()">
            <option value="0">Semua</option>
            <?php foreach ($kecList as $r): ?>
                <option value="<?= $r['id'] ?>" <?= $kec == $r['id'] ? 'selected' : '' ?>><?= e($r['nama']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label>Desa/Kelurahan</label>
        <select name="desa" onchange="this.form.submit()">
            <option value="0">Semua</option>
            <?php foreach ($desaList as $r): ?>
                <option value="<?= $r['id'] ?>" <?= $desa == $r['id'] ? 'selected' : '' ?>><?= e($r['nama']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <?php endif; ?>
    <div>
        <label>Rincian Per</label>
        <select name="level" onchange="this.form.submit()">
            <?php foreach (['provinsi'=>'Provinsi','kabupaten'=>'Kabupaten','kecamatan'=>'Kecamatan','desa'=>'Desa','pangkalan'=>'Pangkalan'] as $k => $v): ?>
                <option value="<?= $k ?>" <?= $level === $k ? 'selected' : '' ?>><?= $v ?></option>
            <?php endforeach; ?>
        </select>
    </div>
</form>

<div class="grid">
    <div class="stat-card"><div class="stat-label">Periode</div><div class="stat-value small"><?= e($label) ?></div></div>
    <div class="stat-card" style="--d:.1s"><div class="stat-label">Total Tabung</div><div class="stat-value" data-count="<?= (int)$totalTabung ?>"><?= (int)$totalTabung ?></div></div>
    <div class="stat-card" style="--d:.2s"><div class="stat-label">Jumlah Transaksi</div><div class="stat-value" data-count="<?= (int)$totalTrx ?>"><?= (int)$totalTrx ?></div></div>
</div>

<section class="card">
    <div class="card-head">
        <h2 class="card-title">Rekap per <?= e(ucfirst($level)) ?></h2>
        <div class="export-btns">
            <a class="btn btn-sm" href="?<?= e(http_build_query(array_merge($qs, ['export' => 'rekap']))) ?>">⬇ Unduh Rekap (CSV)</a>
            <a class="btn btn-sm btn-outline-dark" href="?<?= e(http_build_query(array_merge($qs, ['export' => 'detail']))) ?>">⬇ Unduh Detail (CSV)</a>
        </div>
    </div>
    <div class="table-wrap">
    <table>
        <thead><tr><th>Wilayah</th><th>Total Tabung</th><th>Transaksi</th><th style="width:35%">Grafik</th></tr></thead>
        <tbody>
        <?php foreach ($rekap as $r): ?>
            <tr>
                <td><?= e($r['nama']) ?></td>
                <td><?= (int)$r['total'] ?></td>
                <td><?= (int)$r['transaksi'] ?></td>
                <td><div class="bar-wrap"><div class="bar" style="width:<?= round($r['total'] / $maxTotal * 100) ?>%"></div></div></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$rekap): ?><tr><td colspan="4" class="muted">Tidak ada data pada periode ini.</td></tr><?php endif; ?>
        </tbody>
    </table>
    </div>
</section>

<section class="card">
    <h2 class="card-title">Detail Penyaluran</h2>
    <div class="table-wrap">
    <table>
        <thead><tr><th>Tanggal</th><th>Waktu</th><th>Lokasi</th><th>Pangkalan</th><th>Penerima</th><th>Jumlah</th></tr></thead>
        <tbody>
        <?php foreach ($detail as $r): ?>
            <tr>
                <td><?= e(date('d/m/Y', strtotime($r['tanggal']))) ?></td>
                <td><?= e(substr($r['waktu'], 0, 5)) ?></td>
                <td><?= e("{$r['desa']}, {$r['kecamatan']}, {$r['kabupaten']}") ?></td>
                <td>Ke-<?= e($r['nomor_pangkalan']) ?></td>
                <td><?= e($r['penerima'] ?? 'Umum') ?></td>
                <td><?= e($r['jumlah']) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$detail): ?><tr><td colspan="6" class="muted">Belum ada data.</td></tr><?php endif; ?>
        </tbody>
    </table>
    </div>
</section>
<?php render_end(); ?>