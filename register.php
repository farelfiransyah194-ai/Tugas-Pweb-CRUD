<?php
include 'koneksi.php';

$error = '';
$username = '';

if (isset($_POST['daftar'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        // Acak password sebelum disimpan
        $hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            // Simpan akun baru dengan prepared statement
            $stmt = mysqli_prepare($koneksi, 'INSERT INTO users (username, password) VALUES (?, ?)');
            mysqli_stmt_bind_param($stmt, 'ss', $username, $hash);
            mysqli_stmt_execute($stmt);

            header('Location: login.php?status=registered');
            exit;
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                $error = 'Username sudah digunakan. Silakan pilih username lain.';
            } else {
                $error = 'Pendaftaran gagal. Silakan coba lagi.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register Akun</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-card">
        <div class="form-header">
            <h2>Register Akun Staf</h2>
        </div>
        <div class="form-body">
            <?php if ($error !== ''): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control" maxlength="50" value="<?= htmlspecialchars($username) ?>" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>
                <div class="form-actions">
                    <button type="submit" name="daftar" class="btn btn-success">Daftar</button>
                </div>
            </form>

            <div class="form-footer">
                Sudah punya akun? <a href="login.php">Login di sini</a>
            </div>
        </div>
    </div>
</body>
</html>
