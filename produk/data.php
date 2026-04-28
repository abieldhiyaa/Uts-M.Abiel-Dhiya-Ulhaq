<?php
include "../config/koneksi.php";
include "../layout/header.php";

$data = mysqli_query($conn, "SELECT * FROM produk");
?>
<link rel="stylesheet" href="../assets/data.css">
<a href="tambah.php" class="btn">Tambah Produk</a>

<table class="table">
    <tr>
        <th>No</th>
        <th>Gambar</th>
        <th>Nama</th>
        <th>Harga</th>
        <th>Aksi</th>
    </tr>

    <?php $no = 1; while($row = mysqli_fetch_assoc($data)) : ?>
    <tr>
        <td><?= $no++; ?></td>
        <td>
            <img src="../assets/img/produk/<?= $row['gambar'] ?>" class="img">
        </td>
        <td><?= $row['nama_produk'] ?></td>
        <td>Rp <?= number_format($row['harga']) ?></td>
        <td>
    <a href="edit.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a>
    <a href="hapus.php?id=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
    <?php include "../layout/footer.php";