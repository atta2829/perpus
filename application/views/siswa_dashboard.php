<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Siswa</title>
    
<link rel="stylesheet" href="<?= base_url('assets/style.css') ?>">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 20px;
        }

        h2 {
            color: #333;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            background: white;
        }

        th, td {
            padding: 10px;
            text-align: center;
        }

        th {
            background: #4CAF50;
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        a {
            text-decoration: none;
            padding: 6px 10px;
            background: #2196F3;
            color: white;
            border-radius: 4px;
        }

        .logout {
            background: red;
        }

        .menu {
            margin-bottom: 15px;
        }
    </style>

</head>
<body>

<h2>Halo, <?= $this->session->userdata('nama'); ?></h2>

<div class="menu">
    <a href="<?= base_url('index.php/siswa/pinjaman') ?>">📚 Peminjaman Saya</a>
    <a href="<?= base_url('index.php/auth/logout') ?>" class="logout">Logout</a>
</div>

<h3>Daftar Buku</h3>

<table>
<tr>
    <th>Judul</th>
    <th>Penulis</th>
    <th>Penerbit</th>
    <th>Tahun</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

<?php foreach($buku as $b): ?>
<tr>
    <td><?= $b->judul ?></td>
    <td><?= $b->penulis ?></td>
    <td><?= $b->penerbit ?></td>
    <td><?= $b->tahun ?></td>
    <td><?= $b->stok ?></td>
    <td>
        <a href="<?= base_url('index.php/siswa/pinjam/'.$b->id) ?>" 
           onclick="return confirm('Yakin mau pinjam?')">
            Pinjam
        </a>
    </td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>