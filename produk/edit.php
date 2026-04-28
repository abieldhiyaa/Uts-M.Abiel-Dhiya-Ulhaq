<?php
include "../config/koneksi.php";

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM produk WHERE id='$id'");
$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
    <link rel="stylesheet" href="../assets/edit.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<div class="form-container">
    <h2>Edit Produk</h2>

    <form action="proses_edit.php" method="POST" enctype="multipart/form-data">
        
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <input type="hidden" name="gambar_lama" value="<?= $row['gambar'] ?>">

        <label>Nama Produk</label>
        <input type="text" name="nama" value="<?= $row['nama_produk'] ?>" required>

        <label>Harga</label>
        <input type="number" name="harga" value="<?= $row['harga'] ?>" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi"><?= $row['deskripsi'] ?></textarea>

        <label>Gambar Lama</label>
        <img src="../assets/img/produk/<?= $row['gambar'] ?>" width="100">

        <label>Ganti Gambar</label>
        <input type="file" name="gambar">

        <button type="submit">Update</button>
    </form>
</div>

</body>
</html>