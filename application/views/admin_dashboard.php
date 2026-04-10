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

        .content {
            flex: 1;
            padding: 20px;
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

        .btn {
            padding: 6px 10px;
            text-decoration: none;
            border-radius: 4px;
            color: white;
            font-size: 14px;
        }

        .btn-tambah { background: #2ecc71; }
        .btn-edit { background: #27ae60; }
        .btn-hapus { background: #e74c3c; }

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
        .form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    font-size: 13px;
    margin-bottom: 5px;
}

input {
    width: 100%;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

.btn-submit {
    width: 100%;
    padding: 10px;
    background: #2ecc71;
    color: white;
    border: none;
    border-radius: 5px;
    margin-top: 10px;
}

.btn-close {
    width: 100%;
    padding: 10px;
    background: #e74c3c;
    color: white;
    border: none;
    border-radius: 5px;
    margin-top: 5px;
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

    <!-- SIDEBAR -->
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

        <h2>Data Buku</h2>

        <a href="#" class="btn btn-tambah" onclick="openSidebar()">+ Tambah Buku</a>

        <br><br>
<form method="get" style="margin-bottom:15px;">
    <input type="text" name="keyword" placeholder="Cari..." 
           value="<?= $this->input->get('keyword') ?>">

    <button type="submit">🔍 Cari</button>
    <a href="">Reset</a>
</form>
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
                    <a href="<?= base_url('index.php/admin/hapus/'.$b->id) ?>" class="btn btn-hapus">🗑️</a>
                </td>
            </tr>
            <?php endforeach; ?>

        </table>

    </div>

</div>

<div id="rightSidebar" class="right-sidebar">

    <h3>📚 Tambah Buku</h3>
    <p style="font-size:12px; color:gray;">Masukkan data buku baru</p>

    <form action="<?= base_url('index.php/admin/simpan') ?>" method="post">

        <div class="form-group">
            <label>📖 Judul Buku</label>
            <input type="text" name="judul" placeholder="Masukkan judul buku" required>
        </div>

        <div class="form-group">
            <label>✍️ Penulis</label>
            <input type="text" name="penulis" placeholder="Nama penulis" required>
        </div>

        <div class="form-group">
            <label>🏢 Penerbit</label>
            <input type="text" name="penerbit" placeholder="Nama penerbit" required>
        </div>

        <div class="form-group">
            <label>📅 Tahun</label>
            <input type="number" name="tahun" placeholder="2024" required>
        </div>

        <div class="form-group">
            <label>📦 Stok</label>
            <input type="number" name="stok" placeholder="Jumlah stok" required>
        </div>

        <button type="submit" class="btn-submit">💾 Simpan</button>
        <button type="button" class="btn-close" onclick="closeSidebar()">❌ Tutup</button>

    </form>

</div>

<!-- OVERLAY -->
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