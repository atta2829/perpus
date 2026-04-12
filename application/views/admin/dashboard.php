<!DOCTYPE html>

<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Archivist System - Admin Dashboard</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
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
<body class="bg-surface text-on-surface">
<!-- SideNavBar Shell -->
<aside class="h-screen w-64 flex-col fixed left-0 top-0 bg-[#e1eae9] border-r-0 flex flex-col py-8 px-4 z-50">
<div class="mb-12 px-2">
<h1 class="text-xl font-bold text-[#3d665f]">Library Admin</h1>
<p class="text-xs font-medium tracking-wide text-on-surface-variant/70 uppercase">Modern Archivist</p>
</div>
<nav class="flex-1 space-y-1">
<a class="flex items-center gap-3 px-4 py-3 text-[#3d665f] font-bold border-r-4 border-[#3d665f] bg-[#f8faf9]/50 translate-x-1 transition-transform" href="<?= site_url('admin') ?>" 

<span class="font-headline font-bold">Dashboard</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 text-slate-500 hover:text-[#3d665f] hover:bg-[#f8faf9] transition-colors duration-200" href="<?= site_url('admin/buku') ?>"   

<span class="font-headline font-medium tracking-wide">Buku</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 text-slate-500 hover:text-[#3d665f] hover:bg-[#f8faf9] transition-colors duration-200" href="<?= site_url('admin/anggota') ?>"

<span class="font-headline font-medium tracking-wide">Anggota</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 text-slate-500 hover:text-[#3d665f] hover:bg-[#f8faf9] transition-colors duration-200" href="<?= site_url('admin/transaksi') ?>"

<span class="font-headline font-medium tracking-wide">Transaksi</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 text-slate-500 hover:text-[#3d665f] hover:bg-[#f8faf9] transition-colors duration-200" href="<?= site_url('admin/laporan') ?>" 

<span class="font-headline font-medium tracking-wide">Laporan</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 text-slate-500 hover:text-[#3d665f] hover:bg-[#f8faf9] transition-colors duration-200" href="<?= site_url('admin/history') ?>" 

<span class="font-headline font-medium tracking-wide">History</span>
</a>
</nav>
<div class="mt-auto pt-8 border-t border-outline-variant/10">
<div class="flex items-center gap-3 px-2">
<div class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center text-primary font-bold">A</div>
<div>
<p class="text-sm font-bold text-on-surface">Admin</p>
<p class="text-[10px] text-on-surface-variant">System Manager</p>
</div>
</div>
</div>
</aside>
<!-- Main Content Area -->
<main class="ml-64 min-h-screen">
<!-- TopNavBar Shell -->
<header class="flex justify-between items-center h-16 px-8 sticky top-0 z-40 bg-[#f8faf9] border-none">
<div class="flex items-center gap-4 flex-1">
<div class="relative w-full max-w-md">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-sm">search</span>
<input class="w-full bg-surface-container-high border-none rounded-lg py-2 pl-10 pr-4 text-sm focus:ring-2 ring-primary/20 transition-all" placeholder="Search archives..." type="text"/>
</div>
</div>
<div class="flex items-center gap-6">
<div class="flex items-center gap-4">
<button class="text-on-surface-variant hover:opacity-80 transition-opacity">
</button>
</div>
<div class="h-8 w-[1px] bg-outline-variant/20 mx-2"></div>
<div class="flex items-center gap-2">
<span class="text-sm font-semibold text-primary">Admin</span>
<span class="material-symbols-outlined text-primary" data-icon="account_circle">account_circle</span>
</div>
</div>
</header>
<!-- Page Canvas -->
<div class="p-8">
<header class="mb-10">
<h2 class="text-4xl font-extrabold text-on-surface tracking-tight mb-2">Morning, Archivist.</h2>
<p class="text-on-surface-variant font-medium">Here is the current state of the digital library.</p>
</header>
<!-- Bento Grid Stats -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
<!-- Total Books -->
<div class="bg-surface-container-lowest p-6 rounded-xl relative overflow-hidden group">
<div class="absolute top-0 right-0 w-24 h-24 bg-primary-container/20 rounded-bl-full -mr-8 -mt-8 transition-transform group-hover:scale-110"></div>
<span class="material-symbols-outlined text-primary mb-4 block" data-icon="menu_book">menu_book</span>
<p class="text-label-md text-on-surface-variant font-semibold uppercase tracking-wider mb-1">Total Books</p>
<h3 class="text-3xl font-headline font-bold text-on-surface">
    <?= $total_buku ?>
</h3>
</div>
</div>
<!-- Active Members -->
<div class="bg-surface-container-lowest p-6 rounded-xl relative overflow-hidden group">
<div class="absolute top-0 right-0 w-24 h-24 bg-tertiary-container/30 rounded-bl-full -mr-8 -mt-8 transition-transform group-hover:scale-110"></div>
<p class="text-label-md text-on-surface-variant font-semibold uppercase tracking-wider mb-1">Active Members</p>
<h3 class="text-3xl font-headline font-bold text-on-surface">
    <?= $total_anggota ?>
</h3>
</div>
</div>
<!-- Pending Transactions -->
<div class="bg-surface-container-lowest p-6 rounded-xl relative overflow-hidden group">
<div class="absolute top-0 right-0 w-24 h-24 bg-error-container/10 rounded-bl-full -mr-8 -mt-8 transition-transform group-hover:scale-110"></div>
<span class="material-symbols-outlined text-error mb-4 block" data-icon="swap_horiz">swap_horiz</span>
<p class="text-label-md text-on-surface-variant font-semibold uppercase tracking-wider mb-1">Pending Trans.</p>
<h3 class="text-3xl font-headline font-bold text-on-surface">
    <?= $pending ?>
</h3>
</div>
</div>
<!-- Total Reports -->
<div class="bg-surface-container-lowest p-6 rounded-xl relative overflow-hidden group">
<div class="absolute top-0 right-0 w-24 h-24 bg-primary-container/20 rounded-bl-full -mr-8 -mt-8 transition-transform group-hover:scale-110"></div>
<span class="material-symbols-outlined text-primary mb-4 block" data-icon="assessment">assessment</span>
<p class="text-label-md text-on-surface-variant font-semibold uppercase tracking-wider mb-1">Total Reports</p>
<h3 class="text-3xl font-headline font-bold text-on-surface">
    <?= $laporan ?>
</h3>
</div>
</div>
</div>
<!-- Main Content Area: Activity and Quick Actions -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
<!-- Activity Table (Asymmetric Layout - spans 2 cols) -->
<div class="lg:col-span-2 bg-surface-container-low rounded-xl p-8">
<div class="flex justify-between items-center mb-8">
<h3 class="text-xl font-headline font-bold text-on-surface">Recent Activity</h3>
<button class="text-sm font-semibold text-primary px-4 py-2 hover:bg-primary-container rounded-full transition-colors">View All</button>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left border-separate border-spacing-y-3">
<thead>
<tr class="text-on-surface-variant text-xs uppercase tracking-widest font-bold">
<th class="px-4 py-2">Member</th>
<th class="px-4 py-2">Activity</th>
<th class="px-4 py-2">Date</th>
<th class="px-4 py-2 text-right">Status</th>
</tr>
</thead>
<tbody>
<tr class="bg-surface-container-lowest rounded-xl">
<td class="px-4 py-4 rounded-l-xl">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-full bg-secondary-container flex items-center justify-center text-xs font-bold">EA</div>
<span class="font-semibold text-sm">Elena Aris</span>
</div>
</td>
<td class="px-4 py-4 text-sm">Borrowed "The Silent Archive"</td>
<td class="px-4 py-4 text-sm text-on-surface-variant">Oct 12, 09:42</td>
<td class="px-4 py-4 text-right rounded-r-xl">
<span class="px-3 py-1 bg-tertiary-container text-on-tertiary-container text-[10px] font-bold uppercase rounded-full">Success</span>
</td>
</tr>
<tr class="bg-surface-container-lowest rounded-xl">
<td class="px-4 py-4 rounded-l-xl">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-full bg-primary-container flex items-center justify-center text-xs font-bold">MJ</div>
<span class="font-semibold text-sm">Marcus J.</span>
</div>
</td>
<td class="px-4 py-4 text-sm">Returned "Modern Design Theory"</td>
<td class="px-4 py-4 text-sm text-on-surface-variant">Oct 12, 08:15</td>
<td class="px-4 py-4 text-right rounded-r-xl">
<span class="px-3 py-1 bg-tertiary-container text-on-tertiary-container text-[10px] font-bold uppercase rounded-full">Success</span>
</td>
</tr>
<tr class="bg-surface-container-lowest rounded-xl">
<td class="px-4 py-4 rounded-l-xl">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-full bg-outline-variant/30 flex items-center justify-center text-xs font-bold text-on-surface">SW</div>
<span class="font-semibold text-sm">Sara White</span>
</div>
</td>
<td class="px-4 py-4 text-sm">Membership Renewal</td>
<td class="px-4 py-4 text-sm text-on-surface-variant">Oct 11, 16:20</td>
<td class="px-4 py-4 text-right rounded-r-xl">
<span class="px-3 py-1 bg-secondary-container text-on-secondary-container text-[10px] font-bold uppercase rounded-full">Pending</span>
</td>
</tr>
<tr class="bg-surface-container-lowest rounded-xl">
<td class="px-4 py-4 rounded-l-xl">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-full bg-error-container/20 flex items-center justify-center text-xs font-bold text-error">TK</div>
<span class="font-semibold text-sm">Tom Kurtis</span>
</div>
</td>
<td class="px-4 py-4 text-sm">Reported Missing Page</td>
<td class="px-4 py-4 text-sm text-on-surface-variant">Oct 11, 14:05</td>
<td class="px-4 py-4 text-right rounded-r-xl">
<span class="px-3 py-1 bg-error-container text-on-error-container text-[10px] font-bold uppercase rounded-full">Reported</span>
</td>
</tr>
</tbody>
</table>
</div>
</div>
<!-- Secondary Panel: Distribution & Quick Links -->
<div class="flex flex-col gap-6">
<!-- Progress Card -->
<div class="bg-primary text-on-primary rounded-xl p-8 overflow-hidden relative">
<div class="relative z-10">
<h4 class="text-lg font-bold mb-4">Digitization Goal</h4>
<div class="flex items-end gap-2 mb-2">
<span class="text-4xl font-headline font-extrabold">78%</span>
<span class="text-sm font-medium mb-1 opacity-80">completed</span>
</div>
<div class="w-full bg-primary-dim h-2 rounded-full mb-6">
<div class="bg-primary-container h-full rounded-full" style="width: 78%"></div>
</div>
<p class="text-sm opacity-90 leading-relaxed">System is on track to finish the 'Classical Literature' scan by Friday.</p>
</div>
<div class="absolute -bottom-10 -right-10 w-40 h-40 bg-white/5 rounded-full blur-2xl"></div>
</div>
<!-- Quick Actions List -->
<div class="bg-surface-container-lowest rounded-xl p-6 border border-outline-variant/10">
<h4 class="text-sm font-bold text-on-surface-variant uppercase tracking-widest mb-6">Quick Tasks</h4>
<ul class="space-y-4">
<li>
<button class="flex items-center gap-4 w-full p-3 hover:bg-surface-container rounded-lg group transition-all">
<div class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center text-primary">
<span class="material-symbols-outlined" data-icon="add">add</span>
</div>
<div class="text-left">
<p class="text-sm font-bold text-on-surface">Catalog New Book</p>
<p class="text-xs text-on-surface-variant">Add metadata and ISBN</p>
</div>
</button>
</li>
<li>
<button class="flex items-center gap-4 w-full p-3 hover:bg-surface-container rounded-lg group transition-all">
<div class="w-10 h-10 rounded-full bg-tertiary-container flex items-center justify-center text-tertiary">
<span class="material-symbols-outlined" data-icon="person_add">person_add</span>
</div>
<div class="text-left">
<p class="text-sm font-bold text-on-surface">New Member Entry</p>
<p class="text-xs text-on-surface-variant">Issue digital ID card</p>
</div>
</button>
</li>
<li>
<button class="flex items-center gap-4 w-full p-3 hover:bg-surface-container rounded-lg group transition-all">
<div class="w-10 h-10 rounded-full bg-secondary-container flex items-center justify-center text-secondary">
<span class="material-symbols-outlined" data-icon="print">print</span>
</div>
<div class="text-left">
<p class="text-sm font-bold text-on-surface">Generate Reports</p>
<p class="text-xs text-on-surface-variant">Monthly lending audit</p>
</div>
</button>
</li>
</ul>
</div>
</div>
</div>
</div>
</main>
</body></html>