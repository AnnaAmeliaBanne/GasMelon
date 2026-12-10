<?php
require_once __DIR__ . '/includes/layout.php';
require_role('pangkalan');
$pdo = db();
$pk  = get_pangkalan($_SESSION['user']['id']);

$nik = preg_replace('/\D/', '', $_GET['nik'] ?? $_POST['nik'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    try {
        if (!$pk) throw new RuntimeException('Akun belum terhubung ke data pangkalan.');

        $jumlah = (int)($_POST['jumlah'] ?? 0);
        if ($jumlah < 1) throw new RuntimeException('Jumlah tabung minimal 1.');

        $c = $pdo->prepare("SELECT 1 FROM konsumen_lpj WHERE nik = ?");
        $c->execute([$nik]);
        if (!$c->fetch()) throw new RuntimeException('NIK ini tidak terdaftar sebagai Konsumen LPJ 3Kg.');

        $pdo->beginTransaction();

        // Kurangi stok pangkalan (gagal jika stok tidak cukup)
        $st = $pdo->prepare("UPDATE pangkalan SET stok = stok - ? WHERE id = ? AND stok >= ?");
        $st->execute([$jumlah, $pk['id'], $jumlah]);
        if ($st->rowCount() === 0) throw new RuntimeException('Stok tabung tidak mencukupi.');

        // Catat transaksi penyaluran dengan NIK konsumen
        $pdo->prepare("INSERT INTO penyaluran (pangkalan_id, nik, jumlah, tanggal, waktu, catatan) VALUES (?,?,?,?,?,?)")
            ->execute([$pk['id'], $nik, $jumlah, date('Y-m-d'), date('H:i:s'), 'Pembelian LPJ 3Kg oleh konsumen']);

        // Catat riwayat stok
        $pdo->prepare("INSERT INTO stok_log (pangkalan_id, jumlah, keterangan) VALUES (?,?,?)")
            ->execute([$pk['id'], -$jumlah, 'Penyaluran ke konsumen NIK ' . $nik]);

        $pdo->commit();
        set_flash("Pembelian $jumlah tabung berhasil dicatat.");
    } catch (Exception $ex) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        set_flash($ex->getMessage(), 'danger');
    }
    redirect('/cari.php?nik=' . urlencode($nik));
}

// ---------- PENCARIAN ----------
$hasil = null;

if ($nik !== '') {
    $s = $pdo->prepare("
        SELECT pd.*, (k.nik IS NOT NULL) AS terdaftar
        FROM penduduk pd
        LEFT JOIN konsumen_lpj k ON k.nik = pd.nik
        WHERE pd.nik = ?");
    $s->execute([$nik]);
    $hasil = $s->fetch() ?: false;

    if ($hasil && $hasil['terdaftar']) {
        // Ringkasan pembelian: jumlah kali dan total tabung
        $ringkas = $pdo->prepare("
            SELECT COUNT(*) AS kali, COALESCE(SUM(jumlah),0) AS total
            FROM penyaluran WHERE nik = ?");
        $ringkas->execute([$nik]);
        $hasil['ringkas'] = $ringkas->fetch();

        // Pembelian terakhir
        $t = $pdo->prepare("
            SELECT py.tanggal, py.waktu, py.jumlah, pk.nomor_pangkalan,
                   d.nama AS desa, kc.nama AS kecamatan, kb.nama AS kabupaten, pv.nama AS provinsi
            FROM penyaluran py
            JOIN pangkalan pk ON pk.id = py.pangkalan_id
            JOIN desa d       ON d.id = pk.desa_id
            JOIN kecamatan kc ON kc.id = d.kecamatan_id
            JOIN kabupaten kb ON kb.id = kc.kabupaten_id
            JOIN provinsi pv  ON pv.id = kb.provinsi_id
            WHERE py.nik = ?
            ORDER BY py.tanggal DESC, py.waktu DESC LIMIT 1");
        $t->execute([$nik]);
        $hasil['terakhir'] = $t->fetch() ?: null;
    }
}

render_start('Cari Konsumen');
?>
<section class="card">
    <form method="get" class="search-bar">
        <input name="nik" placeholder="Masukkan NIK (16 digit)" maxlength="16" value="<?= e($nik) ?>" required>
        <button class="btn">Cari</button>
    </form>
</section>

<?php if ($hasil === false): ?>
    <section class="card anim-up">
        <div class="alert alert-danger">NIK <?= e($nik) ?> tidak ditemukan dalam data kependudukan.</div>
    </section>

<?php elseif ($hasil): ?>
    <section class="card result-card anim-up">
        <h2 class="card-title"><?= e($hasil['nama']) ?></h2>

        <?php if ($hasil['terdaftar']): ?>
            <span class="badge badge-ok big">✔ Terdaftar sebagai Konsumen LPJ 3Kg</span>
        <?php else: ?>
            <span class="badge badge-bad big">✖ Tidak terdaftar sebagai Konsumen LPJ 3Kg</span>
        <?php endif; ?>

        <dl class="info">
            <dt>NIK</dt>
            <dd><?= e($hasil['nik']) ?></dd>

            <dt>Tempat, Tanggal Lahir</dt>
            <dd><?= e($hasil['tempat_lahir']) ?>, <?= e(date('d/m/Y', strtotime($hasil['tanggal_lahir']))) ?></dd>

            <?php if ($hasil['terdaftar']): ?>
                <dt>Jenis Kelamin</dt>
                <dd><?= $hasil['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></dd>
            <?php endif; ?>

            <dt>Alamat</dt>
            <dd><?= e($hasil['alamat']) ?></dd>

            <?php if ($hasil['terdaftar']): ?>
                <dt>Frekuensi Pembelian</dt>
                <dd>
                    <strong><?= (int)$hasil['ringkas']['kali'] ?> kali</strong>
                    (total <?= (int)$hasil['ringkas']['total'] ?> tabung)
                </dd>

                <dt>Terakhir Membeli Gas 3 Kg</dt>
                <dd>
                    <?php if (!empty($hasil['terakhir'])):
                        $t = $hasil['terakhir']; ?>
                        <?= e(date('d/m/Y', strtotime($t['tanggal']))) ?> pukul <?= e(substr($t['waktu'], 0, 5)) ?>
                        (<?= (int)$t['jumlah'] ?> tabung)<br>
                        <span class="muted">Di Pangkalan ke-<?= e($t['nomor_pangkalan']) ?>, Desa <?= e($t['desa']) ?>,
                        Kec. <?= e($t['kecamatan']) ?>, <?= e($t['kabupaten']) ?>, <?= e($t['provinsi']) ?></span>
                    <?php else: ?>
                        Belum pernah tercatat membeli
                    <?php endif; ?>
                </dd>
            <?php endif; ?>
        </dl>

        <?php if ($hasil['terdaftar'] && $pk): ?>
            <hr style="border:0;border-top:1px solid #edf1f6;margin:20px 0">
            <form method="post" action="<?= BASE_URL ?>/cari.php">
                <?= csrf_field() ?>
                <input type="hidden" name="nik" value="<?= e($hasil['nik']) ?>">
                <label>Jumlah tabung yang dibeli (sisa stok: <?= (int)$pk['stok'] ?>)</label>
                <div class="search-bar">
                    <input type="number" name="jumlah" min="1" max="<?= (int)$pk['stok'] ?>" value="1" required>
                    <button class="btn">Catat Pembelian</button>
                </div>
            </form>
        <?php endif; ?>
    </section>
<?php endif; ?>
<?php render_end(); ?>