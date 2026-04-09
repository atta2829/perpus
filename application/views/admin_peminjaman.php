<h2>Data Peminjaman</h2>

<table border="1">
<tr>
    <th>Nama</th>
    <th>Buku</th>
    <th>Tanggal</th>
    <th>Status</th>
</tr>

<?php foreach($pinjam as $p): ?>
<tr>
    <td><?= $p->nama ?></td>
    <td><?= $p->judul ?></td>
    <td><?= $p->tanggal_pinjam ?></td>
    <td><?= $p->status ?></td>
</tr>
<?php endforeach; ?>
</table>