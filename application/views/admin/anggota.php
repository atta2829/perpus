<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Archivist System - Anggota Management</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&amp;family=Inter:wght@400;500;600&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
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
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .font-headline { font-family: 'Manrope', sans-serif; }
    </style>
</head>
<body class="bg-background text-on-surface antialiased">
<!-- SideNavBar -->
<aside class="h-screen w-64 flex-col fixed left-0 top-0 bg-[#e1eae9] border-r-0 flex flex-col py-8 px-4 z-50">
<div class="mb-10 px-2">
<div class="text-xl font-bold text-[#3d665f] font-headline tracking-tight">Library Admin</div>
<div class="text-xs font-medium text-secondary opacity-70 uppercase tracking-widest mt-1">Modern Archivist</div>
</div>
<nav class="flex-1 space-y-1">
<a class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors duration-200 text-slate-500 hover:text-[#3d665f] hover:bg-[#f8faf9] "href="<?= site_url('admin') ?>"   

<span class="font-headline font-medium tracking-wide">Dashboard</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors duration-200 text-slate-500 hover:text-[#3d665f] hover:bg-[#f8faf9] "href="<?= site_url('admin/buku') ?>"

<span class="font-headline font-medium tracking-wide">Buku</span>
</a>
<!-- Active Tab: Anggota -->
<a class="flex items-center gap-3 px-4 py-3 rounded-xl transition-transform translate-x-1 text-[#3d665f] font-bold border-r-4 border-[#3d665f] bg-[#f8faf9]/50 "href="<?= site_url('admin/anggota') ?>"

<span class="font-headline font-bold tracking-wide">Anggota</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors duration-200 text-slate-500 hover:text-[#3d665f] hover:bg-[#f8faf9] "href="<?= site_url('admin/transaksi') ?>"

<span class="font-headline font-medium tracking-wide">Transaksi</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors duration-200 text-slate-500 hover:text-[#3d665f] hover:bg-[#f8faf9] "href="<?= site_url('admin/laporan') ?>"

<span class="font-headline font-medium tracking-wide">Laporan</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors duration-200 text-slate-500 hover:text-[#3d665f] hover:bg-[#f8faf9] "href="<?= site_url('admin/history') ?>" >

<span class="font-headline font-medium tracking-wide">History</span>
</a>
</nav>
<div class="mt-auto p-2 flex items-center gap-3 bg-surface-container-low rounded-2xl">
<div class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center text-primary">
<span class="material-symbols-outlined" data-icon="person">person</span>
</div>
<div class="overflow-hidden">
<p class="text-sm font-bold truncate">Admin Avatar</p>
<p class="text-[10px] text-on-surface-variant uppercase tracking-wider">Super Admin</p>
</div>
</div>
</aside>
<!-- Main Content Shell -->
<div class="ml-64 min-h-screen">
<!-- TopNavBar -->
<header class="flex justify-between items-center h-16 px-8 sticky top-0 z-40 bg-[#f8faf9] bg-opacity-80 backdrop-blur-md">
<div class="flex items-center gap-6">
<span class="text-lg font-black tracking-tight text-[#3d665f] font-headline">Archivist System</span>
<div class="relative group">
<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-outline">
<span class="material-symbols-outlined text-sm" data-icon="search">search</span>
</div>
<input class="bg-surface-container-high border-none rounded-full py-2 pl-10 pr-4 text-sm w-64 focus:ring-2 ring-[#3d665f]/20 transition-all outline-none" placeholder="Search members..." type="text"/>
</div>
</div>
<div class="flex items-center gap-4">
<button class="p-2 text-slate-400 hover:opacity-80 transition-opacity">
</button>
<button class="p-2 text-slate-400 hover:opacity-80 transition-opacity">
</button>
<button class="p-2 text-slate-400 hover:opacity-80 transition-opacity">
<span class="material-symbols-outlined" data-icon="account_circle">account_circle</span>
</button>
</div>
</header>
<!-- Canvas -->
<main class="p-8">
<div class="flex justify-between items-end mb-10">
<div>
<h1 class="text-4xl font-extrabold text-on-surface font-headline tracking-tight">Anggota</h1>
<p class="text-on-surface-variant mt-1">Manage library memberships and patron details.</p>
</div>
<button class="bg-gradient-to-r from-primary to-primary-dim text-on-primary px-6 py-3 rounded-full flex items-center gap-2 font-semibold shadow-lg shadow-primary/10 hover:opacity-90 transition-all">
<span class="material-symbols-outlined" data-icon="person_add">person_add</span>
<span>Add Member</span>
</button>
</div>
<!-- Bento Layout Stats -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
<div class="bg-surface-container-low p-6 rounded-xl border-l-4 border-primary">
<p class="text-xs font-bold uppercase tracking-widest text-on-surface-variant mb-1">Total Members</p>
<p class="text-3xl font-black font-headline text-primary">1,284</p>
</div>
<div class="bg-surface-container-low p-6 rounded-xl">
<p class="text-xs font-bold uppercase tracking-widest text-on-surface-variant mb-1">Active Now</p>
<p class="text-3xl font-black font-headline text-secondary">842</p>
</div>
<div class="bg-surface-container-low p-6 rounded-xl">
<p class="text-xs font-bold uppercase tracking-widest text-on-surface-variant mb-1">New this Month</p>
<p class="text-3xl font-black font-headline text-tertiary">48</p>
</div>
<div class="bg-error-container/10 p-6 rounded-xl">
<p class="text-xs font-bold uppercase tracking-widest text-error mb-1">Expired Licenses</p>
<p class="text-3xl font-black font-headline text-error">12</p>
</div>
</div>
<!-- Modern Table Section -->
<div class="bg-surface-container-lowest rounded-xl p-2">
<div class="overflow-x-auto">
<table class="w-full text-left border-separate border-spacing-y-2">
<thead>
<tr class="text-on-surface-variant">
<th class="px-6 py-4 font-bold text-xs uppercase tracking-widest">Name</th>
<th class="px-6 py-4 font-bold text-xs uppercase tracking-widest">Membership ID</th>
<th class="px-6 py-4 font-bold text-xs uppercase tracking-widest">Email</th>
<th class="px-6 py-4 font-bold text-xs uppercase tracking-widest">Status</th>
<th class="px-6 py-4 font-bold text-xs uppercase tracking-widest text-right">Actions</th>
</tr>
</thead>
<tbody class="text-sm">
<!-- Row 1 -->
<tr class="bg-surface hover:bg-surface-container transition-colors group">
<td class="px-6 py-5 rounded-l-xl">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-primary-container/30 flex items-center justify-center text-primary font-bold">EA</div>
<div>
<p class="font-bold text-on-surface">Eleanor Abbott</p>
<p class="text-[10px] text-on-surface-variant">Joined Oct 2023</p>
</div>
</div>
</td>
<td class="px-6 py-5">
<code class="bg-surface-container-high px-2 py-1 rounded text-xs font-headline font-bold text-secondary">LIB-9012-X</code>
</td>
<td class="px-6 py-5 text-on-surface-variant">e.abbott@archivists.org</td>
<td class="px-6 py-5">
<span class="px-3 py-1 bg-tertiary-container text-on-tertiary-container rounded-full text-[10px] font-bold uppercase tracking-wider">Active</span>
</td>
<td class="px-6 py-5 text-right rounded-r-xl">
<button class="p-2 hover:bg-surface-container-highest rounded-full transition-colors text-outline">
<span class="material-symbols-outlined text-lg" data-icon="more_vert">more_vert</span>
</button>
</td>
</tr>
<!-- Row 2 -->
<tr class="bg-surface hover:bg-surface-container transition-colors group">
<td class="px-6 py-5 rounded-l-xl">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-secondary-container/30 flex items-center justify-center text-secondary font-bold">JC</div>
<div>
<p class="font-bold text-on-surface">Julian Casablancas</p>
<p class="text-[10px] text-on-surface-variant">Joined Jan 2024</p>
</div>
</div>
</td>
<td class="px-6 py-5">
<code class="bg-surface-container-high px-2 py-1 rounded text-xs font-headline font-bold text-secondary">LIB-4432-Z</code>
</td>
<td class="px-6 py-5 text-on-surface-variant">jules@strokes.com</td>
<td class="px-6 py-5">
<span class="px-3 py-1 bg-tertiary-container text-on-tertiary-container rounded-full text-[10px] font-bold uppercase tracking-wider">Active</span>
</td>
<td class="px-6 py-5 text-right rounded-r-xl">
<button class="p-2 hover:bg-surface-container-highest rounded-full transition-colors text-outline">
<span class="material-symbols-outlined text-lg" data-icon="more_vert">more_vert</span>
</button>
</td>
</tr>
<!-- Row 3 -->
<tr class="bg-surface hover:bg-surface-container transition-colors group">
<td class="px-6 py-5 rounded-l-xl">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-surface-container-highest flex items-center justify-center text-on-surface-variant font-bold">MK</div>
<div>
<p class="font-bold text-on-surface">Maya Kuratomi</p>
<p class="text-[10px] text-on-surface-variant">Joined Aug 2022</p>
</div>
</div>
</td>
<td class="px-6 py-5">
<code class="bg-surface-container-high px-2 py-1 rounded text-xs font-headline font-bold text-secondary">LIB-1004-A</code>
</td>
<td class="px-6 py-5 text-on-surface-variant">m.kura@university.edu</td>
<td class="px-6 py-5">
<span class="px-3 py-1 bg-error-container text-on-error-container rounded-full text-[10px] font-bold uppercase tracking-wider">Suspended</span>
</td>
<td class="px-6 py-5 text-right rounded-r-xl">
<button class="p-2 hover:bg-surface-container-highest rounded-full transition-colors text-outline">
<span class="material-symbols-outlined text-lg" data-icon="more_vert">more_vert</span>
</button>
</td>
</tr>
<!-- Row 4 -->
<tr class="bg-surface hover:bg-surface-container transition-colors group">
<td class="px-6 py-5 rounded-l-xl">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-primary-container/30 flex items-center justify-center text-primary font-bold">RW</div>
<div>
<p class="font-bold text-on-surface">Rowan Whitethorn</p>
<p class="text-[10px] text-on-surface-variant">Joined Mar 2024</p>
</div>
</div>
</td>
<td class="px-6 py-5">
<code class="bg-surface-container-high px-2 py-1 rounded text-xs font-headline font-bold text-secondary">LIB-2299-W</code>
</td>
<td class="px-6 py-5 text-on-surface-variant">rowan@archive.net</td>
<td class="px-6 py-5">
<span class="px-3 py-1 bg-secondary-container text-on-secondary-container rounded-full text-[10px] font-bold uppercase tracking-wider">Pending</span>
</td>
<td class="px-6 py-5 text-right rounded-r-xl">
<button class="p-2 hover:bg-surface-container-highest rounded-full transition-colors text-outline">
<span class="material-symbols-outlined text-lg" data-icon="more_vert">more_vert</span>
</button>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Table Footer -->
<div class="flex justify-between items-center px-6 py-4 border-t border-surface-container-high mt-2">
<p class="text-xs text-on-surface-variant font-medium">Showing 4 of 1,284 members</p>
<div class="flex gap-2">
<button class="p-2 rounded-lg bg-surface-container-low text-on-surface-variant hover:bg-surface-container-high transition-colors">
<span class="material-symbols-outlined text-sm" data-icon="chevron_left">chevron_left</span>
</button>
<button class="p-2 rounded-lg bg-primary-container text-primary font-bold text-xs px-4">1</button>
<button class="p-2 rounded-lg bg-surface-container-low text-on-surface-variant hover:bg-surface-container-high transition-colors text-xs px-4">2</button>
<button class="p-2 rounded-lg bg-surface-container-low text-on-surface-variant hover:bg-surface-container-high transition-colors text-xs px-4">3</button>
<button class="p-2 rounded-lg bg-surface-container-low text-on-surface-variant hover:bg-surface-container-high transition-colors">
<span class="material-symbols-outlined text-sm" data-icon="chevron_right">chevron_right</span>
</button>
</div>
</div>
</div>
</main>
</div>
</body></html>