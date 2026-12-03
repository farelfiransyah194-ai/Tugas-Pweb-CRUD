<?php
ini_set('session.cookie_httponly', 1);
session_start();
include 'koneksi.php';

$error = '';
$username = '';

if (isset($_POST['masuk'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Ambil data user dengan prepared statement
    $stmt = mysqli_prepare($koneksi, 'SELECT id, username, password FROM users WHERE username = ?');
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $u = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    // Cocokkan password dan perbarui ID session jika berhasil
    if ($u && password_verify($password, $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['login'] = $u['username'];

        header('Location: index.php');
        exit;
    }

    // Pesan umum agar tidak membocorkan username yang terdaftar
    $error = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-card">
        <div class="form-header">
            <h2>Login Aplikasi Data Mahasiswa</h2>
        </div>
        <div class="form-body">
            <?php if (isset($_GET['status']) && $_GET['status'] === 'registered'): ?>
                <div class="alert alert-success">Pendaftaran berhasil. Silakan login.</div>
            <?php endif; ?>

            <?php if ($error !== ''): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control" value="<?= htmlspecialchars($username) ?>" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>
                <div class="form-actions">
                    <button type="submit" name="masuk" class="btn btn-info">Masuk</button>
                </div>
            </form>

            <div class="form-footer">
                Belum punya akun? <a href="register.php">Daftar di sini</a>
            </div>
        </div>
    </div>
</body>
</html>
