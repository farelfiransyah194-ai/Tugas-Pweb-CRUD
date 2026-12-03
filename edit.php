<?php
include 'cek_login.php';
include 'koneksi.php';

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

// Ambil data lama berdasarkan id memakai prepared statement
$stmt = mysqli_prepare($koneksi, 'SELECT id, nim, nama, jurusan, email FROM mahasiswa WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$form = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$form) {
    header('Location: index.php');
    exit;
}

$error = '';

if (isset($_POST['update'])) {
    $form = ambil_input_mahasiswa($error);

    if ($error === '') {
        // Perbarui data memakai prepared statement
        $stmtUpdate = mysqli_prepare($koneksi, 'UPDATE mahasiswa SET nim = ?, nama = ?, jurusan = ?, email = ? WHERE id = ?');
        mysqli_stmt_bind_param($stmtUpdate, 'ssssi', $form['nim'], $form['nama'], $form['jurusan'], $form['email'], $id);
        mysqli_stmt_execute($stmtUpdate);

        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-card">
        <div class="form-header">
            <h2>Edit Data Mahasiswa</h2>
        </div>
        <div class="form-body">
            <?php if ($error !== ''): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="form-group">
                    <label for="nim">NIM</label>
                    <input type="text" id="nim" name="nim" class="form-control" maxlength="15" value="<?= htmlspecialchars($form['nim']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="nama">Nama</label>
                    <input type="text" id="nama" name="nama" class="form-control" maxlength="100" value="<?= htmlspecialchars($form['nama']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="jurusan">Jurusan</label>
                    <input type="text" id="jurusan" name="jurusan" class="form-control" maxlength="50" value="<?= htmlspecialchars($form['jurusan']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control" maxlength="100" value="<?= htmlspecialchars($form['email']) ?>" required>
                </div>
                <div class="form-actions">
                    <button type="submit" name="update" class="btn btn-info">Simpan Perubahan</button>
                    <a href="index.php" class="btn btn-muted">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
