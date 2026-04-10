<!DOCTYPE html>
<html>
<head>
    <title>Tambah Anggota</title>

    <style>
        body {
            margin:0;
            font-family:Arial;
            background:#f4f6f9;
        }

        .container {
            display:flex;
        }

        .sidebar {
            width:220px;
            height:100vh;
            background:#2c3e50;
            color:white;
            padding:20px;
        }

        .sidebar a {
            display:block;
            color:white;
            margin:10px 0;
            text-decoration:none;
        }

        .content {
            flex:1;
            padding:20px;
        }

        .card {
            background:white;
            padding:20px;
            border-radius:8px;
            width:400px;
        }

        input, button {
            width:100%;
            padding:10px;
            margin-bottom:10px;
        }

        button {
            background:#2ecc71;
            border:none;
            color:white;
            cursor:pointer;
        }
    </style>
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

        <h2>Tambah Anggota</h2>

        <div class="card">

            <form action="<?= base_url('index.php/admin/simpan_anggota') ?>" method="post">

                <input type="text" name="nama" placeholder="Nama">
                <input type="text" name="alamat" placeholder="Alamat">
                <input type="text" name="no_hp" placeholder="No HP">

                <button type="submit">Simpan</button>

            </form>

        </div>

    </div>

</div>

</body>
</html>