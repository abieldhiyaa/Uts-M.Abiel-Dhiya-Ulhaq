<?php
session_start();
include "../config/koneksi.php";
$count_produk = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM produk"));

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../assets/dashboard.css">
</head>
<body>

<div class="wrapper">

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>LSPR PARFUM</h2>
        <a href="">Dashboard</a>
        <a href="../produk/data.php">Produk</a>
        <a href="../produk/tambah.php">Upload</a>
        <a href="#">Pesanan</a>
    </div>

    <!-- Main -->
    <div class="main">

        <!-- Topbar -->
        <div class="topbar">
            <h3>Dashboard</h3>

            <div class="user">
                <span><?php echo $_SESSION['username']; ?></span>

                <form action="../auth/logout.php" method="POST">
                    <button class="logout-btn">Logout</button>
                </form>
            </div>
        </div>

        <!-- Cards -->
        <div class="cards">
            <div class="card">
                <h4>Total Produk</h4>
               <p><?= $count_produk; ?></p>
            </div>

            <div class="card">
                <h4>Pesanan</h4>
                <p><?= $count_produk; ?></p>
            </div>

            <div class="card">
                <h4>User</h4>
                <p><?= $count_produk; ?></p>
            </div>
        </div>

        <!-- Produk Preview -->
        <div class="products">
            <h3>Produk Terbaru</h3>

            <div class="product-list">
                <div class="product">
                    <img src="../assets/img/parfum1.jpeg">
                    <p>AQUA</p>
                </div>

                <div class="product">
                    <img src="../assets/img/parfum2.jpeg">
                    <p>NOIR</p>
                </div>

                <div class="product">
                    <img src="../assets/img/parfum3.jpeg">
                    <p>SIGNATURE</p>
                </div>
            </div>
        </div>

    </div>

</div>

</body>
</html>