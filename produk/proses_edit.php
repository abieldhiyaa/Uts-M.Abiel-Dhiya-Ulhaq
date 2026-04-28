<?php
include "../config/koneksi.php";

$id = $_POST['id'];
$nama = $_POST['nama'];
$harga = $_POST['harga'];
$deskripsi = $_POST['deskripsi'];

$gambar_baru = $_FILES['gambar']['name'];
$tmp = $_FILES['gambar']['tmp_name'];

if($gambar_baru != ""){
    // 1. Hapus gambar lama dari folder
    $query_lama = mysqli_query($conn, "SELECT gambar FROM produk WHERE id='$id'");
    $data_lama = mysqli_fetch_assoc($query_lama);
    if(file_exists("../assets/img/produk/" . $data_lama['gambar'])){
        unlink("../assets/img/produk/" . $data_lama['gambar']);
    }

    // 2. Upload gambar baru
    $path = "../assets/img/produk/" . $gambar_baru;
    move_uploaded_file($tmp, $path);

    $sql = "UPDATE produk SET nama_produk='$nama', harga='$harga', deskripsi='$deskripsi', gambar='$gambar_baru' WHERE id='$id'";
} else {
    // Jika tidak ganti gambar, update teks saja
    $sql = "UPDATE produk SET nama_produk='$nama', harga='$harga', deskripsi='$deskripsi' WHERE id='$id'";
}

mysqli_query($conn, $sql);
header("Location: data.php?status=edit_sukses");
?>