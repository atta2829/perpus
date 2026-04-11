<!DOCTYPE html>
<html>
<head>
    <title>Peminjaman</title>
    <?php include('core_style.php'); ?>

<style>
body {
    background: #f1f3f6;
    font-family: 'Segoe UI', sans-serif;
}

/* SIDEBAR */
.sidebar {
    width: 230px;
    height: 100vh;
    position: fixed;
    background: #5ac8a8;
    padding: 20px;
    color: white;
}

.sidebar h2 {
    margin-bottom: 20px;
}

.sidebar a {
    display: block;
    padding: 10px;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    transition: 0.2s;
}

.sidebar a:hover {
    background: rgba(255,255,255,0.2);
}

/* CONTENT */
.content {
    margin-left: 250px;
    padding: 20px;
}

/* HEADER */
.topbar {
    display: flex;
    justify-content: space-between;
    margin-bottom: 15px;
}

.search-box {
    padding: 8px;
    border-radius: 6px;
    border: 1px solid #ccc;
    width: 200px;
}

/* BUTTON */
.btn-tambah {
    padding: 8px 12px;
    background: #16a085;
    color: white;
    border-radius: 6px;
    cursor: pointer;
}

/* TABLE */
.table-box {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: #5ac8a8;
    color: white;
    padding: 12px;
}

td {
    padding: 10px;
    text-align: center;
}

tr:nth-child(even) {
    background: #f9f9f9;
}

/* STATUS */
.badge {
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
}

.badge-pinjam {
    background: orange;
    color: white;
}

.badge-kembali {
    background: green;
    color: white;
}

.badge-terlambat {
    background: red;
    color: white;
}

/* AKSI */
.action a {
    margin: 0 5px;
    text-decoration: none;
    font-size: 18px;
}

/* RIGHT SIDEBAR */
.right-sidebar {
    position: fixed;
    top: 0;
    right: -350px;
    width: 320px;
    height: 100vh;
    background: white;
    padding: 20px;
    box-shadow: -2px 0 10px rgba(0,0,0,0.2);
    transition: 0.3s;
}

.right-sidebar.active {
    right: 0;
}

.overlay {
    position: fixed;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.4);
    display: none;
}

.overlay.active {
    display: block;
}
</style>
</head>

<body>

<div class="sidebar">
    <h2>📚 Admin</h2>
    <a href="<?= base_url('index.php/admin') ?>">🏠 Dashboard</a>
    <a href="<?= base_url('index.php/admin/anggota') ?>">👥 Anggota</a>
    <a href="<?= base_url('index.php/admin/peminjaman') ?>">📖 Peminjaman</a>
    <a href="<?= base_url('index.php/admin/laporan') ?>">📊 Laporan</a>
    <hr>
    <a href="<?= base_url('index.php/auth/logout') ?>">🚪 Logout</a>
</div>

<div class="content">

    <div class="topbar">
        <input type="text" id="search" class="search-box" placeholder="🔍 Cari...">
        <div class="btn-tambah" onclick="openSidebar()">+ Peminjaman</div>
    </div>

    <div class="table-box">
        <table id="tableData">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Kembali</th>
                    <th>Denda</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
            <?php foreach($peminjaman as $p): ?>
                <tr>
                    <td><?= $p->nama ?></td>
                    <td><?= $p->judul ?></td>
                    <td><?= $p->tanggal_pinjam ?></td>
                    <td><?= $p->tanggal_jatuh_tempo ?></td>
                    <td><?= $p->tanggal_kembali ? $p->tanggal_kembali : '-' ?></td>

                    <td>
                        <?= $p->denda > 0 ? "<span style='color:red;'>Rp ".number_format($p->denda)."</span>" : '-' ?>
                    </td>

                    <td>
                        <?php 
                        $today = date('Y-m-d');
                        if ($p->status == 'dipinjam' && $today > $p->tanggal_jatuh_tempo) {
                            echo "<span class='badge badge-terlambat'>Terlambat</span>";
                        } elseif ($p->status == 'dipinjam') {
                            echo "<span class='badge badge-pinjam'>Dipinjam</span>";
                        } else {
                            echo "<span class='badge badge-kembali'>Kembali</span>";
                        }
                        ?>
                    </td>

                    <td class="action">
                        <?php if($p->status == 'dipinjam'): ?>
                            <a href="<?= site_url('admin/kembali/'.$p->id) ?>">✔</a>
                        <?php endif; ?>
                        <a href="<?= site_url('admin/hapus/'.$p->id) ?>">🗑</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

<!-- RIGHT SIDEBAR -->
<div id="rightSidebar" class="right-sidebar">
    <h3>Tambah Peminjaman</h3>

    <form action="<?= base_url('index.php/admin/simpan_peminjaman') ?>" method="post">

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

        <label>Tanggal Pinjam</label>
        <input type="date" name="tanggal_pinjam" value="<?= date('Y-m-d') ?>">

        <label>Jatuh Tempo</label>
        <input type="date" name="tanggal_jatuh_tempo">

        <button type="submit" class="btn-tambah">Simpan</button>
    </form>
</div>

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

/* LIVE SEARCH */
document.getElementById("search").addEventListener("keyup", function() {
    let value = this.value.toLowerCase();
    let rows = document.querySelectorAll("#tableData tbody tr");

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(value) ? "" : "none";
    });
});
</script>

</body>
</html>