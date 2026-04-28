<?php
include "../config/koneksi.php";

$nama = $_POST['nama'];
$harga = $_POST['harga'];
$deskripsi = $_POST['deskripsi'];

$gambar = $_FILES['gambar']['name'];
$tmp = $_FILES['gambar']['tmp_name'];

$path = "../assets/img/produk/" . $gambar;

if(move_uploaded_file($tmp, $path)){
    $query = mysqli_query($conn, "INSERT INTO produk (nama_produk, harga, deskripsi, gambar)
    VALUES ('$nama', '$harga', '$deskripsi', '$gambar')");

    if($query){
        header("Location: data.php?status=tambah_sukses");
    } else {
        header("Location: data.php?status=gagal");
    }
} else {
    header("Location: data.php?status=upload_gagal");
}