<?php
require_once __DIR__ . '/includes/layout.php';
require_role('pangkalan');
$pdo = db();
$pk  = get_pangkalan($_SESSION['user']['id']);

function simpan_penyaluran(PDO $pdo, array $pk, array $p): void
{
    $jumlah = max(1, (int)$p['jumlah']);
    $nik    = trim($p['nik'] ?? '') ?: null;
    $tgl    = $p['tanggal'] ?: date('Y-m-d');
    $waktu  = $p['waktu'] ?: date('H:i:s');
    $catatan = trim($p['catatan'] ?? '');

    if ($nik) {
        $c = $pdo->prepare("SELECT 1 FROM penduduk WHERE nik = ?");
        $c->execute([$nik]);
        if (!$c->fetch()) throw new RuntimeException('NIK tidak ditemukan di data kependudukan.');
    }

    $pdo->beginTransaction();
    $st = $pdo->prepare("UPDATE pangkalan SET stok = stok - ? WHERE id = ? AND stok >= ?");
    $st->execute([$jumlah, $pk['id'], $jumlah]);
    if ($st->rowCount() === 0) {
        $pdo->rollBack();
        throw new RuntimeException('Stok tabung tidak mencukupi.');
    }
    $pdo->prepare("INSERT INTO penyaluran (pangkalan_id, nik, jumlah, tanggal, waktu, catatan) VALUES (?,?,?,?,?,?)")
        ->execute([$pk['id'], $nik, $jumlah, $tgl, $waktu, $catatan]);
    $pdo->prepare("INSERT INTO stok_log (pangkalan_id, jumlah, keterangan) VALUES (?,?,?)")
        ->execute([$pk['id'], -$jumlah, 'Penyaluran ke konsumen']);
    $pdo->commit();
}

// ---------- POST (biasa atau sinkronisasi offline) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pk) {
    check_csrf();
    $ajax = !empty($_POST['ajax']);
    try {
        simpan_penyaluran($pdo, $pk, $_POST);
        $ok  = true;
        $msg = 'Penyaluran tercatat dan stok diperbarui.';
    } catch (Exception $ex) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $ok  = false;
        $msg = $ex->getMessage();
    }
    if ($ajax) {
        header('Content-Type: application/json');
        echo json_encode(['ok' => $ok, 'msg' => $msg]);
        exit;
    }
    set_flash($msg, $ok ? 'success' : 'danger');
    redirect('/penyaluran.php');
}

$riwayat = [];
if ($pk) {
    $s = $pdo->prepare("
        SELECT py.tanggal, py.waktu, py.jumlah, py.nik, py.catatan, pd.nama AS penerima
        FROM penyaluran py LEFT JOIN penduduk pd ON pd.nik = py.nik
        WHERE py.pangkalan_id = ? ORDER BY py.tanggal DESC, py.waktu DESC LIMIT 20");
    $s->execute([$pk['id']]);
    $riwayat = $s->fetchAll();
}

render_start('Catat Penyaluran');
?>
<?php if (!$pk): ?>
    <div class="alert alert-danger">Akun belum terhubung ke data pangkalan.</div>
<?php else: ?>
<section class="card">
    <div class="net-hint" id="offlineHint">Anda sedang offline? Data tetap bisa disimpan dan akan dikirim otomatis saat online.</div>
    <form method="post" id="formPenyaluran" class="form-grid">
        <?= csrf_field() ?>
        <div>
            <label>Tanggal</label>
            <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" required>
        </div>
        <div>
            <label>Waktu</label>
            <input type="time" name="waktu" value="<?= date('H:i') ?>" required>
        </div>
        <div>
            <label>Jumlah Tabung (sisa stok: <?= (int)$pk['stok'] ?>)</label>
            <input type="number" name="jumlah" min="1" max="<?= (int)$pk['stok'] ?>" value="1" required>
        </div>
        <div>
            <label>NIK Penerima</label>
            <input name="nik" maxlength="16" pattern="[0-9]{16}" title="16 digit NIK">
        </div>
        <div style="grid-column:1/-1">
            <label>Catatan</label>
            <input name="catatan" maxlength="255">
        </div>
        <div class="form-actions">
            <button class="btn">Simpan</button>
        </div>
    </form>
</section>

<section class="card">
    <h2 class="card-title">Riwayat Penyaluran Terakhir</h2>
    <div class="table-wrap">
    <table>
        <thead><tr><th>Tanggal</th><th>Waktu</th><th>Jumlah</th><th>NIK</th><th>Penerima</th><th>Catatan</th></tr></thead>
        <tbody>
        <?php foreach ($riwayat as $r): ?>
            <tr>
                <td><?= e(date('d/m/Y', strtotime($r['tanggal']))) ?></td>
                <td><?= e(substr($r['waktu'], 0, 5)) ?></td>
                <td><?= e($r['jumlah']) ?></td>
                <td><?= e($r['nik'] ?? '-') ?></td>
                <td><?= e($r['penerima'] ?? 'Umum') ?></td>
                <td><?= e($r['catatan']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</section>
<?php endif; ?>
<?php render_end(); ?>