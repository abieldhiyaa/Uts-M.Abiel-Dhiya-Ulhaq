<?php
include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM produk WHERE id = '$id'");
$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Detail Produk</title>
  <link rel="stylesheet" href="../assets/detail.css">
</head>
<body>

<div class="container">

  <div class="card">

    <div class="left">
      <img src="../assets/img/produk/<?= $row['gambar'] ?>" alt="">
    </div>

    <div class="right">
      <h1><?= $row['nama_produk'] ?>123</h1>

      <p class="price">
        Rp <?= number_format($row['harga']) ?>
      </p>

      <p class="desc">
        <?= $row['deskripsi'] ?>
      </p>

      <button class="btn">Add to Cart</button>
      <button class="btn-outline">Back</button>
    </div>

  </div>

</div>

</body>
</html>