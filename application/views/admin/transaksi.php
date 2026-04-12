<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Archivist System - Transaksi</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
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
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8faf9;
            color: #2a3434;
        }
        .headline-font { font-family: 'Manrope', sans-serif; }
    </style>
</head>
<body class="bg-background text-on-surface">
<!-- SideNavBar Shell -->
<aside class="h-screen w-64 flex-col fixed left-0 top-0 bg-[#e1eae9] dark:bg-slate-900 border-r-0 flex flex-col py-8 px-4 z-50">
<div class="mb-10 px-4">
<h1 class="text-xl font-bold text-[#3d665f] dark:text-[#bfebe2] headline-font">Library Admin</h1>
<p class="text-xs text-secondary font-medium tracking-wide">Modern Archivist</p>
</div>
<nav class="flex-1 space-y-2">
<!-- Dashboard -->
<a class="flex items-center px-4 py-3 text-slate-500 dark:text-slate-400 hover:text-[#3d665f] hover:bg-[#f8faf9] dark:hover:bg-slate-800 transition-colors duration-200 rounded-lg group" href="<?= site_url('admin') ?>"

<span class="font-manrope font-medium tracking-wide text-sm">Dashboard</span>
</a>
<!-- Buku -->
<a class="flex items-center px-4 py-3 text-slate-500 dark:text-slate-400 hover:text-[#3d665f] hover:bg-[#f8faf9] dark:hover:bg-slate-800 transition-colors duration-200 rounded-lg group"  href="<?= site_url('admin/buku') ?>" 

<span class="font-manrope font-medium tracking-wide text-sm">Buku</span>
</a>
<!-- Anggota -->
<a class="flex items-center px-4 py-3 text-slate-500 dark:text-slate-400 hover:text-[#3d665f] hover:bg-[#f8faf9] dark:hover:bg-slate-800 transition-colors duration-200 rounded-lg group"href="<?= site_url('admin/anggota') ?>"

<span class="font-manrope font-medium tracking-wide text-sm">Anggota</span>
</a>
<!-- Transaksi (ACTIVE) -->
<a class="flex items-center px-4 py-3 text-[#3d665f] dark:text-[#bfebe2] font-bold border-r-4 border-[#3d665f] dark:border-[#bfebe2] bg-[#f8faf9]/50 translate-x-1 transition-transform rounded-l-lg group"href="<?= site_url('admin/transaksi') ?>"

<span class="font-manrope tracking-wide text-sm">Transaksi</span>
</a>
<!-- Laporan -->
<a class="flex items-center px-4 py-3 text-slate-500 dark:text-slate-400 hover:text-[#3d665f] hover:bg-[#f8faf9] dark:hover:bg-slate-800 transition-colors duration-200 rounded-lg group"href="<?= site_url('admin/laporan') ?>"

<span class="font-manrope font-medium tracking-wide text-sm">Laporan</span>
</a>
<!-- History -->
<a class="flex items-center px-4 py-3 text-slate-500 dark:text-slate-400 hover:text-[#3d665f] hover:bg-[#f8faf9] dark:hover:bg-slate-800 transition-colors duration-200 rounded-lg group"href="<?= site_url('admin/history') ?>" 

<span class="font-manrope font-medium tracking-wide text-sm">History</span>
</a>
</nav>
<div class="mt-auto px-4 flex items-center pt-8 border-t border-[#3d665f]/10">
<div class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center text-primary-dim font-bold mr-3 overflow-hidden">
<img alt="Admin Avatar Placeholder" data-alt="minimalist avatar of a professional librarian with glasses and a calm expression" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDnCuQsbuJKrpN8p6MvUuI3sRJeVLH2jRr8k_vM4vZ2E8-Ln7EWfc2L_Q0mMjAp_0_YQDZjwa3DKJ68-UNprzkjL78HboLu1Eni5h1BeETc_QwY6eLPz2QI58nknJJDbJBTCGWmLLqRhRumTTTfSaO9hOws3eZYP_byMCpLyqdekHstZW7NcGRKb3eIJLATfI-w6prwW1wuqsmYl0oJj6_p26qSVgzLv5TgXUw9Ky8407rEMIasZdDlphWxbOxxicyPs2Zi2aRNJq7e"/>
</div>
<div>
<p class="text-xs font-bold text-on-surface">Admin Smith</p>
<p class="text-[10px] text-secondary">Chief Curator</p>
</div>
</div>
</aside>
<!-- TopNavBar Shell -->
<header class="fixed top-0 right-0 left-64 h-16 bg-[#f8faf9] dark:bg-slate-950 flex justify-between items-center px-8 z-40">
<div class="flex items-center flex-1">
<div class="relative w-full max-w-md">
<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
<span class="material-symbols-outlined text-outline text-sm">search</span>
</div>
<input class="block w-full pl-10 pr-3 py-2 border-none bg-surface-container-highest rounded-lg text-sm focus:ring-2 ring-[#3d665f]/20 focus:outline-none" placeholder="Search transactions, members, or books..." type="text"/>
</div>
</div>
<div class="flex items-center space-x-6 ml-6">
<button class="relative hover:opacity-80 transition-opacity">
</button>
<button class="hover:opacity-80 transition-opacity">
</button>
<div class="h-8 w-[1px] bg-[#f0f4f3]"></div>
<div class="flex items-center gap-2">
<span class="text-xs font-semibold text-[#3d665f] headline-font">Admin</span>
<span class="material-symbols-outlined text-[#3d665f]">account_circle</span>
</div>
</div>
</header>
<!-- Main Content Canvas -->
<main class="ml-64 mt-16 p-8 min-h-screen bg-surface-container-low">
<!-- Header Section -->
<div class="flex justify-between items-end mb-10">
<div>
<nav class="flex mb-2 space-x-2 text-[10px] uppercase tracking-widest text-secondary font-bold">
<span>Library</span>
<span>/</span>
<span class="text-primary">Management</span>
</nav>
<h2 class="text-4xl font-extrabold headline-font tracking-tight text-on-surface">Transaksi</h2>
<p class="text-secondary mt-1 max-w-lg">Manage current book loans, returns, and track due dates for the collective archive.</p>
</div>
<div class="flex gap-3">
<button class="bg-surface-container-lowest px-5 py-2.5 rounded-full text-sm font-semibold text-primary hover:bg-white transition-all duration-300 flex items-center gap-2">
<span class="material-symbols-outlined text-sm">filter_list</span>
                    Filter
                </button>
<button class="bg-gradient-to-r from-primary to-primary-dim px-6 py-2.5 rounded-full text-sm font-semibold text-on-primary hover:shadow-lg transition-all duration-300 flex items-center gap-2">
<span class="material-symbols-outlined text-sm">add</span>
                    New Transaction
                </button>
</div>
</div>
<!-- Bento Grid for Stats -->
<div class="grid grid-cols-4 gap-6 mb-8">
<div class="col-span-1 bg-surface-container-lowest p-6 rounded-xl relative overflow-hidden group">
<div class="relative z-10">
<span class="text-[10px] font-bold text-secondary uppercase tracking-widest">Active Loans</span>
<div class="text-3xl font-black headline-font text-primary mt-1">1,284</div>
<div class="mt-4 flex items-center text-xs text-primary bg-primary-container/30 w-fit px-2 py-1 rounded-full">
<span class="material-symbols-outlined text-[14px] mr-1">trending_up</span>
                        12% from last month
                    </div>
</div>
<span class="material-symbols-outlined absolute -right-4 -bottom-4 text-8xl text-primary/5 group-hover:rotate-12 transition-transform duration-500">book</span>
</div>
<div class="col-span-1 bg-surface-container-lowest p-6 rounded-xl relative overflow-hidden group">
<div class="relative z-10">
<span class="text-[10px] font-bold text-secondary uppercase tracking-widest">Returns Today</span>
<div class="text-3xl font-black headline-font text-on-surface mt-1">42</div>
<div class="mt-4 flex items-center text-xs text-secondary bg-secondary-container/30 w-fit px-2 py-1 rounded-full">
<span class="material-symbols-outlined text-[14px] mr-1">schedule</span>
                        On track
                    </div>
</div>
<span class="material-symbols-outlined absolute -right-4 -bottom-4 text-8xl text-secondary/5 group-hover:-rotate-12 transition-transform duration-500">assignment_return</span>
</div>
<div class="col-span-1 bg-surface-container-lowest p-6 rounded-xl relative overflow-hidden group">
<div class="relative z-10">
<span class="text-[10px] font-bold text-secondary uppercase tracking-widest">Overdue Items</span>
<div class="text-3xl font-black headline-font text-error mt-1">18</div>
<div class="mt-4 flex items-center text-xs text-error bg-error-container/20 w-fit px-2 py-1 rounded-full">
<span class="material-symbols-outlined text-[14px] mr-1">warning</span>
                        Action Required
                    </div>
</div>
<span class="material-symbols-outlined absolute -right-4 -bottom-4 text-8xl text-error/5 group-hover:scale-110 transition-transform duration-500">event_busy</span>
</div>
<div class="col-span-1 bg-surface-container-lowest p-6 rounded-xl relative overflow-hidden group">
<div class="relative z-10">
<span class="text-[10px] font-bold text-secondary uppercase tracking-widest">Revenue (Fines)</span>
<div class="text-3xl font-black headline-font text-on-surface mt-1">$342.50</div>
<div class="mt-4 flex items-center text-xs text-tertiary bg-tertiary-container/50 w-fit px-2 py-1 rounded-full">
<span class="material-symbols-outlined text-[14px] mr-1">payments</span>
                        Collected this week
                    </div>
</div>
<span class="material-symbols-outlined absolute -right-4 -bottom-4 text-8xl text-tertiary/5 group-hover:translate-y-2 transition-transform duration-500">account_balance_wallet</span>
</div>
</div>
<!-- Transactions Table Layout -->
<div class="bg-surface-container-lowest rounded-xl overflow-hidden">
<div class="px-8 py-6 flex justify-between items-center border-b border-[#f0f4f3]">
<h3 class="headline-font font-bold text-lg text-on-surface">Recent Activity</h3>
<div class="flex gap-4">
<div class="flex items-center bg-surface-container-low rounded-full px-4 py-1.5 gap-2">
<span class="w-2 h-2 rounded-full bg-primary"></span>
<span class="text-xs font-semibold text-secondary">Borrowed</span>
</div>
<div class="flex items-center bg-surface-container-low rounded-full px-4 py-1.5 gap-2">
<span class="w-2 h-2 rounded-full bg-error"></span>
<span class="text-xs font-semibold text-secondary">Overdue</span>
</div>
</div>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low/50">
<th class="px-8 py-4 text-[10px] uppercase tracking-widest font-bold text-secondary">Transaction ID</th>
<th class="px-8 py-4 text-[10px] uppercase tracking-widest font-bold text-secondary">Member Name</th>
<th class="px-8 py-4 text-[10px] uppercase tracking-widest font-bold text-secondary">Book Title</th>
<th class="px-8 py-4 text-[10px] uppercase tracking-widest font-bold text-secondary">Date Borrowed</th>
<th class="px-8 py-4 text-[10px] uppercase tracking-widest font-bold text-secondary">Due Date</th>
<th class="px-8 py-4 text-[10px] uppercase tracking-widest font-bold text-secondary text-right">Status</th>
</tr>
</thead>
<tbody class="divide-y-0">
<!-- Row 1 -->
<tr class="hover:bg-surface-container-low transition-colors group">
<td class="px-8 py-6 font-mono text-xs text-secondary">#TX-90421</td>
<td class="px-8 py-6">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-full bg-secondary-container flex items-center justify-center text-[10px] font-bold">JD</div>
<span class="text-sm font-semibold text-on-surface">Julianne DeWitt</span>
</div>
</td>
<td class="px-8 py-6">
<div class="max-w-[200px]">
<p class="text-sm font-bold text-[#3d665f] line-clamp-1">The Architecture of Silence</p>
<p class="text-[10px] text-secondary">By Michael Arad</p>
</div>
</td>
<td class="px-8 py-6 text-sm text-on-surface-variant">Oct 12, 2023</td>
<td class="px-8 py-6 text-sm text-on-surface-variant">Oct 26, 2023</td>
<td class="px-8 py-6 text-right">
<span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold bg-primary-container text-on-primary-container">BORROWED</span>
</td>
</tr>
<!-- Row 2 (Overdue) -->
<tr class="hover:bg-surface-container-low transition-colors group">
<td class="px-8 py-6 font-mono text-xs text-secondary">#TX-89102</td>
<td class="px-8 py-6">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-full bg-tertiary-fixed-dim flex items-center justify-center text-[10px] font-bold">MK</div>
<span class="text-sm font-semibold text-on-surface">Marcus Kane</span>
</div>
</td>
<td class="px-8 py-6">
<div class="max-w-[200px]">
<p class="text-sm font-bold text-[#3d665f] line-clamp-1">History of Modernity Vol. II</p>
<p class="text-[10px] text-secondary">By Sarah Chen</p>
</div>
</td>
<td class="px-8 py-6 text-sm text-on-surface-variant">Sep 28, 2023</td>
<td class="px-8 py-6 text-sm text-error font-semibold">Oct 12, 2023</td>
<td class="px-8 py-6 text-right">
<span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold bg-error-container text-on-error-container">OVERDUE</span>
</td>
</tr>
<!-- Row 3 (Return) -->
<tr class="hover:bg-surface-container-low transition-colors group">
<td class="px-8 py-6 font-mono text-xs text-secondary">#TX-90415</td>
<td class="px-8 py-6">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-[10px] font-bold">AL</div>
<span class="text-sm font-semibold text-on-surface">Aria Lindstrom</span>
</div>
</td>
<td class="px-8 py-6">
<div class="max-w-[200px]">
<p class="text-sm font-bold text-[#3d665f] line-clamp-1">Ephemeral Spaces</p>
<p class="text-[10px] text-secondary">By Thomas Cole</p>
</div>
</td>
<td class="px-8 py-6 text-sm text-on-surface-variant">Oct 05, 2023</td>
<td class="px-8 py-6 text-sm text-on-surface-variant">Oct 19, 2023</td>
<td class="px-8 py-6 text-right">
<span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold bg-tertiary-container text-on-tertiary-container">RETURNED</span>
</td>
</tr>
<!-- Row 4 -->
<tr class="hover:bg-surface-container-low transition-colors group">
<td class="px-8 py-6 font-mono text-xs text-secondary">#TX-90392</td>
<td class="px-8 py-6">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-full bg-secondary-fixed flex items-center justify-center text-[10px] font-bold">RR</div>
<span class="text-sm font-semibold text-on-surface">Rafael Rivera</span>
</div>
</td>
<td class="px-8 py-6">
<div class="max-w-[200px]">
<p class="text-sm font-bold text-[#3d665f] line-clamp-1">Design in the Digital Age</p>
<p class="text-[10px] text-secondary">By Dieter Rams</p>
</div>
</td>
<td class="px-8 py-6 text-sm text-on-surface-variant">Oct 15, 2023</td>
<td class="px-8 py-6 text-sm text-on-surface-variant">Oct 29, 2023</td>
<td class="px-8 py-6 text-right">
<span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold bg-primary-container text-on-primary-container">BORROWED</span>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Table Pagination -->
<div class="px-8 py-6 bg-surface-container-low/30 flex justify-between items-center">
<span class="text-xs text-secondary font-medium">Showing 4 of 1,284 entries</span>
<div class="flex gap-1">
<button class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-surface-container-high text-secondary">
<span class="material-symbols-outlined text-sm">chevron_left</span>
</button>
<button class="w-8 h-8 flex items-center justify-center rounded-lg bg-primary text-on-primary text-xs font-bold">1</button>
<button class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-surface-container-high text-xs text-secondary">2</button>
<button class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-surface-container-high text-xs text-secondary">3</button>
<button class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-surface-container-high text-secondary">
<span class="material-symbols-outlined text-sm">chevron_right</span>
</button>
</div>
</div>
</div>
<!-- Contextual Help / Insights Section -->
<div class="mt-12 grid grid-cols-3 gap-8">
<div class="col-span-2 bg-gradient-to-br from-[#3d665f] to-[#315a53] p-8 rounded-2xl relative overflow-hidden text-white">
<div class="relative z-10">
<h4 class="text-2xl font-bold headline-font mb-4">Optimized Cataloging</h4>
<p class="text-primary-container/80 text-sm leading-relaxed max-w-md">The Archivist System suggests moving popular titles to the "Priority Access" shelf based on this month's high turnover rate in the Transaksi module.</p>
<button class="mt-6 bg-white/10 hover:bg-white/20 backdrop-blur-md px-6 py-2 rounded-full text-xs font-bold tracking-wide transition-all uppercase">View Analytics</button>
</div>
<span class="material-symbols-outlined absolute right-[-10%] bottom-[-10%] text-[240px] text-white/5 opacity-40 select-none">analytics</span>
</div>
<div class="col-span-1 bg-surface-container-highest p-8 rounded-2xl border border-outline-variant/10">
<h4 class="font-bold text-on-surface headline-font mb-4">Quick Actions</h4>
<div class="space-y-3">
<a class="flex items-center gap-4 p-3 bg-surface-container-lowest rounded-xl hover:translate-x-1 transition-transform" href="#">
<div class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center text-primary-dim">
<span class="material-symbols-outlined">mail</span>
</div>
<span class="text-xs font-bold text-on-surface-variant">Send Overdue Alerts</span>
</a>
<a class="flex items-center gap-4 p-3 bg-surface-container-lowest rounded-xl hover:translate-x-1 transition-transform" href="#">
<div class="w-10 h-10 rounded-full bg-tertiary-container flex items-center justify-center text-tertiary-dim">
<span class="material-symbols-outlined">print</span>
</div>
<span class="text-xs font-bold text-on-surface-variant">Export Transaction Log</span>
</a>
<a class="flex items-center gap-4 p-3 bg-surface-container-lowest rounded-xl hover:translate-x-1 transition-transform" href="#">
<div class="w-10 h-10 rounded-full bg-secondary-container flex items-center justify-center text-on-secondary-container">
<span class="material-symbols-outlined">history_edu</span>
</div>
<span class="text-xs font-bold text-on-surface-variant">Policy Updates</span>
</a>
</div>
</div>
</div>
</main>
</body></html>