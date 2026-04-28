<?php
include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT gambar FROM produk WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

$gambar = $row['gambar'];
unlink("../assets/img/produk/" . $gambar);

mysqli_query($conn, "DELETE FROM produk WHERE id='$id'");

header("Location: data.php?status=hapus_sukses");