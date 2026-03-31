<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

include 'config.php';

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

if (!$data) {
    echo json_encode([
        "status" => "error",
        "message" => "Data kosong",
        "raw" => $raw
    ]);
    exit;
}

$tgl_input        = $data['tgl_input'] ?? '';
$kode_unit        = $data['kode_unit'] ?? '';
$judul_pekerjaan  = $data['judul_pekerjaan'] ?? '';
$lokasi_kerja     = $data['lokasi_kerja'] ?? '';
$sub_pekerjaan    = $data['sub_pekerjaan'] ?? '';
$service_meter    = $data['service_meter'] ?? 0;
$odometer         = $data['odometer'] ?? 0;
$job_status       = $data['job_status'] ?? '';
$job_description  = $data['job_description'] ?? '';
$problem_log      = $data['problem_log'] ?? '';
$mulai_traveling  = $data['mulai_traveling'] ?? null;
$tiba_lokasi      = $data['tiba_lokasi'] ?? null;
$mulai_kerja      = $data['mulai_kerja'] ?? '';
$selesai_kerja    = $data['selesai_kerja'] ?? '';
$manpower         = isset($data['manpower']) && is_array($data['manpower'])
    ? implode(', ', $data['manpower'])
    : '';

$tgl_input       = mysqli_real_escape_string($conn, $tgl_input);
$kode_unit       = mysqli_real_escape_string($conn, $kode_unit);
$judul_pekerjaan = mysqli_real_escape_string($conn, $judul_pekerjaan);
$lokasi_kerja    = mysqli_real_escape_string($conn, $lokasi_kerja);
$sub_pekerjaan   = mysqli_real_escape_string($conn, $sub_pekerjaan);
$service_meter   = (int)$service_meter;
$odometer        = ($odometer === '' || $odometer === null) ? 0 : (int)$odometer;
$manpower        = mysqli_real_escape_string($conn, $manpower);
$job_status      = mysqli_real_escape_string($conn, $job_status);
$job_description = mysqli_real_escape_string($conn, $job_description);
$problem_log     = mysqli_real_escape_string($conn, $problem_log);
$mulai_traveling = mysqli_real_escape_string($conn, (string)$mulai_traveling);
$tiba_lokasi     = mysqli_real_escape_string($conn, (string)$tiba_lokasi);
$mulai_kerja     = mysqli_real_escape_string($conn, $mulai_kerja);
$selesai_kerja   = mysqli_real_escape_string($conn, $selesai_kerja);

$sql = "INSERT INTO jobs (
    tgl_input,
    kode_unit,
    judul_pekerjaan,
    lokasi_kerja,
    sub_pekerjaan,
    service_meter,
    odometer,
    manpower,
    job_status,
    job_description,
    problem_log,
    mulai_traveling,
    tiba_lokasi,
    mulai_kerja,
    selesai_kerja
) VALUES (
    '$tgl_input',
    '$kode_unit',
    '$judul_pekerjaan',
    '$lokasi_kerja',
    '$sub_pekerjaan',
    $service_meter,
    $odometer,
    '$manpower',
    '$job_status',
    '$job_description',
    '$problem_log',
    " . ($mulai_traveling !== '' ? "'$mulai_traveling'" : "NULL") . ",
    " . ($tiba_lokasi !== '' ? "'$tiba_lokasi'" : "NULL") . ",
    '$mulai_kerja',
    '$selesai_kerja'
)";

if (mysqli_query($conn, $sql)) {
    echo json_encode([
        "status" => "success",
        "message" => "Data berhasil disimpan"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => mysqli_error($conn),
        "sql" => $sql
    ]);
}