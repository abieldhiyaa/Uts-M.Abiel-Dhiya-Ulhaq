<?php
session_start();
include '../config/koneksi.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';
$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = $_POST['password'];

if ($action == 'register') {
    // Cek username duplikat
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if(mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Username sudah ada!'); window.location='login.php?page=register';</script>";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $query = mysqli_query($conn, "INSERT INTO users (username, password) VALUES ('$username', '$hash')");
        if($query) {
            echo "<script>alert('Berhasil Daftar! Silahkan Login'); window.location='login.php';</script>";
        }
    }

} else if ($action == 'login') {
    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    $user = mysqli_fetch_assoc($query);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user['username'];
        header("Location: ../produk/index.php");
    } else {
        echo "<script>alert('Username atau Password Salah!'); window.location='login.php';</script>";
    }
}