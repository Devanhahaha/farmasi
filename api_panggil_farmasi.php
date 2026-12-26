<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');
date_default_timezone_set('Asia/Bangkok');
require_once('conf/conf.php');

$koneksi = function_exists('bukakoneksi') ? bukakoneksi() : ($GLOBALS['koneksi'] ?? null);
if (!$koneksi) {
    echo json_encode(['ok' => false, 'message' => 'Koneksi database gagal']);
    exit;
}

$no_resep    = trim($_POST['no_resep'] ?? '');
$no_rawat    = trim($_POST['no_rawat'] ?? '');
$nama_pasien = trim($_POST['nama_pasien'] ?? '');
$jenis       = strtoupper(trim($_POST['jenis'] ?? 'NONRACIKAN'));
$loket       = trim($_POST['loket'] ?? 'Loket Farmasi 1');
$aksi        = strtolower(trim($_POST['aksi'] ?? 'panggil'));

if ($no_resep === '' || $no_rawat === '') {
    echo json_encode(['ok' => false, 'message' => 'No. Resep / No. Rawat kosong']);
    exit;
}

if (!in_array($jenis, ['NONRACIKAN', 'RACIKAN'], true)) {
    $jenis = 'NONRACIKAN';
}

$status = 'MENUNGGU';
$incPanggil = 0;

if ($aksi === 'panggil' || $aksi === 'ulang') {
    $status = 'DIPANGGIL';
    $incPanggil = 1;
} elseif ($aksi === 'siap') {
    $status = 'SIAP';
} elseif ($aksi === 'selesai') {
    $status = 'SELESAI';
} else {
    echo json_encode(['ok' => false, 'message' => 'Aksi tidak dikenali']);
    exit;
}

$sql = "INSERT INTO antrian_farmasi_panggil
            (no_resep, no_rawat, nama_pasien, jenis, loket, status_panggil, panggil_ke, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
        ON DUPLICATE KEY UPDATE
            nama_pasien = VALUES(nama_pasien),
            loket = VALUES(loket),
            status_panggil = VALUES(status_panggil),
            panggil_ke = panggil_ke + VALUES(panggil_ke),
            updated_at = NOW()";

$stmt = mysqli_prepare($koneksi, $sql);
if (!$stmt) {
    echo json_encode(['ok' => false, 'message' => mysqli_error($koneksi)]);
    exit;
}

mysqli_stmt_bind_param($stmt, 'ssssssi', $no_resep, $no_rawat, $nama_pasien, $jenis, $loket, $status, $incPanggil);
$ok = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

echo json_encode([
    'ok' => (bool)$ok,
    'message' => $ok ? 'Tersimpan' : mysqli_error($koneksi)
]);