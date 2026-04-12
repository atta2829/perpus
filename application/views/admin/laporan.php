<!DOCTYPE html>

<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&amp;family=Inter:wght@400;500;600&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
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
        h1, h2, h3, .font-headline { font-family: 'Manrope', sans-serif; }
        .glass-panel {
            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(12px);
        }
    </style>
</head>
<body class="bg-surface text-on-surface">
<!-- SideNavBar (JSON Derived) -->
<aside class="h-screen w-64 flex-col fixed left-0 top-0 bg-[#e1eae9] dark:bg-slate-900 flex py-8 px-4">
<div class="mb-10 px-4">
<span class="text-xl font-bold text-[#3d665f] dark:text-[#bfebe2]">Library Admin</span>
<p class="text-xs font-headline font-medium tracking-wide text-secondary opacity-70">Modern Archivist</p>
</div>
<nav class="flex-1 space-y-2">
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 dark:text-slate-400 hover:text-[#3d665f] hover:bg-[#f8faf9] dark:hover:bg-slate-800 transition-colors duration-200" href="<?= site_url('admin') ?>" 

<span class="font-headline font-medium tracking-wide">Dashboard</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 dark:text-slate-400 hover:text-[#3d665f] hover:bg-[#f8faf9] dark:hover:bg-slate-800 transition-colors duration-200" href="<?= site_url('admin/buku') ?>"  

<span class="font-headline font-medium tracking-wide">Buku</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 dark:text-slate-400 hover:text-[#3d665f] hover:bg-[#f8faf9] dark:hover:bg-slate-800 transition-colors duration-200"href="<?= site_url('admin/anggota') ?>"

<span class="font-headline font-medium tracking-wide">Anggota</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 dark:text-slate-400 hover:text-[#3d665f] hover:bg-[#f8faf9] dark:hover:bg-slate-800 transition-colors duration-200" href="<?= site_url('admin/transaksi') ?>"

<span class="font-headline font-medium tracking-wide">Transaksi</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-[#3d665f] dark:text-[#bfebe2] font-bold border-r-4 border-[#3d665f] dark:border-[#bfebe2] bg-[#f8faf9]/50 translate-x-1 transition-transform"href="<?= site_url('admin/laporan') ?>"

<span class="font-headline font-medium tracking-wide">Laporan</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 dark:text-slate-400 hover:text-[#3d665f] hover:bg-[#f8faf9] dark:hover:bg-slate-800 transition-colors duration-200"  href="<?= site_url('admin/history') ?>" 
<span class="font-headline font-medium tracking-wide">History</span>
</a>
</nav>
<div class="mt-auto px-4 flex items-center gap-3 pt-6">
<div class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center overflow-hidden">
<span class="material-symbols-outlined text-primary">account_circle</span>
</div>
<div class="flex-1 overflow-hidden">
<p class="text-sm font-bold truncate">Admin Avatar Placeholder</p>
<p class="text-xs opacity-60">System Controller</p>
</div>
</div>
</aside>
<!-- Main Content Area -->
<main class="ml-64 min-h-screen">
<!-- TopNavBar (JSON Derived) -->
<header class="flex justify-between items-center h-16 px-8 bg-[#f8faf9] dark:bg-slate-950 sticky top-0 z-40">
<div class="flex items-center gap-4 flex-1">
<div class="relative w-full max-w-md">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-sm">search</span>
<input class="w-full bg-[#f0f4f3] border-none rounded-full py-2 pl-10 pr-4 text-sm focus:ring-2 ring-[#3d665f]/20" placeholder="Search analytics..." type="text"/>
</div>
</div>
<div class="flex items-center gap-6">
<span class="text-lg font-black tracking-tight text-[#3d665f]">Admin</span>
<div class="flex items-center gap-4 text-slate-400">
<button class="hover:opacity-80 transition-opacity"><span class="material-symbols-outlined">account_circle</span></button>
</div>
</div>
</header>
<!-- Analytics Canvas -->
<div class="p-8 space-y-8">
<!-- Hero Stats Row -->
<div class="flex flex-col md:flex-row justify-between items-end gap-6 mb-12">
<div>
<span class="text-xs font-bold uppercase tracking-widest text-primary-dim opacity-60 mb-2 block">Analytical Overview</span>
<h1 class="text-5xl font-black text-on-surface tracking-tighter">Laporan <span class="text-primary opacity-40">Statistik</span></h1>
</div>
<div class="flex gap-4">
<button class="flex items-center gap-2 bg-surface-container-high px-6 py-3 rounded-full text-sm font-semibold hover:bg-primary-container transition-colors">
<span class="material-symbols-outlined text-sm">calendar_month</span>
                        Last 30 Days
                    </button>
<button class="flex items-center gap-2 bg-primary text-on-primary px-6 py-3 rounded-full text-sm font-semibold hover:opacity-90 transition-opacity">
<span class="material-symbols-outlined text-sm">download</span>
                        Export Report
                    </button>
</div>
</div>
<!-- Bento Grid Layout for Charts -->
<div class="grid grid-cols-12 gap-6">
<!-- Main Trend Chart: Monthly Borrowing -->
<div class="col-span-12 lg:col-span-8 bg-surface-container-lowest p-8 rounded-xl relative overflow-hidden">
<div class="flex justify-between items-start mb-12">
<div>
<h3 class="text-xl font-bold">Monthly Borrowing Trends</h3>
<p class="text-sm text-on-surface-variant">Active circulation volume per month</p>
</div>
<div class="text-right">
<span class="text-3xl font-black text-primary">+14.2%</span>
<p class="text-xs text-on-surface-variant uppercase tracking-tighter">vs last quarter</p>
</div>
</div>
<!-- Simplified Visual Chart (CSS/Tailwind implementation) -->
<div class="h-64 flex items-end justify-between gap-4 px-4">
<div class="flex-1 flex flex-col items-center gap-2 group">
<div class="w-full bg-surface-container-high rounded-t-lg transition-all duration-300 group-hover:bg-primary-container" style="height: 40%;"></div>
<span class="text-[10px] font-bold text-on-surface-variant opacity-50 uppercase">Jan</span>
</div>
<div class="flex-1 flex flex-col items-center gap-2 group">
<div class="w-full bg-surface-container-high rounded-t-lg transition-all duration-300 group-hover:bg-primary-container" style="height: 55%;"></div>
<span class="text-[10px] font-bold text-on-surface-variant opacity-50 uppercase">Feb</span>
</div>
<div class="flex-1 flex flex-col items-center gap-2 group">
<div class="w-full bg-surface-container-high rounded-t-lg transition-all duration-300 group-hover:bg-primary-container" style="height: 45%;"></div>
<span class="text-[10px] font-bold text-on-surface-variant opacity-50 uppercase">Mar</span>
</div>
<div class="flex-1 flex flex-col items-center gap-2 group">
<div class="w-full bg-primary-container rounded-t-lg transition-all duration-300" style="height: 85%;"></div>
<span class="text-[10px] font-bold text-primary uppercase">Apr</span>
</div>
<div class="flex-1 flex flex-col items-center gap-2 group">
<div class="w-full bg-surface-container-high rounded-t-lg transition-all duration-300 group-hover:bg-primary-container" style="height: 60%;"></div>
<span class="text-[10px] font-bold text-on-surface-variant opacity-50 uppercase">May</span>
</div>
<div class="flex-1 flex flex-col items-center gap-2 group">
<div class="w-full bg-surface-container-high rounded-t-lg transition-all duration-300 group-hover:bg-primary-container" style="height: 75%;"></div>
<span class="text-[10px] font-bold text-on-surface-variant opacity-50 uppercase">Jun</span>
</div>
<div class="flex-1 flex flex-col items-center gap-2 group">
<div class="w-full bg-primary rounded-t-lg transition-all duration-300" style="height: 95%;"></div>
<span class="text-[10px] font-bold text-primary uppercase">Jul</span>
</div>
</div>
</div>
<!-- Circular Metrics: Popular Categories -->
<div class="col-span-12 lg:col-span-4 bg-surface-container p-8 rounded-xl flex flex-col">
<h3 class="text-xl font-bold mb-8">Popular Categories</h3>
<div class="space-y-6 flex-1">
<div class="space-y-2">
<div class="flex justify-between text-sm font-semibold">
<span>Literary Fiction</span>
<span class="text-primary">42%</span>
</div>
<div class="h-2 w-full bg-surface-container-highest rounded-full overflow-hidden">
<div class="h-full bg-primary rounded-full" style="width: 42%;"></div>
</div>
</div>
<div class="space-y-2">
<div class="flex justify-between text-sm font-semibold">
<span>Philosophy &amp; Ethics</span>
<span class="text-primary">28%</span>
</div>
<div class="h-2 w-full bg-surface-container-highest rounded-full overflow-hidden">
<div class="h-full bg-primary-dim rounded-full" style="width: 28%;"></div>
</div>
</div>
<div class="space-y-2">
<div class="flex justify-between text-sm font-semibold">
<span>Technology &amp; Science</span>
<span class="text-primary">18%</span>
</div>
<div class="h-2 w-full bg-surface-container-highest rounded-full overflow-hidden">
<div class="h-full bg-primary-fixed-dim rounded-full" style="width: 18%;"></div>
</div>
</div>
<div class="space-y-2">
<div class="flex justify-between text-sm font-semibold">
<span>Art &amp; History</span>
<span class="text-primary">12%</span>
</div>
<div class="h-2 w-full bg-surface-container-highest rounded-full overflow-hidden">
<div class="h-full bg-outline-variant rounded-full" style="width: 12%;"></div>
</div>
</div>
</div>
<div class="mt-auto pt-8 border-t border-outline-variant/20">
<div class="flex items-center gap-4">
<div class="w-12 h-12 rounded-xl bg-tertiary-container flex items-center justify-center">
<span class="material-symbols-outlined text-tertiary">trending_up</span>
</div>
<div>
<p class="text-sm font-bold">Category Insight</p>
<p class="text-xs text-on-surface-variant">Fiction is up 5% from May.</p>
</div>
</div>
</div>
</div>
<!-- Secondary Row: User Activity Heatmap Placeholder -->
<div class="col-span-12 lg:col-span-4 bg-primary text-on-primary p-8 rounded-xl relative overflow-hidden">
<span class="material-symbols-outlined absolute -right-8 -bottom-8 text-[160px] opacity-10">history_edu</span>
<h3 class="text-4xl font-black tracking-tighter leading-tight mb-4">Visitor <br/>Peak Hours</h3>
<p class="text-on-primary/70 mb-8 max-w-[200px]">Data suggests highest traffic between 14:00 and 17:00 daily.</p>
<div class="flex items-center gap-2">
<div class="px-3 py-1 bg-white/20 rounded-full text-xs font-bold">LIVE</div>
<span class="text-sm font-medium">84 Active Borrowers</span>
</div>
</div>
<div class="col-span-12 lg:col-span-8 bg-surface-container-low p-8 rounded-xl flex flex-col md:flex-row gap-8">
<div class="flex-1 space-y-4">
<h3 class="text-xl font-bold">Retention Report</h3>
<p class="text-sm text-on-surface-variant">Analysis of member return rates and renewal frequency.</p>
<div class="flex gap-4 items-center">
<div class="text-3xl font-black text-on-surface">92.4%</div>
<div class="text-[10px] font-headline font-bold px-2 py-1 bg-tertiary-container text-tertiary rounded uppercase">Exceptional</div>
</div>
</div>
<div class="flex-1 flex items-center justify-center">
<!-- Abstract Graphical Element -->
<div class="relative w-32 h-32 flex items-center justify-center">
<div class="absolute inset-0 rounded-full border-[12px] border-surface-container-high"></div>
<div class="absolute inset-0 rounded-full border-[12px] border-primary border-t-transparent border-l-transparent transform rotate-45"></div>
<span class="text-xl font-black text-primary">A+</span>
</div>
</div>
</div>
</div>
<!-- Footer Meta -->
<div class="pt-12 flex flex-col md:flex-row justify-between items-center gap-4 text-outline text-xs uppercase tracking-widest font-bold">
<p>© 2024 Archivist System Reports</p>
<div class="flex gap-8">
<a class="hover:text-primary" href="#">System Integrity</a>
<a class="hover:text-primary" href="#">Data Privacy</a>
<a class="hover:text-primary" href="#">Live Logs</a>
</div>
</div>
</div>
</main>
</body></html>