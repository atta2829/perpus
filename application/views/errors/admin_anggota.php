<!DOCTYPE html>
<html>
<head>
    <title>Data Anggota</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: #f4f6f9;
        }

        .container {
            display: flex;
        }

        /* SIDEBAR KIRI */
        .sidebar {
            width: 220px;
            height: 100vh;
            background: #2c3e50;
            color: white;
            padding: 20px;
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

        h2 {
            margin-bottom: 20px;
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

        .btn-back, .btn-tambah {
            display: inline-block;
            margin-bottom: 15px;
            padding: 8px 12px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            cursor: pointer;
        }

        /* SIDEBAR KANAN */
        .right-sidebar {
            position: fixed;
            top: 0;
            right: -350px;
            width: 300px;
            height: 100vh;
            background: white;
            padding: 20px;
            box-shadow: -2px 0 10px rgba(0,0,0,0.2);
            transition: 0.3s;
            z-index: 1001;
        }

        .right-sidebar.active {
            right: 0;
        }

        /* OVERLAY */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.4);
            display: none;
            z-index: 1000;
        }

        .overlay.active {
            display: block;
        }
        input[type="text"] {
    padding: 8px;
    width: 200px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

button {
    padding: 8px 12px;
    background: #3498db;
    color: white;
    border: none;
    border-radius: 5px;
}

a {
    margin-left: 10px;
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

    <!-- CONTENT -->
    <div class="content">

        <h2>Data Anggota</h2>

        <a class="btn-back" href="<?= base_url('index.php/admin') ?>">← Kembali</a>
        <a class="btn-tambah" onclick="openSidebar()">+ Tambah Anggota</a>
        <form method="get" style="margin-bottom:15px;">
    <input type="text" name="keyword" placeholder="Cari..." 
           value="<?= $this->input->get('keyword') ?>">

    <button type="submit">🔍 Cari</button>
    <a href="">Reset</a>
</form>

        <table>
            <tr>
                <th>Nama</th>
                <th>No HP</th>
                <th>Alamat</th>
            </tr>

            <?php foreach($anggota as $a): ?>
            <tr>
                <td><?= $a->nama ?></td>
                <td><?= $a->no_hp ?></td>
                <td><?= $a->alamat ?></td>
            </tr>
            <?php endforeach; ?>
        </table>

    </div>

</div>

<!-- SIDEBAR TAMBAH ANGGOTA -->
<div id="rightSidebar" class="right-sidebar">

    <h3>Tambah Anggota</h3>

    <form action="<?= base_url('index.php/admin/simpan_anggota') ?>" method="post">

        <input type="text" name="nama" placeholder="Nama"><br><br>

        <input type="text" name="no_hp" placeholder="No HP"><br><br>

        <textarea name="alamat" placeholder="Alamat"></textarea><br><br>

        <select name="jenis_kelamin">
            <option value="">Pilih Gender</option>
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
        </select><br><br>

        <button type="submit" class="btn-tambah">Simpan</button>

    </form>

</div>

<div id="overlay" class="overlay" onclick="closeSidebar()"></div>

<script>
function openSidebar() {
    document.getElementById("rightSidebar").classList.add("active");
    document.getElementById("overlay").classList.add("active");
}

function closeSidebar() {
    document.getElementById("rightSidebar").classList.remove("active");
    document.getElementById("overlay").classList.remove("active");
}
</script>

</body>
</html>