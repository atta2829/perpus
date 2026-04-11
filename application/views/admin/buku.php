<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>The Celadon Archive | Library Catalog</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&amp;family=Manrope:wght@600;700;800&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
  
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              "colors": {
                      "surface-container-low": "#f0f4f3",
                      "on-primary-fixed": "#1c4640",
                      "secondary-container": "#dbe5e2",
                      "primary": "#3d665f",
                      "error": "#9f403d",
                      "on-primary-container": "#305952",
                      "inverse-on-surface": "#9b9d9d",
                      "surface": "#f8faf9",
                      "surface-container-lowest": "#ffffff",
                      "on-tertiary-fixed": "#394f38",
                      "on-surface-variant": "#576160",
                      "error-container": "#fe8983",
                      "tertiary": "#4e654d",
                      "on-tertiary-fixed-variant": "#556c53",
                      "on-secondary-container": "#4a5452",
                      "surface-bright": "#f8faf9",
                      "on-error-container": "#752121",
                      "primary-fixed": "#bfebe2",
                      "secondary-fixed-dim": "#ccd6d4",
                      "tertiary-container": "#e0fbdc",
                      "on-tertiary-container": "#4b6149",
                      "background": "#f8faf9",
                      "inverse-primary": "#d0fdf3",
                      "surface-dim": "#cfdddb",
                      "on-secondary-fixed-variant": "#545d5c",
                      "primary-fixed-dim": "#b2ddd4",
                      "on-secondary-fixed": "#384140",
                      "primary-dim": "#315a53",
                      "surface-container-highest": "#dae5e3",
                      "on-background": "#2a3434",
                      "primary-container": "#bfebe2",
                      "error-dim": "#4e0309",
                      "tertiary-fixed-dim": "#d2edce",
                      "surface-container": "#e9efee",
                      "on-surface": "#2a3434",
                      "tertiary-fixed": "#e0fbdc",
                      "on-tertiary": "#e9ffe4",
                      "on-primary": "#dcfff7",
                      "secondary-fixed": "#dbe5e2",
                      "outline-variant": "#a9b4b3",
                      "outline": "#727d7c",
                      "surface-variant": "#dae5e3",
                      "inverse-surface": "#0b0f0f",
                      "secondary-dim": "#4b5554",
                      "secondary": "#57615f",
                      "on-error": "#fff7f6",
                      "surface-container-high": "#e1eae9",
                      "on-secondary": "#f1fbf9",
                      "surface-tint": "#3d665f",
                      "tertiary-dim": "#425941",
                      "on-primary-fixed-variant": "#3a635c"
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
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3 { font-family: 'Manrope', sans-serif; }
        .glass-effect { backdrop-filter: blur(20px); }
        .custom-scrollbar::-webkit-scrollbar { height: 0px; width: 0px; }
    </style>
</head>
<body class="bg-surface text-on-surface">
<!-- TopNavBar -->
<header class="fixed top-0 w-full z-50 bg-[#f8faf9]/80 dark:bg-slate-900/80 backdrop-blur-xl flex justify-between items-center px-8 py-4 w-full max-w-full">
<div class="flex items-center gap-4">
<span class="text-2xl font-bold text-[#3d665f] dark:text-[#bfebe2] font-['Manrope'] tracking-tight">The Celadon Archive</span>
</div>
<div class="hidden md:flex flex-1 max-w-xl mx-12">
<div class="relative w-full group">
<span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline group-focus-within:text-primary transition-colors">search</span>
<input class="w-full bg-surface-container-highest border-none rounded-full py-2.5 pl-12 pr-4 focus:ring-2 focus:ring-primary/20 text-body-lg" placeholder="Search the digital stacks..." type="text"/>
</div>
</div>
<div class="flex items-center gap-4">
</div>
</header>
<div class="flex pt-20">
<!-- SideNavBar -->
<aside class="h-screen w-64 fixed left-0 top-0 pt-20 bg-[#e1eae9] dark:bg-slate-800/50 flex flex-col gap-2 h-full py-6">
<div class="px-6 py-4 mb-4">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center">
<span class="material-symbols-outlined text-on-primary">account_balance</span>
</div>
<div>
<p class="font-headline text-primary font-bold text-sm">Collections</p>
<p class="text-xs text-on-surface-variant font-label">Digital Curator</p>
</div>
</div>
</div>
<nav class="flex-1 flex flex-col gap-1">

<a href="<?= site_url('admin/buku') ?>" 
class="<?= $this->uri->segment(2) == 'buku' ? 'bg-[#bfebe2] dark:bg-[#3d665f] text-[#3d665f] dark:text-[#bfebe2]' : 'text-[#3d665f]/70 dark:text-slate-400' ?> 
rounded-r-full font-bold ml-0 mr-4 py-3 pl-6 flex items-center gap-4 transition-all hover:translate-x-1">
<span class="material-symbols-outlined">menu_book</span>
<span>Buku</span>
</a>

<a href="<?= site_url('admin/dashboard') ?>" 
class="<?= $this->uri->segment(2) == 'dashboard' ? 'bg-[#bfebe2] text-[#3d665f]' : 'text-[#3d665f]/70' ?> 
py-3 pl-6 flex items-center gap-4 hover:translate-x-1">
<span class="material-symbols-outlined">dashboard</span>
<span>Dashboard</span>
</a>

<a href="<?= site_url('admin/laporan') ?>" 
class="py-3 pl-6 flex items-center gap-4 hover:translate-x-1">
<span class="material-symbols-outlined">history</span>
<span>Laporan</span>
</a>

<a href="<?= site_url('admin/peminjaman') ?>" 
class="py-3 pl-6 flex items-center gap-4 hover:translate-x-1">
<span class="material-symbols-outlined">inventory_2</span>
<span>Peminjaman</span>
</a>

</nav>
<div class="px-4 mt-auto mb-6">
<button class="w-full py-3 bg-gradient-to-r from-primary to-primary-dim text-on-primary rounded-full font-bold shadow-lg shadow-primary/10 hover:shadow-primary/20 transition-all flex items-center justify-center gap-2">
<span>Request Entry</span>
</button>
</div>
<div class="border-t border-outline-variant/10 pt-4 flex flex-col gap-1">
<a class="text-[#3d665f]/70 dark:text-slate-400 py-3 pl-6 hover:translate-x-1 transition-transform flex items-center gap-4" href="#">
<span class="material-symbols-outlined">help_outline</span>
<span class="font-label text-md">Support</span>
</a>
<a class="text-[#3d665f]/70 dark:text-slate-400 py-3 pl-6 hover:translate-x-1 transition-transform flex items-center gap-4" href="#">
<span class="material-symbols-outlined">logout</span>
<span class="font-label text-md">Sign Out</span>
</a>
</div>
</aside>
<!-- Main Content Canvas -->
<main class="ml-64 flex-1 min-h-screen bg-surface-container-low px-10 py-8">
<!-- Header Section -->
<div class="flex justify-between items-end mb-10">
<div>
<h1 class="text-5xl font-extrabold text-on-surface tracking-tighter mb-2">Lemari Buku</h1>
<p class="text-on-surface-variant font-label flex items-center gap-2">
<span class="bg-primary-fixed text-on-primary-fixed px-3 py-1 rounded-full font-bold text-xs">1,284 BOOKS</span>
<span>
Jumlah total item yang dikurasi dalam arsip</span>
</p>
</div>
</div>
</section>
<!-- Bento Grid of Books -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
<?php foreach($buku as $b): ?>
<div class="group bg-surface-container-lowest rounded-xl p-4 transition-all hover:translate-y-[-4px] ring-1 ring-outline-variant/10 cursor-pointer"
     onclick="openModal('<?= $b->id ?>','<?= $b->judul ?>','<?= $b->penulis ?>','Deskripsi belum tersedia')">

    <div class="relative mb-4 overflow-hidden rounded-lg aspect-[3/4]">
     <img src="<?= base_url('assets/upload/img/'.$b->cover) ?>">
             class="w-full h-full object-cover">
    </div>

    <div class="flex justify-between items-start mb-1">
        <span class="bg-tertiary-container px-3 py-1 rounded-full text-[10px] font-bold uppercase">
            <?= $b->stok > 0 ? 'Tersedia' : 'Habis' ?>
        </span>
    </div>

    <h3 class="font-headline text-lg font-bold"><?= $b->judul ?></h3>
    <p class="text-sm text-gray-500"><?= $b->penulis ?></p>

</div>
<?php endforeach; ?>
<!-- Contextual FAB -->
<button class="fixed bottom-8 right-8 w-16 h-16 rounded-full bg-primary text-on-primary shadow-2xl flex items-center justify-center hover:scale-110 transition-transform z-50">
<a href="<?= site_url('admin/tambah-buku') ?>" class="text-3  xl center">
    +
</a>
</button>
</main>
</div>
</body></html>