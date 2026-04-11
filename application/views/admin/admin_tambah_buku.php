<form action="<?= site_url('admin/simpan-buku') ?>" method="post" enctype="multipart/form-data">

    <div class="form-group">
        <label>Judul</label>
        <input type="text" name="judul" required>
    </div>

    <div class="form-group">
        <label>Penulis</label>
        <input type="text" name="penulis" required>
    </div>

    <div class="form-group">
        <label>Penerbit</label>
        <input type="text" name="penerbit" required>
    </div>

    <div class="form-group">
        <label>Tahun</label>
        <input type="number" name="tahun" required>
    </div>

    <div class="form-group">
        <label>Stok</label>
        <input type="number" name="stok" required>
    </div>

    <div class="form-group">
        <label>Cover</label>
        <input type="file" name="cover">
    </div>

    <button type="submit" class="btn-submit">Simpan</button>

</form>