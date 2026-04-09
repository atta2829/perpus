<!DOCTYPE html>
<html>
<head>
    <title>Peminjaman Saya</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 20px;
        }

        h2 {
            color: #333;
        }

        .menu {
            margin-bottom: 15px;
        }

        .menu a {
            margin-right: 10px;
            text-decoration: none;
            padding: 6px 10px;
            background: #2196F3;
            color: white;
            border-radius: 4px;
        }

        .logout {
            background: red;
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
            background: #4CAF50;
            color: white;
            border-radius: 4px;
        }

        a:hover {
            opacity: 0.8;
        }
    </style>

</head>
<body>

<h2>Peminjaman Saya</h2>

<div class="menu">
    <a href="<?= base_url('index.php/siswa') ?>">← Dashboard</a>
    <a href="<?= base_url('index.php/auth/logout') ?>" class="logout">Logout</a>
</div>

<table>
<tr>
    <th>Judul</th>
    <th>Tanggal Pinjam</th>
    <th>Aksi</th>
</tr>

<?php foreach($pinjam as $p): ?>
<tr>
    <td><?= $p->judul ?></td>
    <td><?= $p->tanggal_pinjam ?></td>
    <td>
        <a href="<?= base_url('index.php/siswa/kembali/'.$p->id) ?>" 
           onclick="return confirm('Yakin mau kembalikan buku ini?')">
           Kembalikan
        </a>
    </td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>