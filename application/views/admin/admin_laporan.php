<!DOCTYPE html>
<html>
<head>
    <title>Laporan</title>
    <?php include('core_style.php'); ?>
    
</head>

<body>

<div class="container">

   <!-- SIDEBAR KIRI -->
    <div class="sidebar">
        <h2>Admin</h2>

        <a href="<?= base_url('index.php/admin') ?>">Dashboard</a>
       <a href="<?= base_url('index.php/admin/anggota') ?>">Anggota</a>
        <a href="<?= base_url('index.php/admin/peminjaman') ?>">Peminjaman</a>
        <a href="<?= base_url('index.php/admin/laporan') ?>">Laporan</a>
        <hr>
        <a href="<?= base_url('index.php/auth/logout') ?>">Logout</a>
    </div>

<div class="content">

    <h2>Laporan Peminjaman</h2>
    

    <table>
        <tr>
            <th>Nama</th>
            <th>Buku</th>
            <th>Tanggal</th>
            <th>Status</th>
        </tr>

        <?php foreach($laporan as $l): ?>
        <tr>
            <td><?= $l->nama ?></td>
            <td><?= $l->judul ?></td>
            <td><?= $l->tanggal_pinjam ?></td>
            <td><?= $l->status ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

</div>

</div>

</body>
</html>