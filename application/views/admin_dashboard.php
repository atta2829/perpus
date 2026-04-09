<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: #f4f6f9;
        }

        .container {
            display: flex;
        }

        /* SIDEBAR */
        .sidebar {
            width: 220px;
            height: 100vh;
            background: #2c3e50;
            color: white;
            padding: 20px;
        }

        .sidebar h2 {
            margin-bottom: 20px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            margin: 10px 0;
            padding: 8px;
            border-radius: 5px;
        }

        .sidebar a:hover {
            background: #34495e;
        }

        /* CONTENT */
        .content {
            flex: 1;
            padding: 20px;
        }

        .topbar {
            margin-bottom: 20px;
        }

        .btn {
            padding: 6px 10px;
            text-decoration: none;
            border-radius: 4px;
            color: white;
            font-size: 14px;
        }

        .btn-tambah {
            background: #2ecc71;
        }

        .btn-edit {
            background: #27ae60;
        }

        .btn-hapus {
            background: #e74c3c;
        }

        .btn-detail {
            background: #3498db;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 10px;
            text-align: center;
        }

        th {
            background: #3498db;
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }
    </style>

</head>
<body>

<div class="container">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>Admin</h2>

        <a href="<?= base_url('index.php/admin') ?>">Dashboard</a>
        <a href="<?= base_url('index.php/admin/user') ?>">Pengguna</a>
        <a href="<?= base_url('index.php/admin/peminjaman') ?>">Sirkulasi</a>
        <a href="<?= base_url('index.php/admin/laporan') ?>">Laporan</a>

        <hr>

        <a href="<?= base_url('index.php/auth/logout') ?>">Logout</a>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <div class="topbar">
            <h2>Data Buku</h2>
            <a href="<?= base_url('index.php/admin/tambah') ?>" class="btn btn-tambah">+ Tambah Buku</a>
        </div>

        <table>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>

            <?php $no=1; foreach($buku as $b): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $b->judul ?></td>
                <td><?= $b->penulis ?></td>
                <td><?= $b->stok ?></td>
                <td>
                    <a href="<?= base_url('index.php/admin/edit/'.$b->id) ?>" class="btn btn-edit">✏️</a>
                    <a href="<?= base_url('index.php/admin/hapus/'.$b->id) ?>" 
                       onclick="return confirm('Yakin?')" 
                       class="btn btn-hapus">🗑️</a>
                </td>
            </tr>
            <?php endforeach; ?>

        </table>

    </div>

</div>

</body>
</html>