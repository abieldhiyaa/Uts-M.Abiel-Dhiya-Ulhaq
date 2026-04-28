<?php
session_start();
include "../config/koneksi.php";

$data = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Parfum Store</title>
  <link rel="stylesheet" href="../assets/user.css">
</head>
<body>

<!-- NAVBAR -->
<header class="navbar">
  <h2 class="logo">LSPR PARFUM</h2>

  <nav>

    <?php if(isset($_SESSION['user'])) { ?>
      <span>Halo, <?= $_SESSION['user'] ?></span>
      <a href="../auth/login.php">Logout</a>
    <?php } else { ?>
      <a href="../auth/logout.php">Logout</a>
    <?php } ?>
  </nav>
</header>

<!-- HERO -->
<section class="hero">
  <h1>Temukan Aroma Terbaikmu</h1>
  <p>Koleksi parfum elegan untuk setiap momen</p>
</section>

<!-- PRODUK -->
<section class="product-section">
  <h2>Our Products</h2>

  <div class="products">

    <?php if(mysqli_num_rows($data) > 0) { ?>
      <?php while($row = mysqli_fetch_assoc($data)) { ?>

        <a href="detail.php?id=<?= $row['id'] ?>" class="card">

         <div class="img-box">
  <img src="../assets/img/produk/<?= $row['gambar'] ? $row['gambar'] : 'default.jpeg' ?>" alt="">
</div>

          <div class="info">
            <h3><?= $row['nama_produk'] ?></h3>

            <p class="desc">
              <?= substr($row['deskripsi'], 0, 60) ?>...
            </p>

            <p class="price">
              Rp <?= number_format($row['harga'], 0, ',', '.') ?>
            </p>
          </div>

        </a>

      <?php } ?>
    <?php } else { ?>
      <p class="empty">Produk belum tersedia</p>
    <?php } ?>

  </div>
</section>

</body>
</html>