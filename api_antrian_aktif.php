<?php
ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');
date_default_timezone_set('Asia/Bangkok');
require_once('conf/conf.php');

$debug = (isset($_GET['debug']) && $_GET['debug'] === '1');

$koneksi = null;
if (function_exists('bukakoneksi')) {
    $koneksi = bukakoneksi();
} elseif (function_exists('koneksi')) {
    $koneksi = koneksi();
}
if (!$koneksi && isset($GLOBALS['koneksi'])) {
    $koneksi = $GLOBALS['koneksi'];
}
if (!$koneksi && isset($GLOBALS['konektor'])) {
    $koneksi = $GLOBALS['konektor'];
}

if (!$koneksi) {
    echo json_encode($debug ? ['error' => 'Koneksi DB null dari conf/conf.php'] : []);
    exit;
}

$mode = $_GET['mode'] ?? 'daftar';

if ($mode === 'latest') {
    $sql = "SELECT id, no_resep, no_rawat, nama_pasien, jenis, loket, status_panggil, panggil_ke, updated_at
            FROM antrian_farmasi_panggil
            WHERE status_panggil = 'DIPANGGIL'
              AND DATE(updated_at) = CURDATE()
            ORDER BY updated_at DESC, id DESC
            LIMIT 1";
    $res = mysqli_query($koneksi, $sql);
    if (!$res) {
        echo json_encode($debug ? ['error' => mysqli_error($koneksi)] : []);
        exit;
    }
    $row = mysqli_fetch_assoc($res);
    echo json_encode($row ?: []);
    exit;
}

$tglParam = trim($_GET['tgl'] ?? '');
$tgl      = preg_match('/^\d{4}-\d{2}-\d{2}$/', $tglParam) ? $tglParam : date('Y-m-d');
$tglEsc   = mysqli_real_escape_string($koneksi, $tgl);

$q     = mysqli_real_escape_string($koneksi, trim($_GET['q'] ?? ''));
$jenis = strtoupper(trim($_GET['jenis'] ?? 'ALL'));

$whereJenis = '';
if ($jenis === 'NONRACIKAN') {
    $whereJenis = " AND NOT EXISTS (SELECT 1 FROM resep_dokter_racikan rdr WHERE rdr.no_resep = ro.no_resep)";
} elseif ($jenis === 'RACIKAN') {
    $whereJenis = " AND EXISTS (SELECT 1 FROM resep_dokter_racikan rdr WHERE rdr.no_resep = ro.no_resep)";
}

$whereCari = '';
if ($q !== '') {
    $whereCari = " AND (ro.no_resep LIKE '%{$q}%' OR p.nm_pasien LIKE '%{$q}%')";
}

$sql = "SELECT
            ro.no_resep,
            ro.no_rawat,
            p.nm_pasien AS nama_pasien,
            CASE
                WHEN EXISTS (SELECT 1 FROM resep_dokter_racikan rdr WHERE rdr.no_resep = ro.no_resep)
                THEN 'RACIKAN'
                ELSE 'NONRACIKAN'
            END AS jenis,
            COALESCE(afp.status_panggil, 'MENUNGGU') AS status_panggil,
            COALESCE(afp.loket, 'Loket Farmasi 1') AS loket
        FROM resep_obat ro
        INNER JOIN reg_periksa rp ON ro.no_rawat = rp.no_rawat
        INNER JOIN pasien p ON rp.no_rkm_medis = p.no_rkm_medis
        LEFT JOIN antrian_farmasi_panggil afp ON afp.no_resep = ro.no_resep
        WHERE ro.tgl_peresepan = '{$tglEsc}'
        {$whereCari}
        {$whereJenis}
        ORDER BY ro.jam_peresepan DESC
        LIMIT 100";

$res = mysqli_query($koneksi, $sql);
if (!$res) {
    echo json_encode($debug ? ['error' => mysqli_error($koneksi), 'sql' => $sql] : []);
    exit;
}

$rows = [];
while ($r = mysqli_fetch_assoc($res)) {
    $rows[] = [
        'no_resep'       => (string)($r['no_resep'] ?? ''),
        'no_rawat'       => (string)($r['no_rawat'] ?? ''),
        'nama_pasien'    => (string)($r['nama_pasien'] ?? ''),
        'jenis'          => (string)($r['jenis'] ?? 'NONRACIKAN'),
        'status_panggil' => (string)($r['status_panggil'] ?? 'MENUNGGU'),
        'loket'          => (string)($r['loket'] ?? 'Loket Farmasi 1'),
    ];
}

echo json_encode($rows, JSON_UNESCAPED_UNICODE);