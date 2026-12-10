<?php
require_once __DIR__ . '/includes/layout.php';
require_role('instansi');
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $nik = preg_replace('/\D/', '', $_POST['nik'] ?? '');
    try {
        if (strlen($nik) !== 16) throw new RuntimeException('NIK harus 16 digit.');
        $pdo->beginTransaction();
        $pdo->prepare("
            INSERT INTO penduduk (nik, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat)
            VALUES (?,?,?,?,?,?)
            ON DUPLICATE KEY UPDATE nama = VALUES(nama), tempat_lahir = VALUES(tempat_lahir),
                tanggal_lahir = VALUES(tanggal_lahir), jenis_kelamin = VALUES(jenis_kelamin), alamat = VALUES(alamat)")
            ->execute([
                $nik,
                trim($_POST['nama']),
                trim($_POST['tempat_lahir']),
                $_POST['tanggal_lahir'],
                $_POST['jenis_kelamin'],
                trim($_POST['alamat']),
            ]);
        $ins = $pdo->prepare("INSERT IGNORE INTO konsumen_lpj (nik, didaftarkan_oleh) VALUES (?,?)");
        $ins->execute([$nik, $_SESSION['user']['id']]);
        $pdo->commit();

        if ($ins->rowCount()) {
            set_flash('Penerima LPJ 3Kg berhasil didaftarkan.');
        } else {
            set_flash('NIK ini sudah terdaftar sebagai penerima. Data kependudukan diperbarui.', 'warn');
        }
    } catch (Exception $ex) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        set_flash($ex->getMessage(), 'danger');
    }
    redirect('/konsumen.php');
}

render_start('Tambah Penerima LPJ 3Kg');
?>
<section class="card">
    <div class="card-head">
        <h2 class="card-title">Form Penerima Baru</h2>
        <a class="btn btn-sm btn-outline-dark" href="<?= BASE_URL ?>/data_penerima.php">Lihat Data Penerima</a>
    </div>
    <form method="post" class="form-grid">
        <?= csrf_field() ?>
        <div><label>NIK</label><input name="nik" maxlength="16" pattern="[0-9]{16}" required></div>
        <div><label>Nama Lengkap</label><input name="nama" required></div>
        <div><label>Tempat Lahir</label><input name="tempat_lahir" required></div>
        <div><label>Tanggal Lahir</label><input type="date" name="tanggal_lahir" required></div>
        <div>
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" required>
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
            </select>
        </div>
        <div style="grid-column:1/-1"><label>Alamat</label><textarea name="alamat" rows="2" required></textarea></div>
        <div class="form-actions"><button class="btn">Daftarkan</button></div>
    </form>
</section>
<?php render_end(); ?>