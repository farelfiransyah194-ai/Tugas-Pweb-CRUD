<?php
include 'cek_login.php';
include 'koneksi.php';

// Hapus banyak data lewat checkbox atau satu data lewat URL dengan prepared statement
$stmt = mysqli_prepare($koneksi, 'DELETE FROM mahasiswa WHERE id = ?');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['ids'])) {
    foreach ($_POST['ids'] as $id) {
        $id = (int) $id;
        if ($id > 0) {
            mysqli_stmt_bind_param($stmt, 'i', $id);
            mysqli_stmt_execute($stmt);
        }
    }
} else {
    $id = (int) ($_GET['id'] ?? 0);
    if ($id > 0) {
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
    }
}

header('Location: index.php');
exit;
