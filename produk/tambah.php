<?php
include "../layout/header.php";
?>
<link rel="stylesheet" href="../assets/tambah.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<div class="form-container">
    <h2>Tambah Produk</h2>

    <form action="proses_tambah.php" method="POST" enctype="multipart/form-data">
        <label>Nama Produk</label>
        <input type="text" name="nama" required>

        <label>Harga</label>
        <input type="number" name="harga" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi"></textarea>

        <label>Gambar</label>
        <input type="file" name="gambar" required>

        <button type="submit">Simpan</button>
    </form>
</div>
<?php include "../layout/footer.php";?>
