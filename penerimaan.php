<?php
require_once __DIR__ . '/includes/layout.php';
require_role('pangkalan');
$pdo = db();
$pk  = get_pangkalan($_SESSION['user']['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    try {
        if (!$pk) throw new RuntimeException('Akun belum terhubung ke data pangkalan.');

        $id       = (int)($_POST['id'] ?? 0);
        $diterima = max(0, (int)($_POST['jumlah_diterima'] ?? 0));
        $catatan  = trim($_POST['catatan'] ?? '') ?: null;

        $pdo->beginTransaction();
        $s = $pdo->prepare("SELECT * FROM pasokan WHERE id = ? AND pangkalan_id = ? AND status = 'menunggu' FOR UPDATE");
        $s->execute([$id, $pk['id']]);
        $p = $s->fetch();
        if (!$p) throw new RuntimeException('Pengiriman tidak ditemukan atau sudah dikonfirmasi.');
        if ($diterima > (int)$p['jumlah']) throw new RuntimeException('Jumlah diterima melebihi jumlah yang dikirim.');

        $status = $diterima === (int)$p['jumlah'] ? 'diterima' : 'selisih';
        $pdo->prepare("UPDATE pasokan SET status = ?, jumlah_diterima = ?, tanggal_terima = NOW(), catatan = COALESCE(?, catatan) WHERE id = ?")
            ->execute([$status, $diterima, $catatan, $id]);

        if ($diterima > 0) {
            $pdo->prepare("UPDATE pangkalan SET stok = stok + ? WHERE id = ?")->execute([$diterima, $pk['id']]);
            $pdo->prepare("INSERT INTO stok_log (pangkalan_id, jumlah, keterangan) VALUES (?,?,?)")
                ->execute([$pk['id'], $diterima, 'Penerimaan pasokan #' . $id]);
        }
        $pdo->commit();

        if ($status === 'diterima') {
            set_flash("Penerimaan $diterima tabung berhasil dikonfirmasi.");
        } else {
            set_flash("Dikonfirmasi dengan selisih: diterima $diterima dari {$p['jumlah']} tabung.", 'warn');
        }
    } catch (Exception $ex) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        set_flash($ex->getMessage(), 'danger');
    }
    redirect('/penerimaan.php');
}

$menunggu = $riwayat = [];
if ($pk) {
    $s = $pdo->prepare("SELECT id, jumlah, tanggal_kirim, catatan FROM pasokan
                        WHERE pangkalan_id = ? AND status = 'menunggu' ORDER BY tanggal_kirim, id");
    $s->execute([$pk['id']]);
    $menunggu = $s->fetchAll();

    $s = $pdo->prepare("SELECT tanggal_kirim, jumlah, jumlah_diterima, status, tanggal_terima, catatan FROM pasokan
                        WHERE pangkalan_id = ? AND status <> 'menunggu' ORDER BY tanggal_terima DESC LIMIT 20");
    $s->execute([$pk['id']]);
    $riwayat = $s->fetchAll();
}

render_start('Konfirmasi Penerimaan');
?>
<?php if (!$pk): ?>
    <div class="alert alert-danger">Akun belum terhubung ke data pangkalan.</div>
<?php else: ?>

<section class="card">
    <h2 class="card-title">Pengiriman Menunggu Konfirmasi</h2>
    <?php if (!$menunggu): ?>
        <p class="muted">Tidak ada tabung yang menunggu konfirmasi.</p>
    <?php endif; ?>

    <?php foreach ($menunggu as $p): ?>
        <form method="post" class="form-grid konfirmasi-item" data-confirm="Konfirmasi penerimaan tabung ini? Stok akan bertambah sesuai jumlah yang diterima.">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
            <div>
                <label>Tanggal Kirim</label>
                <input value="<?= e(date('d/m/Y', strtotime($p['tanggal_kirim']))) ?>" disabled>
            </div>
            <div>
                <label>Jumlah Dikirim</label>
                <input value="<?= (int)$p['jumlah'] ?> tabung" disabled>
            </div>
            <div>
                <label>Jumlah Diterima</label>
                <input type="number" name="jumlah_diterima" min="0" max="<?= (int)$p['jumlah'] ?>" value="<?= (int)$p['jumlah'] ?>" required>
            </div>
            <div>
                <label>Catatan</label>
                <input name="catatan" maxlength="255" placeholder="Opsional, mis. 1 tabung bocor">
            </div>
            <div class="form-actions">
                <button class="btn">Konfirmasi Penerimaan</button>
            </div>
        </form>
    <?php endforeach; ?>
</section>

<section class="card">
    <h2 class="card-title">Riwayat Penerimaan</h2>
    <div class="table-wrap">
    <table>
        <thead><tr><th>Tgl Kirim</th><th>Dikirim</th><th>Diterima</th><th>Status</th><th>Dikonfirmasi</th><th>Catatan</th></tr></thead>
        <tbody>
        <?php foreach ($riwayat as $r): ?>
            <tr>
                <td><?= e(date('d/m/Y', strtotime($r['tanggal_kirim']))) ?></td>
                <td><?= (int)$r['jumlah'] ?></td>
                <td><?= (int)$r['jumlah_diterima'] ?></td>
                <td>
                    <?php if ($r['status'] === 'diterima'): ?>
                        <span class="badge badge-ok">Diterima</span>
                    <?php else: ?>
                        <span class="badge badge-warn">Selisih</span>
                    <?php endif; ?>
                </td>
                <td><?= e(date('d/m/Y H:i', strtotime($r['tanggal_terima']))) ?></td>
                <td><?= e($r['catatan'] ?? '-') ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$riwayat): ?><tr><td colspan="6" class="muted">Belum ada riwayat.</td></tr><?php endif; ?>
        </tbody>
    </table>
    </div>
</section>
<?php endif; ?>
<?php render_end(); ?>