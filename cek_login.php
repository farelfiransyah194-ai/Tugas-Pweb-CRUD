<?php
// Lindungi cookie session agar tidak terbaca JavaScript
ini_set('session.cookie_httponly', 1);
session_start();

// Tolak akses jika pengguna belum login
if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}
