<?php
session_start();
include '../config/koneksi.php';

$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = $_POST['password'];

// 1. Cek Admin (Gunakan MD5 jika database admin kamu masih pakai MD5)
$pass_md5 = md5($password);
$query_admin = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username' AND password='$pass_md5'");
$data_admin = mysqli_fetch_assoc($query_admin);

if ($data_admin) {
    $_SESSION['login'] = true;
    $_SESSION['role'] = 'admin';
    $_SESSION['username'] = $data_admin['username'];
    header("Location: ../dashboard/dashboard.php");
    exit;
}

// 2. Cek User Biasa (Gunakan password_verify untuk keamanan user baru)
$query_user = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
$data_user = mysqli_fetch_assoc($query_user);

if ($data_user && password_verify($password, $data_user['password'])) {
    $_SESSION['login'] = true;
    $_SESSION['role'] = 'user';
    $_SESSION['username'] = $data_user['username'];
    header("Location: ../user/index.php");
    exit;
}

echo "<script>alert('Login gagal! Username atau Password salah.'); window.location='login.php';</script>";
?>