<?php
session_start();
date_default_timezone_set('Asia/Jakarta');
require_once __DIR__ . '/../config/db.php';

function e($v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . BASE_URL . $path);
    exit;
}

function require_role(string ...$roles): void
{
    if (empty($_SESSION['user'])) redirect('/index.php');
    if (!in_array($_SESSION['user']['role'], $roles, true)) {
        http_response_code(403);
        exit('Akses ditolak.');
    }
}

function set_flash(string $msg, string $type = 'success'): void
{
    $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
}

function get_flash(): ?array
{
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function check_csrf(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        exit('Token keamanan tidak valid. Muat ulang halaman.');
    }
}

/** Mencari atau membuat wilayah berdasarkan nama (berjenjang). */
function upsert_wilayah(string $table, ?string $parentCol, $parentId, string $nama)
{
    $pdo = db();
    if ($parentCol) {
        $s = $pdo->prepare("SELECT id FROM $table WHERE $parentCol = ? AND nama = ?");
        $s->execute([$parentId, $nama]);
    } else {
        $s = $pdo->prepare("SELECT id FROM $table WHERE nama = ?");
        $s->execute([$nama]);
    }
    if ($row = $s->fetch()) return $row['id'];

    if ($parentCol) {
        $pdo->prepare("INSERT INTO $table ($parentCol, nama) VALUES (?, ?)")->execute([$parentId, $nama]);
    } else {
        $pdo->prepare("INSERT INTO $table (nama) VALUES (?)")->execute([$nama]);
    }
    return $pdo->lastInsertId();
}

function get_or_create_desa(string $prov, string $kab, string $kec, string $desa): int
{
    $p = upsert_wilayah('provinsi', null, null, trim($prov));
    $k = upsert_wilayah('kabupaten', 'provinsi_id', $p, trim($kab));
    $c = upsert_wilayah('kecamatan', 'kabupaten_id', $k, trim($kec));
    return (int)upsert_wilayah('desa', 'kecamatan_id', $c, trim($desa));
}

/** Data lengkap pangkalan berdasarkan user_id, atau null jika belum terhubung. */
function get_pangkalan(int $userId): ?array
{
    $s = db()->prepare("
        SELECT pk.*, d.nama AS desa, kc.nama AS kecamatan, kb.nama AS kabupaten, pv.nama AS provinsi
        FROM pangkalan pk
        JOIN desa d       ON d.id = pk.desa_id
        JOIN kecamatan kc ON kc.id = d.kecamatan_id
        JOIN kabupaten kb ON kb.id = kc.kabupaten_id
        JOIN provinsi pv  ON pv.id = kb.provinsi_id
        WHERE pk.user_id = ?");
    $s->execute([$userId]);
    return $s->fetch() ?: null;
}

/** Rentang tanggal untuk periode harian, mingguan, bulanan, tahunan. */
function periode_range(string $periode, string $tgl): array
{
    $bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $d = new DateTime($tgl);
    switch ($periode) {
        case 'mingguan':
            $s = (clone $d)->modify('monday this week');
            $e = (clone $s)->modify('+6 days');
            $label = 'Minggu ' . $s->format('d/m/Y') . ' s/d ' . $e->format('d/m/Y');
            break;
        case 'bulanan':
            $s = new DateTime($d->format('Y-m-01'));
            $e = (clone $s)->modify('last day of this month');
            $label = $bulan[(int)$s->format('n') - 1] . ' ' . $s->format('Y');
            break;
        case 'tahunan':
            $s = new DateTime($d->format('Y-01-01'));
            $e = new DateTime($d->format('Y-12-31'));
            $label = 'Tahun ' . $d->format('Y');
            break;
        default:
            $s = clone $d;
            $e = clone $d;
            $label = $d->format('d/m/Y');
    }
    return [$s->format('Y-m-d'), $e->format('Y-m-d'), $label];
}

/** Mengirim file CSV (dibuka langsung di Excel, pemisah titik koma). */
function csv_download(string $file, array $headers, PDOStatement $st): void
{
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $file . '"');
    echo "\xEF\xBB\xBF";
    $out = fopen('php://output', 'w');
    fputcsv($out, $headers, ';');
    while ($row = $st->fetch(PDO::FETCH_NUM)) fputcsv($out, $row, ';');
    fclose($out);
    exit;
}