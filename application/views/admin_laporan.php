<h2>Laporan Peminjaman</h2>

<a href="<?= base_url('index.php/admin') ?>">← Kembali</a>

<table border="1" cellpadding="10">
<tr>
    <th>Nama</th>
    <th>Buku</th>
    <th>Tanggal Pinjam</th>
    <th>Status</th>
</tr>

<?php foreach($laporan as $l): ?>
<tr>
    <td><?= $l->nama ?></td>
    <td><?= $l->judul ?></td>
    <td><?= $l->tanggal_pinjam ?></td>
    <td><?= $l->status ?></td>
</tr>
<?php endforeach; ?>
</table>