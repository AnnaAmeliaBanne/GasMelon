<?php
require_once __DIR__ . '/includes/layout.php';
require_role('admin');
$pdo = db();

const PERAN_VALID = ['admin', 'admin2', 'pangkalan', 'instansi'];

function label_peran(string $r): string
{
    return ['admin' => 'Admin Pengguna', 'admin2' => 'Admin Stok & Rekap',
            'pangkalan' => 'Pangkalan', 'instansi' => 'Instansi'][$r] ?? $r;
}

// ---------- PROSES POST ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    try {
        if (($_POST['aksi'] ?? '') === 'hapus') {
            $pdo->prepare("DELETE FROM users WHERE id = ? AND role <> 'admin'")->execute([(int)$_POST['id']]);
            set_flash('Pengguna berhasil dihapus.');
        } else {
            $id       = (int)($_POST['id'] ?? 0);
            $username = trim($_POST['username']);
            $nama     = trim($_POST['nama']);
            $pass     = $_POST['password'] ?? '';

            $pdo->beginTransaction();
            if ($id) {
                $sql = "UPDATE users SET username = ?, nama = ?" . ($pass !== '' ? ", password = ?" : "") . " WHERE id = ?";
                $params = [$username, $nama];
                if ($pass !== '') $params[] = password_hash($pass, PASSWORD_DEFAULT);
                $params[] = $id;
                $pdo->prepare($sql)->execute($params);
                $roleNow = $pdo->query("SELECT role FROM users WHERE id = $id")->fetchColumn();
            } else {
                $roleNow = $_POST['role'] ?? '';
                if (!in_array($roleNow, PERAN_VALID, true)) throw new RuntimeException('Peran tidak valid.');
                $pdo->prepare("INSERT INTO users (username, password, nama, role) VALUES (?, ?, ?, ?)")
                    ->execute([$username, password_hash($pass ?: '123456', PASSWORD_DEFAULT), $nama, $roleNow]);
                $id = (int)$pdo->lastInsertId();
            }

            if ($roleNow === 'pangkalan') {
                $desaId = get_or_create_desa($_POST['provinsi'], $_POST['kabupaten'], $_POST['kecamatan'], $_POST['desa']);
                $nomor  = (int)$_POST['nomor_pangkalan'];
                $jatah  = (int)$_POST['jatah_tabung'];
                $jadwal = $_POST['jadwal_antar'] ?: null;

                $ex = $pdo->prepare("SELECT id FROM pangkalan WHERE user_id = ?");
                $ex->execute([$id]);
                if ($ex->fetch()) {
                    $pdo->prepare("UPDATE pangkalan SET desa_id=?, nomor_pangkalan=?, jatah_tabung=?, jadwal_antar=? WHERE user_id=?")
                        ->execute([$desaId, $nomor, $jatah, $jadwal, $id]);
                } else {
                    $pdo->prepare("INSERT INTO pangkalan (user_id, desa_id, nomor_pangkalan, jatah_tabung, jadwal_antar) VALUES (?,?,?,?,?)")
                        ->execute([$id, $desaId, $nomor, $jatah, $jadwal]);
                }
            }
            $pdo->commit();
            set_flash('Data pengguna berhasil disimpan.');
        }
    } catch (PDOException $ex) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $msg = $ex->getCode() === '23000'
            ? 'Username sudah dipakai, atau nomor pangkalan sudah ada di desa tersebut.'
            : $ex->getMessage();
        set_flash('Gagal menyimpan: ' . $msg, 'danger');
    } catch (RuntimeException $ex) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        set_flash($ex->getMessage(), 'danger');
    }
    redirect('/pengguna.php');
}

// ---------- DATA ----------
$edit = null;
if (isset($_GET['edit'])) {
    $s = $pdo->prepare("
        SELECT u.*, pk.nomor_pangkalan, pk.jatah_tabung, pk.jadwal_antar,
               d.nama AS desa, kc.nama AS kecamatan, kb.nama AS kabupaten, pv.nama AS provinsi
        FROM users u
        LEFT JOIN pangkalan pk ON pk.user_id = u.id
        LEFT JOIN desa d       ON d.id = pk.desa_id
        LEFT JOIN kecamatan kc ON kc.id = d.kecamatan_id
        LEFT JOIN kabupaten kb ON kb.id = kc.kabupaten_id
        LEFT JOIN provinsi pv  ON pv.id = kb.provinsi_id
        WHERE u.id = ?");
    $s->execute([(int)$_GET['edit']]);
    $edit = $s->fetch() ?: null;
}
$v = $edit ?? [];
$curRole = $edit['role'] ?? 'pangkalan';

$list = $pdo->query("
    SELECT u.id, u.username, u.nama, u.role, pk.nomor_pangkalan, pk.stok, d.nama AS desa
    FROM users u
    LEFT JOIN pangkalan pk ON pk.user_id = u.id
    LEFT JOIN desa d ON d.id = pk.desa_id
    ORDER BY FIELD(u.role,'admin','admin2','pangkalan','instansi'), u.nama")->fetchAll();

$dlProv = $pdo->query("SELECT nama FROM provinsi ORDER BY nama")->fetchAll(PDO::FETCH_COLUMN);
$dlKab  = $pdo->query("SELECT DISTINCT nama FROM kabupaten ORDER BY nama")->fetchAll(PDO::FETCH_COLUMN);
$dlKec  = $pdo->query("SELECT DISTINCT nama FROM kecamatan ORDER BY nama")->fetchAll(PDO::FETCH_COLUMN);
$dlDesa = $pdo->query("SELECT DISTINCT nama FROM desa ORDER BY nama")->fetchAll(PDO::FETCH_COLUMN);

render_start('Kelola Pengguna');
?>
<section class="card">
    <h2 class="card-title"><?= $edit ? 'Edit Pengguna' : 'Tambah Pengguna' ?></h2>
    <form method="post" class="form-grid" autocomplete="off">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= e($v['id'] ?? '') ?>">

        <div>
            <label>Peran</label>
            <?php if ($edit): ?>
                <input value="<?= e(label_peran($edit['role'])) ?>" disabled>
            <?php else: ?>
                <select name="role" id="roleSel">
                    <option value="pangkalan">Pangkalan</option>
                    <option value="instansi">Instansi</option>
                    <option value="admin2">Admin Stok & Rekap</option>
                    <option value="admin">Admin Pengguna</option>
                </select>
            <?php endif; ?>
        </div>
        <div>
            <label>Username</label>
            <input name="username" required value="<?= e($v['username'] ?? '') ?>">
        </div>
        <div>
            <label>Nama <?= $curRole === 'instansi' ? 'Instansi' : '' ?></label>
            <input name="nama" required value="<?= e($v['nama'] ?? '') ?>">
        </div>
        <div>
            <label>Password <?= $edit ? '(kosongkan jika tidak diubah)' : '(kosong = 123456)' ?></label>
            <input name="password" type="password">
        </div>

        <div class="pangkalan-only <?= $curRole === 'pangkalan' ? '' : 'hidden' ?>">
            <label>Provinsi</label>
            <input name="provinsi" list="dl-prov" value="<?= e($v['provinsi'] ?? '') ?>">
        </div>
        <div class="pangkalan-only <?= $curRole === 'pangkalan' ? '' : 'hidden' ?>">
            <label>Kabupaten/Kota</label>
            <input name="kabupaten" list="dl-kab" value="<?= e($v['kabupaten'] ?? '') ?>">
        </div>
        <div class="pangkalan-only <?= $curRole === 'pangkalan' ? '' : 'hidden' ?>">
            <label>Kecamatan</label>
            <input name="kecamatan" list="dl-kec" value="<?= e($v['kecamatan'] ?? '') ?>">
        </div>
        <div class="pangkalan-only <?= $curRole === 'pangkalan' ? '' : 'hidden' ?>">
            <label>Desa/Kelurahan</label>
            <input name="desa" list="dl-desa" value="<?= e($v['desa'] ?? '') ?>">
        </div>
        <div class="pangkalan-only <?= $curRole === 'pangkalan' ? '' : 'hidden' ?>">
            <label>Pangkalan ke-</label>
            <input name="nomor_pangkalan" type="number" min="1" value="<?= e($v['nomor_pangkalan'] ?? '') ?>">
        </div>
        <div class="pangkalan-only <?= $curRole === 'pangkalan' ? '' : 'hidden' ?>">
            <label>Jatah Tabung per Pengiriman</label>
            <input name="jatah_tabung" type="number" min="0" value="<?= e($v['jatah_tabung'] ?? 0) ?>">
        </div>
        <div class="pangkalan-only <?= $curRole === 'pangkalan' ? '' : 'hidden' ?>">
            <label>Tanggal Gas Diantar</label>
            <input name="jadwal_antar" type="date" value="<?= e($v['jadwal_antar'] ?? '') ?>">
        </div>

        <div class="form-actions">
            <button class="btn">Simpan</button>
            <?php if ($edit): ?><a class="btn btn-outline-dark" href="pengguna.php">Batal</a><?php endif; ?>
        </div>
    </form>

    <datalist id="dl-prov"><?php foreach ($dlProv as $n) echo '<option value="' . e($n) . '">'; ?></datalist>
    <datalist id="dl-kab"><?php foreach ($dlKab as $n) echo '<option value="' . e($n) . '">'; ?></datalist>
    <datalist id="dl-kec"><?php foreach ($dlKec as $n) echo '<option value="' . e($n) . '">'; ?></datalist>
    <datalist id="dl-desa"><?php foreach ($dlDesa as $n) echo '<option value="' . e($n) . '">'; ?></datalist>
</section>

<section class="card">
    <h2 class="card-title">Daftar Pengguna</h2>
    <div class="table-wrap">
    <table>
        <thead>
            <tr><th>Nama</th><th>Username</th><th>Peran</th><th>Pangkalan / Desa</th><th>Stok</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        <?php foreach ($list as $r): ?>
            <tr>
                <td><?= e($r['nama']) ?></td>
                <td><?= e($r['username']) ?></td>
                <td><span class="badge badge-<?= e($r['role']) ?>"><?= e(label_peran($r['role'])) ?></span></td>
                <td><?= $r['role'] === 'pangkalan' ? 'Ke-' . e($r['nomor_pangkalan']) . ' · ' . e($r['desa']) : '-' ?></td>
                <td><?= $r['role'] === 'pangkalan' ? e($r['stok']) : '-' ?></td>
                <td class="row-actions">
                    <a class="btn btn-sm" href="?edit=<?= (int)$r['id'] ?>">Edit</a>
                    <?php if ($r['role'] !== 'admin'): ?>
                    <form method="post" data-confirm="Hapus pengguna ini beserta datanya?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="aksi" value="hapus">
                        <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</section>
<?php render_end(); ?>