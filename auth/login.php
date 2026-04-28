<?php
session_start();

if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: ../dashboard/dashboard.php");
        exit;
    } else {
        // Arahkan ke halaman utama produk untuk user
        header("Location: ../user/index.php"); 
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>LSPR Parfum - Login</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        body { background: #968b96; } /* Warna tema webmu */
        .switch-auth { margin-top: 15px; font-size: 0.9rem; }
        .switch-auth a { color: #000000; text-decoration: none; font-weight: bold; }
        button { cursor: pointer; z-index: 10; position: relative; }
    </style>
</head>
<body>

<div class="container">
    <div class="left" style="background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('../assets/img/parfum.jpg') center/cover;">
        <h1>LSPR</h1>
        <p>Aura Eksklusif dalam Setiap Semprotan</p>
    </div>

    <div class="right">
        <div class="login-box">
            <div class="brand" style="color: #000000 ; font-size: 24px; font-weight: bold;">LSPR PARFUM</div>
            
            <?php if(isset($_GET['page']) && $_GET['page'] == 'register'): ?>
                <p>Daftar akun baru</p>
                <form action="proses_auth_user.php?action=register" method="POST">
                    <input type="text" name="username" placeholder="Username Baru" required>
                    <input type="password" name="password" placeholder="Password Baru" required>
                    <button type="submit">DAFTAR</button>
                </form>
                <div class="switch-auth">Sudah punya akun? <a href="login.php">Login</a></div>
            <?php else: ?>
                <p>Login Admin atau User</p>
                <form action="proses_login.php" method="POST">
                    <input type="text" name="username" placeholder="Username" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <button type="submit">LOGIN</button>
                </form>
                <div class="switch-auth">Belum punya akun? <a href="login.php?page=register">Daftar Akun</a></div>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>