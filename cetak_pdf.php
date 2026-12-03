<?php
include 'cek_login.php';
require 'vendor/autoload.php';
include 'koneksi.php';

use Dompdf\Dompdf;

$hasil = mysqli_query($koneksi, 'SELECT nim, nama, jurusan, email FROM mahasiswa ORDER BY id ASC');

// Susun tabel HTML untuk diubah menjadi PDF
$html = '<h3>Daftar Data Mahasiswa</h3>';
$html .= '<table border="1" cellpadding="5" cellspacing="0">';
$html .= '<tr><th>No</th><th>NIM</th><th>Nama</th><th>Jurusan</th><th>Email</th></tr>';

$no = 1;
while ($d = mysqli_fetch_assoc($hasil)) {
    // Bungkus data dengan htmlspecialchars() agar aman dari tag HTML
    $html .= '<tr>';
    $html .= '<td>' . $no++ . '</td>';
    $html .= '<td>' . htmlspecialchars($d['nim']) . '</td>';
    $html .= '<td>' . htmlspecialchars($d['nama']) . '</td>';
    $html .= '<td>' . htmlspecialchars($d['jurusan']) . '</td>';
    $html .= '<td>' . htmlspecialchars($d['email']) . '</td>';
    $html .= '</tr>';
}

if ($no === 1) {
    $html .= '<tr><td colspan="5">Belum ada data mahasiswa.</td></tr>';
}

$html .= '</table>';

$pdf = new Dompdf();
$pdf->loadHtml($html);
$pdf->setPaper('A4', 'portrait');
$pdf->render();
$pdf->stream('data-mahasiswa.pdf', ['Attachment' => true]);
exit;
