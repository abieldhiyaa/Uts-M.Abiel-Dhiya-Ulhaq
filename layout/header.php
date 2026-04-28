
<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link rel="stylesheet" href="../assets/dashboard.css">
</head>
<body>
<div class="wrapper">

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>LSPR PARFUM</h2>
        <a href="../dashboard/dashboard.php">Dashboard</a>
        <a href="../produk/data.php">Produk</a>
        <a href="../produk/tambah.php">Upload</a>
        <a href="#">Pesanan</a>
    </div>

    <!-- Main -->
    <div class="main">

        <!-- Topbar -->
        <div class="topbar">
            <h3>Data Produk</h3>

            <div class="user">

                <form action="../auth/logout.php" method="POST">
                    <button class="logout-btn">Logout</button>
                </form>
            </div>
        </div>
</body>