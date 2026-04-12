<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
  <?php $this->load->view('admin/core_style'); ?>
    
</head>

<body>

<div class="container">

<div class="sidebar">
    <h2>Admin</h2>
    <a href="<?= base_url('index.php/admin') ?>">Dashboard</a>
    <a href="<?= base_url('index.php/admin/peminjaman') ?>">Peminjaman</a>
    <a href="<?= base_url('index.php/admin/laporan') ?>">Laporan</a>
   <a href="<?= base_url('index.php/admin/anggota') ?>">Anggota</a>
</div>

<div class="content">

    <div class="max-w-2xl mx-auto bg-surface-container-lowest p-8 rounded-2xl shadow-sm border border-outline-variant/10">

        <!-- Header -->
        <div class="mb-6">
            <h2 class="text-2xl font-black font-headline text-on-surface mb-1">Edit Buku</h2>
            <p class="text-sm text-secondary">Perbarui informasi buku dengan rapi, jangan asal isi 🙃</p>
        </div>

        <!-- Form -->
        <form action="<?= site_url('admin/update_buku') ?>" method="post" class="space-y-5">

            <input type="hidden" name="id" value="<?= $buku->id ?>">

            <!-- Judul -->
            <div>
                <label class="text-sm font-semibold text-secondary">Judul Buku</label>
                <input type="text" name="judul" value="<?= $buku->judul ?>"
                    class="w-full mt-1 px-4 py-2 rounded-lg bg-surface border border-outline-variant focus:ring-2 ring-primary/30 focus:outline-none">
            </div>

            <!-- Penulis -->
            <div>
                <label class="text-sm font-semibold text-secondary">Penulis</label>
                <input type="text" name="penulis" value="<?= $buku->penulis ?>"
                    class="w-full mt-1 px-4 py-2 rounded-lg bg-surface border border-outline-variant focus:ring-2 ring-primary/30 focus:outline-none">
            </div>

            <!-- Penerbit -->
            <div>
                <label class="text-sm font-semibold text-secondary">Penerbit</label>
                <input type="text" name="penerbit" value="<?= $buku->penerbit ?>"
                    class="w-full mt-1 px-4 py-2 rounded-lg bg-surface border border-outline-variant focus:ring-2 ring-primary/30 focus:outline-none">
            </div>

            <!-- Tahun -->
            <div>
                <label class="text-sm font-semibold text-secondary">Tahun</label>
                <input type="number" name="tahun" value="<?= $buku->tahun ?>"
                    class="w-full mt-1 px-4 py-2 rounded-lg bg-surface border border-outline-variant focus:ring-2 ring-primary/30 focus:outline-none">
            </div>

            <!-- Stok -->
            <div>
                <label class="text-sm font-semibold text-secondary">Stok</label>
                <input type="number" name="stok" value="<?= $buku->stok ?>"
                    class="w-full mt-1 px-4 py-2 rounded-lg bg-surface border border-outline-variant focus:ring-2 ring-primary/30 focus:outline-none">
            </div>

            <!-- Action -->
            <div class="flex justify-end gap-3 pt-4">
                <a href="<?= site_url('admin/buku') ?>"
                   class="px-5 py-2 rounded-lg border border-outline text-secondary hover:bg-surface-container transition">
                   Batal
                </a>

                <button type="submit"
                    class="px-6 py-2 bg-primary text-on-primary rounded-lg font-bold hover:bg-primary-dim transition">
                    Update Buku
                </button>
            </div>

        </form>
    </div>

</div>

</div>

</body>
</html>