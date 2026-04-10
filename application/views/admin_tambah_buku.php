<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
            padding: 20px;
        }

        h2 {
            margin-bottom: 5px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            width: 400px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-size: 13px;
            color: #555;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            outline: none;
        }

        input:focus {
            border-color: #3498db;
        }

        .btn-submit {
            width: 100%;
            padding: 10px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 6px;
            margin-top: 10px;
            cursor: pointer;
        }

        .btn-submit:hover {
            background: #2980b9;
        }
    </style>

</head>

<body>

<div class="card">

    <h2>📚 Tambah Buku</h2>
    <p style="font-size:13px; color:gray;">Masukkan data buku dengan lengkap</p>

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
            <label>📅 Tahun Terbit</label>
            <input type="number" name="tahun" placeholder="Contoh: 2024" required>
        </div>

        <div class="form-group">
            <label>📦 Stok Buku</label>
            <input type="number" name="stok" placeholder="Jumlah stok" required>
        </div>

        <button type="submit" class="btn-submit">💾 Simpan</button>

    </form>

</div>

</body>
</html>