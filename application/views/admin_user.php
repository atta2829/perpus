<h2>Data User</h2>

<a href="<?= base_url('index.php/admin') ?>">← Kembali</a>

<table border="1" cellpadding="10">
<tr>
    <th>Nama</th>
    <th>Username</th>
    <th>Role</th>
</tr>

<?php foreach($user as $u): ?>
<tr>
    <td><?= $u->nama ?></td>
    <td><?= $u->username ?></td>
    <td><?= $u->role ?></td>
</tr>
<?php endforeach; ?>
</table>