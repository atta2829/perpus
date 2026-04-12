<!DOCTYPE html>

<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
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
        h1, h2, h3, .headline { font-family: 'Manrope', sans-serif; }
    </style>
</head>
<body class="bg-surface text-on-surface">
<!-- SideNavBar -->
<aside class="h-screen w-64 flex-col fixed left-0 top-0 bg-[#e1eae9] dark:bg-slate-900 flex py-8 px-4 z-50">
<div class="mb-10 px-4">
<div class="text-xl font-bold text-[#3d665f] dark:text-[#bfebe2] font-headline">Library Admin</div>
<div class="text-xs font-manrope font-medium tracking-wide text-slate-500 uppercase mt-1">Modern Archivist</div>
</div>
<nav class="flex-1 space-y-1">
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 dark:text-slate-400 hover:text-[#3d665f] hover:bg-[#f8faf9] dark:hover:bg-slate-800 transition-colors duration-200 font-manrope font-medium tracking-wide" href="<?= site_url('admin') ?>" 
<span class="material-symbols-outlined">Dashboard</span>
            </a>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 dark:text-slate-400 hover:text-[#3d665f] hover:bg-[#f8faf9] dark:hover:bg-slate-800 transition-colors duration-200 font-manrope font-medium tracking-wide" href="<?= site_url('admin/buku') ?>" 
<span class="material-symbols-outlined">Buku</span>
            </a>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 dark:text-slate-400 hover:text-[#3d665f] hover:bg-[#f8faf9] dark:hover:bg-slate-800 transition-colors duration-200 font-manrope font-medium tracking-wide" href="<?= site_url('admin/anggota') ?>"
<span class="material-symbols-outlined">Anggota</span>
            </a>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 dark:text-slate-400 hover:text-[#3d665f] hover:bg-[#f8faf9] dark:hover:bg-slate-800 transition-colors duration-200 font-manrope font-medium tracking-wide"href="<?= site_url('admin/transaksi') ?>"
<span class="material-symbols-outlined">Transaksi</span>
            </a>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 dark:text-slate-400 hover:text-[#3d665f] hover:bg-[#f8faf9] dark:hover:bg-slate-800 transition-colors duration-200 font-manrope font-medium tracking-wide" href="<?= site_url('admin/laporan') ?>" 
<span class="material-symbols-outlined">laporan</span>
            </a>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-[#3d665f] dark:text-[#bfebe2] font-bold border-r-4 border-[#3d665f] dark:border-[#bfebe2] bg-[#f8faf9]/50 translate-x-1 transition-transform font-manrope tracking-wide" href="<?= site_url('admin/history') ?>" 

<span class="material-symbols-outlined">history</span>
</a>
</nav>
<div class="mt-auto px-4 flex items-center gap-3 pt-6 border-t border-outline-variant/10">
<div class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center text-primary font-bold">A</div>
<div>
<p class="text-sm font-bold text-on-surface">Admin One</p>
<p class="text-xs text-on-surface-variant">Super Admin</p>
</div>
</div>
</aside>
<!-- Main Content Area -->
<main class="ml-64 min-h-screen">
<!-- TopNavBar -->
<header class="flex justify-between items-center h-16 px-8 sticky top-0 z-40 bg-[#f8faf9] dark:bg-slate-950 font-manrope text-sm">
<div class="flex items-center gap-6">
<span class="text-lg font-black tracking-tight text-[#3d665f]">Archivist System</span>
<div class="relative group">
<span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 group-focus-within:text-primary transition-colors">
<span class="material-symbols-outlined text-sm">search</span>
</span>
<input class="bg-[#f0f4f3] border-none rounded-xl py-2 pl-10 pr-4 w-64 focus:ring-2 ring-[#3d665f]/20 transition-all placeholder:text-slate-400 text-on-surface" placeholder="Search audit logs..." type="text"/>
</div>
</div>
<div class="flex items-center gap-4">

<button class="p-2 text-slate-400 hover:opacity-80 transition-opacity">
<span class="material-symbols-outlined">account_circle</span>
</button>
</div>
</header>
<!-- Content Canvas -->
<div class="p-8">
<!-- Breadcrumbs & Title -->
<div class="mb-10 flex justify-between items-end">
<div>
<div class="flex items-center gap-2 text-xs font-label text-outline mb-2">
<span>Management</span>
<span class="material-symbols-outlined text-[10px]">chevron_right</span>
<span class="text-primary font-semibold">System Audit History</span>
</div>
<h1 class="text-4xl font-headline font-extrabold text-on-surface tracking-tight">Audit History</h1>
<p class="text-on-surface-variant mt-2 max-w-lg">Comprehensive track record of all administrative actions, book modifications, and system configuration changes.</p>
</div>
<div class="flex gap-3">
<button class="flex items-center gap-2 bg-surface-container-low px-4 py-2 rounded-full text-sm font-medium hover:bg-surface-container-high transition-colors">
<span class="material-symbols-outlined text-lg">filter_list</span>
                        Filter
                    </button>
<button class="flex items-center gap-2 bg-primary text-on-primary px-6 py-2 rounded-full text-sm font-bold shadow-sm hover:opacity-90 transition-opacity">
<span class="material-symbols-outlined text-lg">download</span>
                        Export CSV
                    </button>
</div>
</div>
<!-- Bento Grid Audit Log -->
<div class="grid grid-cols-12 gap-6">
<!-- Summary Card: Total Actions -->
<div class="col-span-12 md:col-span-4 bg-surface-container-lowest p-6 rounded-xl border border-outline-variant/10">
<div class="flex justify-between items-start mb-4">
<span class="material-symbols-outlined p-2 bg-primary-container text-primary rounded-lg">analytics</span>
<span class="text-xs font-bold text-tertiary px-2 py-1 bg-tertiary-container rounded-md">+12.4%</span>
</div>
<p class="text-label-sm text-outline uppercase tracking-widest text-[10px] font-bold">Total Events (24h)</p>
<h2 class="text-3xl font-headline font-bold text-on-surface mt-1">1,482</h2>
</div>
<!-- Summary Card: Security Flags -->
<div class="col-span-12 md:col-span-4 bg-surface-container-lowest p-6 rounded-xl border border-outline-variant/10">
<div class="flex justify-between items-start mb-4">
<span class="material-symbols-outlined p-2 bg-error-container/20 text-error rounded-lg">security</span>
<span class="text-xs font-bold text-on-surface-variant px-2 py-1 bg-surface-container rounded-md">Stable</span>
</div>
<p class="text-label-sm text-outline uppercase tracking-widest text-[10px] font-bold">Security Alerts</p>
<h2 class="text-3xl font-headline font-bold text-on-surface mt-1">0</h2>
</div>
<!-- Summary Card: Top User -->
<div class="col-span-12 md:col-span-4 bg-surface-container-lowest p-6 rounded-xl border border-outline-variant/10">
<div class="flex justify-between items-start mb-4">
<span class="material-symbols-outlined p-2 bg-secondary-container text-secondary rounded-lg">person_celebrate</span>
</div>
<p class="text-label-sm text-outline uppercase tracking-widest text-[10px] font-bold">Most Active Admin</p>
<h2 class="text-3xl font-headline font-bold text-on-surface mt-1">Admin One</h2>
</div>
<!-- Detailed Audit Table Container -->
<div class="col-span-12 bg-surface-container-lowest rounded-xl overflow-hidden">
<div class="p-6 border-b border-surface-container-high flex justify-between items-center">
<h3 class="font-headline font-bold text-lg">System Event Stream</h3>
<div class="flex gap-4">
<div class="flex items-center gap-2 text-xs text-on-surface-variant">
<span class="w-2 h-2 rounded-full bg-primary"></span>
                                Creation
                            </div>
<div class="flex items-center gap-2 text-xs text-on-surface-variant">
<span class="w-2 h-2 rounded-full bg-tertiary"></span>
                                Update
                            </div>
<div class="flex items-center gap-2 text-xs text-on-surface-variant">
<span class="w-2 h-2 rounded-full bg-error"></span>
                                Deletion
                            </div>
</div>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left">
<thead class="bg-surface-container-low text-on-surface-variant font-label text-xs uppercase tracking-wider">
<tr>
<th class="px-8 py-4 font-semibold">Timestamp</th>
<th class="px-8 py-4 font-semibold">Administrator</th>
<th class="px-8 py-4 font-semibold">Action Performed</th>
<th class="px-8 py-4 font-semibold">Resource</th>
<th class="px-8 py-4 font-semibold">IP Address</th>
<th class="px-8 py-4 font-semibold text-right">Details</th>
</tr>
</thead>
<tbody class="text-sm divide-y divide-surface-container-high">
<!-- Row 1 -->
<tr class="hover:bg-surface-container-low/50 transition-colors group">
<td class="px-8 py-5">
<div class="font-headline font-bold text-on-surface">Oct 24, 2023</div>
<div class="text-[10px] text-outline">14:22:10 UTC</div>
</td>
<td class="px-8 py-5">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-full bg-primary-container flex items-center justify-center text-[10px] font-bold text-primary">A1</div>
<span class="font-medium">Admin One</span>
</div>
</td>
<td class="px-8 py-5">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-tertiary-container text-on-tertiary-container text-xs font-semibold">
<span class="material-symbols-outlined text-sm">edit</span>
                                            Update Inventory
                                        </span>
</td>
<td class="px-8 py-5">
<span class="text-on-surface-variant font-mono">BOOK_ID: 98231</span>
</td>
<td class="px-8 py-5 text-outline font-mono text-xs">192.168.1.42</td>
<td class="px-8 py-5 text-right">
<button class="text-primary hover:underline font-semibold">View Log</button>
</td>
</tr>
<!-- Row 2 -->
<tr class="hover:bg-surface-container-low/50 transition-colors group">
<td class="px-8 py-5">
<div class="font-headline font-bold text-on-surface">Oct 24, 2023</div>
<div class="text-[10px] text-outline">13:45:02 UTC</div>
</td>
<td class="px-8 py-5">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-full bg-secondary-container flex items-center justify-center text-[10px] font-bold text-secondary">M2</div>
<span class="font-medium">Manager Two</span>
</div>
</td>
<td class="px-8 py-5">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-container text-on-primary-container text-xs font-semibold">
<span class="material-symbols-outlined text-sm">person_add</span>
                                            New Member
                                        </span>
</td>
<td class="px-8 py-5">
<span class="text-on-surface-variant font-mono">USER_ID: 44102</span>
</td>
<td class="px-8 py-5 text-outline font-mono text-xs">10.0.4.12</td>
<td class="px-8 py-5 text-right">
<button class="text-primary hover:underline font-semibold">View Log</button>
</td>
</tr>
<!-- Row 3 -->
<tr class="hover:bg-surface-container-low/50 transition-colors group">
<td class="px-8 py-5">
<div class="font-headline font-bold text-on-surface">Oct 24, 2023</div>
<div class="text-[10px] text-outline">12:10:55 UTC</div>
</td>
<td class="px-8 py-5">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-full bg-primary-container flex items-center justify-center text-[10px] font-bold text-primary">A1</div>
<span class="font-medium">Admin One</span>
</div>
</td>
<td class="px-8 py-5">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-error-container text-on-error-container text-xs font-semibold">
<span class="material-symbols-outlined text-sm">delete</span>
                                            Delete Record
                                        </span>
</td>
<td class="px-8 py-5">
<span class="text-on-surface-variant font-mono">TRANS_ID: 1029</span>
</td>
<td class="px-8 py-5 text-outline font-mono text-xs">192.168.1.42</td>
<td class="px-8 py-5 text-right">
<button class="text-primary hover:underline font-semibold">View Log</button>
</td>
</tr>
<!-- Row 4 -->
<tr class="hover:bg-surface-container-low/50 transition-colors group">
<td class="px-8 py-5">
<div class="font-headline font-bold text-on-surface">Oct 24, 2023</div>
<div class="text-[10px] text-outline">11:02:18 UTC</div>
</td>
<td class="px-8 py-5">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-full bg-surface-variant flex items-center justify-center text-[10px] font-bold text-on-surface-variant">S3</div>
<span class="font-medium">Sys Admin</span>
</div>
</td>
<td class="px-8 py-5">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container text-xs font-semibold">
<span class="material-symbols-outlined text-sm">settings</span>
                                            System Config
                                        </span>
</td>
<td class="px-8 py-5">
<span class="text-on-surface-variant font-mono">GLOBAL_SETTING</span>
</td>
<td class="px-8 py-5 text-outline font-mono text-xs">127.0.0.1</td>
<td class="px-8 py-5 text-right">
<button class="text-primary hover:underline font-semibold">View Log</button>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Pagination -->
<div class="p-6 bg-surface-container-low/30 flex justify-between items-center border-t border-surface-container-high">
<span class="text-xs text-on-surface-variant">Showing 1-10 of 1,482 events</span>
<div class="flex gap-1">
<button class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-surface-container-high transition-colors text-on-surface-variant">
<span class="material-symbols-outlined text-sm">chevron_left</span>
</button>
<button class="w-8 h-8 flex items-center justify-center rounded-lg bg-primary text-on-primary font-bold text-xs">1</button>
<button class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-surface-container-high transition-colors text-xs">2</button>
<button class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-surface-container-high transition-colors text-xs">3</button>
<button class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-surface-container-high transition-colors text-on-surface-variant">
<span class="material-symbols-outlined text-sm">chevron_right</span>
</button>
</div>
</div>
</div>
<!-- Quick Filters Sidebar-within-content -->
<div class="col-span-12 bg-surface-container-high/50 p-6 rounded-xl flex flex-col md:flex-row gap-8">
<div class="flex-1">
<h4 class="font-headline font-bold mb-4 text-primary">Filter by Category</h4>
<div class="flex flex-wrap gap-2">
<button class="px-4 py-2 bg-surface-container-lowest rounded-full text-xs font-semibold shadow-sm border border-primary/10">All Changes</button>
<button class="px-4 py-2 bg-surface-container-lowest rounded-full text-xs font-medium hover:bg-primary-container hover:text-primary transition-colors">Cataloging</button>
<button class="px-4 py-2 bg-surface-container-lowest rounded-full text-xs font-medium hover:bg-primary-container hover:text-primary transition-colors">Member Actions</button>
<button class="px-4 py-2 bg-surface-container-lowest rounded-full text-xs font-medium hover:bg-primary-container hover:text-primary transition-colors">Financials</button>
<button class="px-4 py-2 bg-surface-container-lowest rounded-full text-xs font-medium hover:bg-primary-container hover:text-primary transition-colors">Permissions</button>
</div>
</div>
<div class="flex-1">
<h4 class="font-headline font-bold mb-4 text-primary">System Integrity Status</h4>
<div class="flex items-center gap-4 p-4 bg-surface-container-lowest rounded-xl">
<div class="w-12 h-12 rounded-full bg-tertiary-container flex items-center justify-center text-tertiary">
<span class="material-symbols-outlined text-2xl" style="font-variation-settings: 'FILL' 1;">verified_user</span>
</div>
<div>
<p class="text-sm font-bold">Encrypted &amp; Verified</p>
<p class="text-[10px] text-outline">Logs are tamper-proof and signed with RSA-4096.</p>
</div>
</div>
</div>
</div>
</div>
</div>
</main>
</body></html>