<?php
include 'cek_login.php';
include 'koneksi.php';

$error = '';
$form = ['nim' => '', 'nama' => '', 'jurusan' => '', 'email' => ''];

if (isset($_POST['simpan'])) {
    $form = ambil_input_mahasiswa($error);

    if ($error === '') {
        // Simpan data mahasiswa memakai prepared statement
        $stmt = mysqli_prepare($koneksi, 'INSERT INTO mahasiswa (nim, nama, jurusan, email) VALUES (?, ?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'ssss', $form['nim'], $form['nama'], $form['jurusan'], $form['email']);
        mysqli_stmt_execute($stmt);

        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-card">
        <div class="form-header">
            <h2>Tambah Data Mahasiswa</h2>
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
                    <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
                    <a href="index.php" class="btn btn-muted">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
