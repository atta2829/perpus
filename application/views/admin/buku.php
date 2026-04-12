<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<?php $this->load->view('admin/core_style'); ?>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "primary-container": "#bfebe2",
                        "on-secondary-container": "#4a5452",
                        "tertiary-dim": "#425941",
                        "on-tertiary-fixed": "#394f38",
                        "primary-dim": "#315a53",
                        "tertiary-container": "#e0fbdc",
                        "background": "#f8faf9",
                        "on-surface": "#2a3434",
                        "inverse-primary": "#d0fdf3",
                        "on-error-container": "#752121",
                        "secondary-container": "#dbe5e2",
                        "on-primary-fixed": "#1c4640",
                        "surface-variant": "#dae5e3",
                        "primary-fixed": "#bfebe2",
                        "inverse-on-surface": "#9b9d9d",
                        "outline-variant": "#a9b4b3",
                        "primary-fixed-dim": "#b2ddd4",
                        "error": "#9f403d",
                        "tertiary-fixed": "#e0fbdc",
                        "on-tertiary": "#e9ffe4",
                        "on-secondary-fixed": "#384140",
                        "inverse-surface": "#0b0f0f",
                        "error-container": "#fe8983",
                        "on-primary": "#dcfff7",
                        "surface-dim": "#cfdddb",
                        "surface-container": "#e9efee",
                        "secondary-dim": "#4b5554",
                        "error-dim": "#4e0309",
                        "on-background": "#2a3434",
                        "on-primary-container": "#305952",
                        "surface": "#f8faf9",
                        "on-surface-variant": "#576160",
                        "on-secondary": "#f1fbf9",
                        "on-secondary-fixed-variant": "#545d5c",
                        "secondary": "#57615f",
                        "on-tertiary-fixed-variant": "#556c53",
                        "secondary-fixed-dim": "#ccd6d4",
                        "tertiary-fixed-dim": "#d2edce",
                        "surface-bright": "#f8faf9",
                        "tertiary": "#4e654d",
                        "on-tertiary-container": "#4b6149",
                        "surface-tint": "#3d665f",
                        "on-primary-fixed-variant": "#3a635c",
                        "surface-container-low": "#f0f4f3",
                        "surface-container-high": "#e1eae9",
                        "on-error": "#fff7f6",
                        "secondary-fixed": "#dbe5e2",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-highest": "#dae5e3",
                        "outline": "#727d7c",
                        "primary": "#3d665f"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "fontFamily": {
                        "headline": ["Manrope"],
                        "body": ["Inter"],
                        "label": ["Inter"]
                    }
                },
            },
        }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>
<body class="bg-surface font-body text-on-surface">
<!-- SideNavBar -->
<aside class="h-screen w-64 flex-col fixed left-0 top-0 bg-[#e1eae9] dark:bg-slate-900 flex flex-col py-8 px-4 z-50">
<div class="mb-10 px-4">
<h1 class="text-xl font-bold text-[#3d665f] dark:text-[#bfebe2] font-headline">Library Admin</h1>
<p class="text-xs font-medium tracking-wide text-secondary/60 font-headline">Modern Archivist</p>
</div>
<nav class="flex-1 space-y-2">
<a class="flex items-center gap-3 px-4 py-3 text-slate-500 dark:text-slate-400 hover:text-[#3d665f] hover:bg-[#f8faf9] dark:hover:bg-slate-800 transition-colors duration-200 rounded-lg group" href="<?= site_url('admin') ?>"   

<span class="font-headline font-medium tracking-wide">Dashboard</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 text-[#3d665f] dark:text-[#bfebe2] font-bold border-r-4 border-[#3d665f] dark:border-[#bfebe2] bg-[#f8faf9]/50 translate-x-1 transition-transform rounded-lg" href="<?= site_url('admin/buku') ?>"

<span class="font-headline tracking-wide">Buku</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 text-slate-500 dark:text-slate-400 hover:text-[#3d665f] hover:bg-[#f8faf9] dark:hover:bg-slate-800 transition-colors duration-200 rounded-lg group" href="<?= site_url('admin/anggota') ?>" 

<span class="font-headline font-medium tracking-wide">Anggota</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 text-slate-500 dark:text-slate-400 hover:text-[#3d665f] hover:bg-[#f8faf9] dark:hover:bg-slate-800 transition-colors duration-200 rounded-lg group" href="<?= site_url('admin/peminjaman') ?>" 
<span class="font-headline font-medium tracking-wide">Transaksi</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 text-slate-500 dark:text-slate-400 hover:text-[#3d665f] hover:bg-[#f8faf9] dark:hover:bg-slate-800 transition-colors duration-200 rounded-lg group" href="<?= site_url('admin/laporan') ?>"

<span class="font-headline font-medium tracking-wide">Laporan</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 text-slate-500 dark:text-slate-400 hover:text-[#3d665f] hover:bg-[#f8faf9] dark:hover:bg-slate-800 transition-colors duration-200 rounded-lg group" href="<?= site_url('admin/history') ?>"  

<span class="font-headline font-medium tracking-wide">History</span>
</a>
</nav>
<div class="mt-auto px-4 pt-4 border-t border-outline-variant/10 flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center text-primary font-bold">
                AD
            </div>
<div>
<p class="text-sm font-bold font-headline">Admin</p>
<p class="text-xs text-secondary">Active Now</p>
</div>
</div>
</aside>
<!-- TopNavBar -->
<header class="fixed top-0 right-0 left-64 h-16 bg-[#f8faf9] dark:bg-slate-950 flex justify-between items-center px-8 z-40">
<div class="flex items-center gap-6 flex-1">
<div class="relative w-full max-w-md">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline" data-icon="search">search</span>
<form action="<?= site_url('admin/buku') ?>" method="get">
    <div class="relative w-full max-w-md">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">search</span>

        <input 
            type="text" 
            name="keyword"
            value="<?= $this->input->get('keyword') ?>"
            placeholder="Search archive..."
            class="w-full pl-10 pr-4 py-2 bg-surface-container rounded-lg border-none focus:ring-2 ring-primary/20 text-sm"
        >
    </div>
</form>
</div>
</div>
<div class="flex items-center gap-4">
<button class="p-2 text-slate-400 hover:opacity-80 transition-opacity">
  <span class="text-sm font-semibold text-primary">Admin</span>
</button>
<button class="p-2 text-slate-400 hover:opacity-80 transition-opacity">
<span class="material-symbols-outlined" data-icon="account_circle">account_circle</span>
</button>
</div>
</header>
<!-- Main Content Canvas -->
<main class="ml-64 pt-16 min-h-screen bg-surface-container-low p-8">
<div class="max-w-7xl mx-auto">
<!-- Page Header -->
<div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
<div>
<h2 class="text-4xl font-extrabold font-headline tracking-tight text-on-surface mb-2">Buku</h2>
<p class="text-secondary font-medium">Manage the catalog of academic and literature assets.</p>
</div>
<div class="flex items-center gap-3">
    <a href="<?= site_url('admin/tambah_buku') ?>"
       class="bg-primary hover:bg-primary-dim text-on-primary px-6 py-3 rounded-full font-bold flex items-center gap-2 shadow-sm transition-all">

        <span class="material-symbols-outlined">add</span>
        Add New Book
    </a>
</div>
</div>
<!-- Stats Bar (Asymmetric Bento Lite) -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant/10">
<p class="text-xs font-bold text-outline-variant uppercase tracking-widest mb-2">Total Collection</p>
<p class="text-3xl font-black font-headline text-primary">
    <?= $total_buku ?>
</p>
</div>
<div class="bg-primary-container p-6 rounded-xl shadow-sm">
  <p class="text-xs font-bold text-outline-variant uppercase tracking-widest mb-2">tersedia</p>
<p class="text-3xl font-black font-headline text-on-primary-container">
    <?= $available ?>
</p>
</div>
<div class="bg-error-container/20 p-6 rounded-xl shadow-sm border border-error-container/30">
  <p class="text-xs font-bold text-outline-variant uppercase tracking-widest mb-2">Terlambat</p>
<p class="text-3xl font-black font-headline text-on-error-container">
    <?= $overdue ?>
</p>
</div>
</div>

<form method="get" action="<?= site_url('admin/buku') ?>">
<div class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden border border-outline-variant/10">

<!-- Filters Bar -->
<div class="p-6 bg-surface-container-low/50 flex flex-wrap items-center justify-between gap-4">

<div class="flex items-center gap-4">

<!-- CATEGORY -->
<div class="flex items-center gap-2 px-4 py-2 bg-surface-container-lowest rounded-lg border border-outline-variant/30">
<span class="text-sm font-medium text-secondary">Category:</span>

<select name="kategori" onchange="this.form.submit()"
class="bg-transparent border-none focus:ring-0 text-sm font-bold text-primary p-0">


<option value="">All Categories</option>

<?php
// ambil kategori unik dari data buku
$kategori_list = array_unique(array_column($buku, 'kategori'));

foreach ($kategori_list as $k):
?>
<option value="<?= $k ?>" 
<?= $this->input->get('kategori') == $k ? 'selected' : '' ?>>
    <?= $k ?>
</option>
<?php endforeach; ?>

</select>
</div>

<!-- STATUS -->
<div class="flex items-center gap-2 px-4 py-2 bg-surface-container-lowest rounded-lg border border-outline-variant/30">
<span class="text-sm font-medium text-secondary">Status:</span>

<select name="status" onchange="this.form.submit()"
class="bg-transparent border-none focus:ring-0 text-sm font-bold text-primary p-0">

<option value="">Any Status</option>

<option value="available" <?= $this->input->get('status') == 'available' ? 'selected' : '' ?>>
    Available
</option>

<option value="habis" <?= $this->input->get('status') == 'habis' ? 'selected' : '' ?>>
    Out of Stock
</option>

</select>
</div>

</div>

<!-- RESULT INFO -->
<div class="text-xs font-bold text-outline uppercase tracking-tighter">
    Showing <?= count($buku) ?> results
</div>

</div>

</div>
</form>
<div class="text-xs font-bold text-outline uppercase tracking-tighter">
                        Showing 1-10 of 12,482 results
                    </div>
</div>
<tbody class="divide-y divide-outline-variant/10">
<?php foreach ($buku as $b): ?>
<tr class="hover:bg-surface-container-low transition-all duration-200 group">

<!-- ID -->
<td class="px-6 py-4 text-sm font-headline font-bold text-secondary">
    BK-<?= str_pad($b->id, 4, '0', STR_PAD_LEFT) ?>
</td>

<!-- JUDUL -->
<td class="px-6 py-4">
    <div class="flex flex-col">
        <span class="text-sm font-bold text-on-surface group-hover:text-primary transition-colors">
            <?= $b->judul ?>
        </span>
        <span class="text-xs text-outline mt-1">
            Tahun: <?= $b->tahun ?>
        </span>
    </div>
</td>

<!-- PENERBIT -->
<td class="px-6 py-4 text-sm text-secondary">
    <?= $b->penerbit ?>
</td>

<!-- KATEGORI -->
<td class="px-6 py-4">
    <span class="px-3 py-1 bg-surface-container text-on-surface-variant rounded-md text-xs font-bold uppercase tracking-wider">
        <?= $b->kategori ?>
    </span>
</td>

<!-- STATUS -->
<td class="px-6 py-4">
<?php if ($b->stok > 0): ?>
    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-tertiary-container text-on-tertiary-container">
        <span class="w-2 h-2 rounded-full bg-tertiary"></span>
        Available
    </span>
<?php else: ?>
    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-error-container/20 text-error">
        <span class="w-2 h-2 rounded-full bg-error"></span>
        Out of Stock
    </span>
<?php endif; ?>
</td>

<!-- ACTION -->
<td class="px-6 py-4">
    <div class="flex justify-end gap-2">

        <a href="<?= site_url('admin/edit_buku/'.$b->id) ?>"
        class="px-3 py-1 text-xs font-bold rounded-lg bg-primary text-white hover:opacity-90 transition">
            Edit
        </a>

        <a href="<?= site_url('admin/hapus_buku/'.$b->id) ?>"
        onclick="return confirm('Yakin hapus data ini?')"
        class="px-3 py-1 text-xs font-bold rounded-lg bg-red-500 text-white hover:opacity-90 transition">
            Hapus
        </a>

    </div>
</td>

</tr>
<?php endforeach; ?>
</tbody>
<!-- Floating Action Utility (Asymmetric Secondary) -->
<div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6">
<div class="col-span-1 md:col-span-2 bg-[#bfebe2]/30 p-8 rounded-3xl relative overflow-hidden group">
<div class="relative z-10">
<h3 class="text-2xl font-black font-headline text-primary mb-4">Export Records</h3>
<p class="text-secondary-dim font-medium max-w-sm mb-6">Generate full catalog reports in PDF or CSV format for physical auditing or digital backup.</p>
<div class="flex gap-4">
<button class="bg-primary text-on-primary px-5 py-2 rounded-full text-sm font-bold shadow-sm hover:scale-105 transition-transform">Download CSV</button>
<button class="border border-primary text-primary px-5 py-2 rounded-full text-sm font-bold hover:bg-primary/5 transition-colors">Print Layout</button>
</div>
</div>
<!-- Decorative element -->
<span class="material-symbols-outlined absolute -right-8 -bottom-8 text-primary/10 text-[160px] pointer-events-none group-hover:scale-110 transition-transform duration-500" data-icon="auto_stories">auto_stories</span>
</div>
<div class="bg-surface-container-high p-8 rounded-3xl flex flex-col justify-center">
<h3 class="text-lg font-bold font-headline text-on-surface mb-2">Inventory Check</h3>
<p class="text-sm text-secondary-dim mb-6">Last global sync: Today, 04:20 AM</p>
<button class="w-full py-3 bg-on-surface text-surface rounded-xl font-bold flex items-center justify-center gap-2 hover:opacity-90 transition-opacity">
<span class="material-symbols-outlined" data-icon="sync">sync</span>
                        Force Sync Now
                    </button>
</div>
</div>
</div>
</main>
</body></html>