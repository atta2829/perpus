    <!DOCTYPE html>
<html>
<head>
    <title>Transaksi Pinjam</title>

    <style>
        body { font-family: Arial; background:#f4f6f9; margin:0; }
        .container { display:flex; }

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
        }

        select, button {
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

    <div class="sidebar">
        <h2>Admin</h2>
        <a href="<?= base_url('index.php/admin') ?>">Dashboard</a>
        <a href="<?= base_url('index.php/admin/peminjaman') ?>">Peminjaman</a>
        <a href="<?= base_url('index.php/admin/laporan') ?>">Laporan</a>
    </div>

    <div class="content">

        <h2>Transaksi Pinjam Buku</h2>

        <div class="card">

            <form action="<?= base_url('index.php/admin/simpan_pinjam') ?>" method="post">

                <label>Anggota</label>
                <select name="anggota_id">
                    <?php foreach($anggota as $a): ?>
                        <option value="<?= $a->id ?>"><?= $a->nama ?></option>
                    <?php endforeach; ?>
                </select>

                <label>Buku</label>
                <select name="buku_id">
                    <?php foreach($buku as $b): ?>
                        <option value="<?= $b->id ?>"><?= $b->judul ?></option>
                    <?php endforeach; ?>
                </select>

                <button type="submit">Pinjam</button>

            </form>

        </div>

    </div>

</div>

</body>
</html>