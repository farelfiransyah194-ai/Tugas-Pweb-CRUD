<?php
// Koneksi ke database db_campus
$host = 'localhost';
$user = 'root';
$pass = 'iajNebcNmHAwSK';
$db   = 'db_campus';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $koneksi = mysqli_connect($host, $user, $pass, $db);
    mysqli_set_charset($koneksi, 'utf8mb4');
} catch (mysqli_sql_exception $e) {
    die('Koneksi ke database gagal.');
}

// Ambil input form mahasiswa dan cek kolom wajib
function ambil_input_mahasiswa(&$error) {
    $data = [
        'nim'     => trim($_POST['nim'] ?? ''),
        'nama'    => trim($_POST['nama'] ?? ''),
        'jurusan' => trim($_POST['jurusan'] ?? ''),
        'email'   => trim($_POST['email'] ?? ''),
    ];

    if (in_array('', $data, true)) {
        $error = 'Semua kolom wajib diisi.';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    }

    return $data;
}
