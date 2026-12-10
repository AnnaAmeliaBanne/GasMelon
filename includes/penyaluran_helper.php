<?php
// Aturan pembelian wajar dan pencatatan penyaluran.
// Dipakai bersama oleh penyaluran.php dan cari.php.
// Angka batas di bawah adalah contoh, sesuaikan dengan kebijakan program.

const MAKS_PER_TRX = 3;   // tabung per transaksi
const JEDA_HARI    = 7;   // jeda minimal antar pembelian per NIK

/**
 * Mengembalikan pesan alasan jika penyaluran ditolak, atau null jika lolos.
 */
function validasi_penyaluran(PDO $pdo, ?string $nik, int $jumlah): ?string
{
    if ($nik === null || strlen($nik) !== 16) {
        return 'NIK penerima wajib diisi 16 digit.';
    }

    $c = $pdo->prepare("SELECT 1 FROM konsumen_lpj WHERE nik = ?");
    $c->execute([$nik]);
    if (!$c->fetch()) {
        return 'NIK ini tidak terdaftar sebagai Konsumen LPJ 3Kg.';
    }

    if ($jumlah > MAKS_PER_TRX) {
        return 'Maksimal ' . MAKS_PER_TRX . ' tabung per transaksi.';
    }

    $s = $pdo->prepare("SELECT MAX(tanggal) FROM penyaluran WHERE nik = ?");
    $s->execute([$nik]);
    $terakhir = $s->fetchColumn();

    if ($terakhir) {
        $selisih = (strtotime(date('Y-m-d')) - strtotime($terakhir)) / 86400;
        if ($selisih < JEDA_HARI) {
            return 'NIK ini terakhir membeli pada ' . date('d/m/Y', strtotime($terakhir))
                 . '. Jeda minimal ' . JEDA_HARI . ' hari.';
        }
    }

    return null;
}

function catat_pelanggaran(PDO $pdo, int $pangkalanId, ?string $nik, int $jumlah, string $alasan): void
{
    $pdo->prepare("INSERT INTO log_pelanggaran (pangkalan_id, nik, jumlah, alasan) VALUES (?,?,?,?)")
        ->execute([$pangkalanId, $nik, $jumlah, $alasan]);
}

/**
 * Mencatat penyaluran setelah lolos validasi.
 * $p berisi: nik, jumlah, catatan (opsional).
 * Tanggal dan waktu selalu diambil dari server, tidak dari input.
 */
function simpan_penyaluran(PDO $pdo, array $pk, array $p): void
{
    $jumlah  = max(1, (int)($p['jumlah'] ?? 0));
    $nik     = preg_replace('/\D/', '', $p['nik'] ?? '') ?: null;
    $tgl     = date('Y-m-d');
    $waktu   = date('H:i:s');
    $catatan = trim($p['catatan'] ?? '');

    if ($alasan = validasi_penyaluran($pdo, $nik, $jumlah)) {
        catat_pelanggaran($pdo, (int)$pk['id'], $nik, $jumlah, $alasan);
        throw new RuntimeException($alasan);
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
        ->execute([$pk['id'], -$jumlah, 'Penyaluran ke konsumen NIK ' . $nik]);
    $pdo->commit();
}