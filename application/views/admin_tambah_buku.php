<h2>Tambah Buku</h2>

<form action="<?= base_url('index.php/admin/simpan') ?>" method="post">
    <input type="text" name="judul" placeholder="Judul"><br><br>
    <input type="text" name="penulis" placeholder="Penulis"><br><br>
    <input type="text" name="penerbit" placeholder="Penerbit"><br><br>
    <input type="number" name="tahun" placeholder="Tahun"><br><br>
    <input type="number" name="stok" placeholder="Stok"><br><br>

    <button type="submit">Simpan</button>
</form>