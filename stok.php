<?php
require_once __DIR__ . '/includes/layout.php';
require_role('admin2');
$pdo = db();

// ---------- PROSES POST ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $pid    = (int)$_POST['pangkalan_id'];
    $jumlah = max(1, (int)$_POST['jumlah']);
    $jenis  = $_POST['jenis'] ?? 'kirim';
    $ket    = trim($_POST['keterangan'] ?? '');
    $q      = trim($_POST['q'] ?? '');
    try {
        if ($jenis === 'kirim') {
            $pdo->prepare("INSERT INTO pasokan (pangkalan_id, jumlah, tanggal_kirim, catatan, dibuat_oleh) VALUES (?,?,?,?,?)")
                ->execute([$pid, $jumlah, date('Y-m-d'), $ket ?: null, $_SESSION['user']['id']]);
            set_flash('Pengiriman dicatat. Stok akan bertambah setelah pangkalan mengonfirmasi.');

        } elseif ($jenis === 'tambah') {
            $pdo->beginTransaction();
            $pdo->prepare("UPDATE pangkalan SET stok = stok + ? WHERE id = ?")
                ->execute([$jumlah, $pid]);
            $pdo->prepare("INSERT INTO stok_log (pangkalan_id, jumlah, keterangan) VALUES (?,?,?)")
                ->execute([$pid, $jumlah, $ket ?: 'Penambahan stok oleh admin']);
            $pdo->commit();
            set_flash('Stok berhasil ditambahkan.');

        } else {
            $pdo->beginTransaction();
            $st = $pdo->prepare("UPDATE pangkalan SET stok = stok - ? WHERE id = ? AND stok >= ?");
            $st->execute([$jumlah, $pid, $jumlah]);
            if ($st->rowCount() === 0) throw new RuntimeException('Stok tidak mencukupi untuk dikurangi.');
            $pdo->prepare("INSERT INTO stok_log (pangkalan_id, jumlah, keterangan) VALUES (?,?,?)")
                ->execute([$pid, -$jumlah, $ket ?: 'Pengurangan stok oleh admin']);
            $pdo->commit();
            set_flash('Stok berhasil dikurangi.');
        }
    } catch (Exception $ex) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        set_flash($ex->getMessage(), 'danger');
    }
    redirect('/stok.php' . ($q !== '' ? '?q=' . urlencode($q) : ''));
}

// ---------- PENCARIAN ----------
$q = trim($_GET['q'] ?? '');

$sqlRows = "
    SELECT pk.id, pk.nomor_pangkalan, pk.stok, pk.jadwal_antar,
           u.nama, d.nama AS desa, kc.nama AS kecamatan, kb.nama AS kabupaten
    FROM pangkalan pk
    JOIN users u      ON u.id = pk.user_id
    JOIN desa d       ON d.id = pk.desa_id
    JOIN kecamatan kc ON kc.id = d.kecamatan_id
    JOIN kabupaten kb ON kb.id = kc.kabupaten_id
    JOIN provinsi pv  ON pv.id = kb.provinsi_id
    WHERE (:q1 = ''
           OR CAST(pk.nomor_pangkalan AS CHAR) LIKE :q2
           OR u.nama LIKE :q3
           OR d.nama LIKE :q4
           OR kc.nama LIKE :q5
           OR kb.nama LIKE :q6)
    ORDER BY pv.nama, kb.nama, kc.nama, d.nama, pk.nomor_pangkalan
    LIMIT 300";

$like = '%' . $q . '%';
$st = $pdo->prepare($sqlRows);
$st->execute([':q1' => $q, ':q2' => $like, ':q3' => $like, ':q4' => $like, ':q5' => $like, ':q6' => $like]);
$rows = $st->fetchAll();

$totalPangkalan = (int)$pdo->query("SELECT COUNT(*) FROM pangkalan")->fetchColumn();

$menunggu = $pdo->query("
    SELECT ps.jumlah, ps.tanggal_kirim, pk.nomor_pangkalan, u.nama, d.nama AS desa
    FROM pasokan ps
    JOIN pangkalan pk ON pk.id = ps.pangkalan_id
    JOIN users u      ON u.id = pk.user_id
    JOIN desa d       ON d.id = pk.desa_id
    WHERE ps.status = 'menunggu'
    ORDER BY ps.tanggal_kirim, ps.id")->fetchAll();

render_start('Stok Gas Melon');
?>
<section class="card">
    <div class="card-head">
        <h2 class="card-title">Cari Pangkalan</h2>
        <span class="muted"><?= count($rows) ?> dari <?= $totalPangkalan ?> pangkalan<?= $q !== '' ? ' untuk "' . e($q) . '"' : '' ?></span>
    </div>
    <form method="get" class="search-bar">
        <input name="q" placeholder="Cari nomor, nama pemilik, desa, kecamatan, atau kabupaten"
               value="<?= e($q) ?>" autofocus>
        <button class="btn">Cari</button>
        <?php if ($q !== ''): ?>
            <a class="btn btn-outline-dark" href="<?= BASE_URL ?>/stok.php">Reset</a>
        <?php endif; ?>
    </form>
</section>

<section class="card">
    <h2 class="card-title">Stok Pangkalan</h2>
    <div class="table-wrap">
    <table>
        <thead>
            <tr><th>Pangkalan</th><th>Wilayah</th><th>Stok Sekarang</th><th>Jadwal Antar</th><th>Kirim / Tambah / Kurangi</th></tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><strong>Ke-<?= e($r['nomor_pangkalan']) ?></strong><br><span class="muted"><?= e($r['nama']) ?></span></td>
                <td><?= e("{$r['desa']}, {$r['kecamatan']}, {$r['kabupaten']}") ?></td>
                <td><span class="stok-badge" data-count="<?= (int)$r['stok'] ?>"><?= (int)$r['stok'] ?></span> tabung</td>
                <td><?= $r['jadwal_antar'] ? e(date('d/m/Y', strtotime($r['jadwal_antar']))) : '-' ?></td>
                <td>
                    <form method="post" class="inline-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="q" value="<?= e($q) ?>">
                        <input type="hidden" name="pangkalan_id" value="<?= (int)$r['id'] ?>">
                        <input type="number" name="jumlah" min="1" value="1" required style="width:90px">
                        <select name="jenis" style="width:200px">
                            <option value="kirim">Kirim (perlu konfirmasi)</option>
                            <option value="tambah">Tambah langsung</option>
                            <option value="kurang">Kurangi</option>
                        </select>
                        <input name="keterangan" placeholder="Keterangan (opsional)" style="width:200px">
                        <button class="btn btn-sm">Simpan</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$rows): ?>
            <tr><td colspan="5" class="muted">Tidak ada pangkalan yang cocok dengan pencarian.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</section>

<section class="card">
    <h2 class="card-title">Menunggu Konfirmasi Pangkalan</h2>
    <div class="table-wrap">
    <table>
        <thead><tr><th>Tgl Kirim</th><th>Pangkalan</th><th>Wilayah</th><th>Jumlah</th></tr></thead>
        <tbody>
        <?php foreach ($menunggu as $p): ?>
            <tr>
                <td><?= e(date('d/m/Y', strtotime($p['tanggal_kirim']))) ?></td>
                <td>Ke-<?= e($p['nomor_pangkalan']) ?> · <?= e($p['nama']) ?></td>
                <td><?= e($p['desa']) ?></td>
                <td><?= (int)$p['jumlah'] ?> tabung</td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$menunggu): ?><tr><td colspan="4" class="muted">Tidak ada pengiriman yang menunggu.</td></tr><?php endif; ?>
        </tbody>
    </table>
    </div>
</section>
<?php render_end(); ?>