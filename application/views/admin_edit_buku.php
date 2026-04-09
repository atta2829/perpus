<h2>Edit Buku</h2>

<form action="<?= base_url('index.php/admin/update') ?>" method="post">
    <input type="hidden" name="id" value="<?= $buku->id ?>">

    <input type="text" name="judul" value="<?= $buku->judul ?>"><br><br>
    <input type="text" name="penulis" value="<?= $buku->penulis ?>"><br><br>
    <input type="text" name="penerbit" value="<?= $buku->penerbit ?>"><br><br>
    <input type="number" name="tahun" value="<?= $buku->tahun ?>"><br><br>
    <input type="number" name="stok" value="<?= $buku->stok ?>"><br><br>

    <button type="submit">Update</button>
</form>