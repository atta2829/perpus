<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Tambah Buku</title>
<?php $this->load->view('admin/core_style'); ?>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;800&family=Inter:wght@400;500&display=swap" rel="stylesheet">

<style>
body { font-family: 'Inter', sans-serif; }
</style>
</head>

<body class="bg-[#f8faf9]">

<div class="flex">

<!-- SIDEBAR (SAMA) -->
<aside class="h-screen w-64 fixed bg-[#e1eae9] p-6">
    <h1 class="text-xl font-bold text-[#3d665f] mb-6">Library Admin</h1>

    <nav class="space-y-2">
        <a href="<?= site_url('admin') ?>" class="block px-4 py-2 rounded hover:bg-white">Dashboard</a>
        <a href="<?= site_url('admin/buku') ?>" class="block px-4 py-2 rounded bg-white font-bold">Buku</a>
        <a href="<?= site_url('admin/anggota') ?>" class="block px-4 py-2 rounded hover:bg-white">Anggota</a>
        <a href="<?= site_url('admin/transaksi') ?>" class="block px-4 py-2 rounded hover:bg-white">Transaksi</a>
        <a href="<?= site_url('admin/laporan') ?>" class="block px-4 py-2 rounded hover:bg-white">Laporan</a>
        <a href="<?= site_url('admin/history') ?>" class="block px-4 py-2 rounded hover:bg-white">History</a>
    </nav>
</aside>

<!-- CONTENT -->
<main class="ml-64 w-full p-8">

    <!-- HEADER -->
    <div class="mb-8">
        <h2 class="text-3xl font-extrabold text-[#2a3434]">Tambah Buku</h2>
        <p class="text-gray-500">Tambahkan koleksi baru ke dalam sistem perpustakaan</p>
    </div>

    <!-- CARD FORM -->
    <div class="max-w-2xl bg-white rounded-2xl shadow-sm p-8">

        <form action="<?= site_url('admin/simpan') ?>" method="post" class="space-y-5">

            <div>
                <label class="text-sm font-semibold text-gray-600">Judul Buku</label>
                <input type="text" name="judul"
                class="w-full mt-1 p-3 rounded-lg border border-gray-200 focus:ring-2 focus:ring-[#3d665f]/30 outline-none">
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-600">Penulis</label>
                <input type="text" name="penulis"
                class="w-full mt-1 p-3 rounded-lg border border-gray-200 focus:ring-2 focus:ring-[#3d665f]/30 outline-none">
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-600">Penerbit</label>
                <input type="text" name="penerbit"
                class="w-full mt-1 p-3 rounded-lg border border-gray-200 focus:ring-2 focus:ring-[#3d665f]/30 outline-none">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-sm font-semibold text-gray-600">Tahun</label>
                    <input type="number" name="tahun"
                    class="w-full mt-1 p-3 rounded-lg border border-gray-200 focus:ring-2 focus:ring-[#3d665f]/30 outline-none">
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-600">Stok</label>
                    <input type="number" name="stok"
                    class="w-full mt-1 p-3 rounded-lg border border-gray-200 focus:ring-2 focus:ring-[#3d665f]/30 outline-none">
                </div>
            </div>

            <!-- BUTTON -->
            <div class="flex gap-3 pt-4">
                <button type="submit"
                class="bg-[#3d665f] text-white px-6 py-3 rounded-xl font-bold hover:bg-[#2f4f4a] transition">
                    Simpan Buku
                </button>

                <a href="<?= site_url('admin/buku') ?>"
                class="px-6 py-3 rounded-xl border text-gray-600 hover:bg-gray-100">
                    Batal
                </a>
            </div>

        </form>

    </div>

</main>

</div>

</body>
</html>