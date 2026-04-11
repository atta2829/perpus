<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
    <?php include('core_style.php'); ?>
    
</head>

<body>

<div class="container">

<div class="sidebar">
    <h2>Admin</h2>
    <a href="<?= base_url('index.php/admin') ?>">Dashboard</a>
    <a href="<?= base_url('index.php/admin/peminjaman') ?>">Peminjaman</a>
    <a href="<?= base_url('index.php/admin/laporan') ?>">Laporan</a>
   <a href="<?= base_url('index.php/admin/anggota') ?>">Anggota</a>
</div>

<div class="content">

    <h2>Edit Buku</h2>

    <div class="card">
        <form action="<?= base_url('index.php/admin/update') ?>" method="post">

            <input type="hidden" name="id" value="<?= $buku->id ?>">

            <input type="text" name="judul" value="<?= $buku->judul ?>"><br><br>
            <input type="text" name="penulis" value="<?= $buku->penulis ?>"><br><br>
            <input type="text" name="penerbit" value="<?= $buku->penerbit ?>"><br><br>
            <input type="number" name="tahun" value="<?= $buku->tahun ?>"><br><br>
            <input type="number" name="stok" value="<?= $buku->stok ?>"><br><br>

            <button class="btn btn-tambah" type="submit">Update</button>

        </form>
    </div>

</div>

</div>

</body>
</html>