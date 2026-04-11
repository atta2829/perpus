<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>The Archive | Modern Curator Dashboard</title>
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&amp;family=Manrope:wght@600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script src="<?= base_url('assets/upload/js/script.js') ?>"></script>
<link rel="stylesheet" href="<?= base_url('assets/upload/css/style.css') ?>">
<img src="<?= base_url('assets/upload/img/'.$b->cover) ?>">
<img src="<?= base_url('assets/upload/img/'.$b->cover) ?>"
     onerror="this.src='<?= base_url('assets/upload/img/default.png') ?>'">
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "primary": "#3d665f",
                        "on-secondary": "#f1fbf9",
                        "primary-fixed": "#bfebe2",
                        "secondary": "#57615f",
                        "secondary-dim": "#4b5554",
                        "on-secondary-fixed": "#384140",
                        "error-container": "#fe8983",
                        "outline": "#727d7c",
                        "on-tertiary": "#e9ffe4",
                        "tertiary-container": "#e0fbdc",
                        "on-secondary-fixed-variant": "#545d5c",
                        "inverse-on-surface": "#9b9d9d",
                        "on-tertiary-fixed-variant": "#556c53",
                        "on-surface-variant": "#576160",
                        "tertiary": "#4e654d",
                        "on-primary": "#dcfff7",
                        "tertiary-fixed": "#e0fbdc",
                        "on-primary-fixed-variant": "#3a635c",
                        "on-secondary-container": "#4a5452",
                        "inverse-surface": "#0b0f0f",
                        "surface-container-highest": "#dae5e3",
                        "secondary-container": "#dbe5e2",
                        "surface-container-low": "#f0f4f3",
                        "surface-container-lowest": "#ffffff",
                        "on-primary-fixed": "#1c4640",
                        "on-background": "#2a3434",
                        "surface-container-high": "#e1eae9",
                        "secondary-fixed": "#dbe5e2",
                        "on-error-container": "#752121",
                        "background": "#f8faf9",
                        "on-primary-container": "#305952",
                        "surface": "#f8faf9",
                        "surface-tint": "#3d665f",
                        "surface-container": "#e9efee",
                        "surface-bright": "#f8faf9",
                        "error": "#9f403d",
                        "primary-dim": "#315a53",
                        "error-dim": "#4e0309",
                        "surface-variant": "#dae5e3",
                        "secondary-fixed-dim": "#ccd6d4",
                        "on-error": "#fff7f6",
                        "outline-variant": "#a9b4b3",
                        "tertiary-dim": "#425941",
                        "surface-dim": "#cfdddb",
                        "on-tertiary-container": "#4b6149",
                        "inverse-primary": "#d0fdf3",
                        "on-surface": "#2a3434",
                        "tertiary-fixed-dim": "#d2edce",
                        "on-tertiary-fixed": "#394f38",
                        "primary-fixed-dim": "#b2ddd4",
                        "primary-container": "#bfebe2"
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
    </style>
</head>
<body class="bg-surface text-on-surface">
<!-- SideNavBar -->
<div class="flex min-h-screen bg-[#f5f7f6]">

    <!-- SIDEBAR -->
    <aside class="w-64 h-screen bg-white fixed left-0 top-0 shadow-lg">

        <div class="p-6 font-bold text-lg text-[#3d665f]">
            ADMIN PANEL
        </div>

        <nav class="flex-1 space-y-1">

            <a href="<?= site_url('admin/dashboard') ?>" 
            class="<?= $this->uri->segment(2) == 'dashboard' ? 'bg-[#bfebe2] text-[#3d665f]' : 'text-[#707978]' ?> 
            px-4 py-3 mx-4 flex items-center gap-3 text-sm uppercase font-bold rounded-xl hover:bg-[#e1eae9] transition-all">
                <span class="material-symbols-outlined">dashboard</span>
                <span>Dashboard</span>
            </a>

            <a href="<?= site_url('admin/katalog') ?>" 
            class="<?= $this->uri->segment(2) == 'katalog' ? 'bg-[#bfebe2] text-[#3d665f]' : 'text-[#707978]' ?> 
            px-4 py-3 mx-4 flex items-center gap-3 text-sm uppercase font-bold rounded-xl hover:bg-[#e1eae9] transition-all">
                <span class="material-symbols-outlined">menu_book</span>
                <span>Buku</span>
            </a>

            <a href="<?= site_url('admin/anggota') ?>" 
            class="<?= $this->uri->segment(2) == 'anggota' ? 'bg-[#bfebe2] text-[#3d665f]' : 'text-[#707978]' ?> 
            px-4 py-3 mx-4 flex items-center gap-3 text-sm uppercase font-bold rounded-xl hover:bg-[#e1eae9] transition-all">
                <span class="material-symbols-outlined">group</span>
                <span>Anggota</span>
            </a>

            <a href="<?= site_url('admin/peminjaman') ?>" 
            class="<?= $this->uri->segment(2) == 'peminjaman' ? 'bg-[#bfebe2] text-[#3d665f]' : 'text-[#707978]' ?> 
            px-4 py-3 mx-4 flex items-center gap-3 text-sm uppercase font-bold rounded-xl hover:bg-[#e1eae9] transition-all">
                <span class="material-symbols-outlined">swap_horiz</span>
                <span>Peminjaman</span>
            </a>

            <a href="<?= site_url('admin/laporan') ?>" 
            class="<?= $this->uri->segment(2) == 'laporan' ? 'bg-[#bfebe2] text-[#3d665f]' : 'text-[#707978]' ?> 
            px-4 py-3 mx-4 flex items-center gap-3 text-sm uppercase font-bold rounded-xl hover:bg-[#e1eae9] transition-all">
                <span class="material-symbols-outlined">analytics</span>
                <span>Laporan</span>
            </a>

        </nav>
    </aside>


</div>

<!-- Main Content Area -->
<main class="ml-64  min-h-screen bg-surface">
<!-- TopAppBar -->
<header class="sticky top-0 z-40 bg-[#f8faf9]/80 backdrop-blur-xl flex justify-between items-center px-12 py-6">
<div class="relative w-96 group">
<span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline-variant">search</span>
<input class="w-full bg-surface-container-high border-none rounded-xl py-3 pl-12 pr-4 focus:ring-2 focus:ring-primary/20 text-sm placeholder:text-outline-variant transition-all" placeholder="Search archive, authors, or ISBN..." type="text"/>
</div>
<div class="flex items-center gap-6">
<div class="flex items-center gap-2">
<button class="p-2 text-[#a9b4b3] hover:bg-[#bfebe2]/30 rounded-xl transition-all duration-300">
<span class="material-symbols-outlined">notifications</span>
</button>
<button class="p-2 text-[#a9b4b3] hover:bg-[#bfebe2]/30 rounded-xl transition-all duration-300">
<span class="material-symbols-outlined">settings</span>
</button>
</div>
<div class="h-8 w-[1px] bg-outline-variant/20 mx-2"></div>
<div class="flex items-center gap-3 cursor-pointer group">
<div class="text-right">
<p class="text-sm font-bold text-on-surface">Elena Vance</p>
<p class="text-[10px] text-outline uppercase tracking-wider">Chief Librarian</p>
</div>
<img alt="Librarian profile" class="w-10 h-10 rounded-xl object-cover ring-2 ring-primary-container group-hover:ring-primary transition-all" data-alt="portrait of a professional woman with glasses and dark hair smiling in a sunlit modern library office" src="https://lh3.googleusercontent.com/aida-public/AB6AXuA8ql-MgasjleQKJ2tHpkfspADoHpdCxPmCo5pQBkT5yCqXETR8drkTb_TZUAAKtJ0SWn12tVgs4hurrM8NAB_oREp7wSVxILSlEXr-wXpEuhtA99yJjP3HWEUClMA2C2o6swcmb1UDoFuKJFwXLCJqfnK8c1ssX0PlHOC5tbMpfMbt5fXWLVBdKn5aP2yooMqEh_DKgV5QSpsGOMITvzE_YUJ3V9BTG9V9U2XBgutAJBlFudXo9rkv8x-fjD-fGX2CA4y50wAKAi2R"/>
</div>
</div>
</header>
<!-- Dashboard Content -->
<div class="px-12 py-8 space-y-10">
<!-- Statistics Bento Grid -->
<section>
<div class="flex items-end justify-between mb-6">
<div>
<p class="text-label-md font-bold text-primary uppercase tracking-[0.2em] mb-1">Archive Health</p>
<h2 class="text-3xl font-extrabold tracking-tight text-on-surface">Executive Summary</h2>
</div>
<div class="text-sm font-medium text-outline">Last updated: Today, 09:42 AM</div>
</div>
<div class="grid grid-cols-4 gap-6">
<!-- Stat Card 1 -->
<div class="bg-surface-container-lowest p-6 rounded-xl border border-transparent transition-all hover:bg-surface-container-low group relative overflow-hidden">
<div class="absolute top-0 right-0 w-24 h-24 bg-primary/5 rounded-full -mr-12 -mt-12 transition-transform group-hover:scale-150"></div>
<div class="mb-4 text-primary bg-primary-container/30 w-12 h-12 rounded-lg flex items-center justify-center">
<span class="material-symbols-outlined">library_books</span>
</div>
<p class="text-sm font-medium text-outline mb-1">Total Books</p>
<h3 class="text-4xl font-black text-on-surface">24,812</h3>
<p class="mt-4 text-xs text-primary font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">trending_up</span>
                            +12% this month
                        </p>
</div>
<!-- Stat Card 2 -->
<div class="bg-surface-container-lowest p-6 rounded-xl border border-transparent transition-all hover:bg-surface-container-low group relative overflow-hidden">
<div class="mb-4 text-tertiary bg-tertiary-container/30 w-12 h-12 rounded-lg flex items-center justify-center">
<span class="material-symbols-outlined">handshake</span>
</div>
<p class="text-sm font-medium text-outline mb-1">Borrowed</p>
<h3 class="text-4xl font-black text-on-surface">1,402</h3>
<div class="mt-4 h-1 w-full bg-surface-container-high rounded-full overflow-hidden">
<div class="h-full bg-tertiary rounded-full w-[65%]"></div>
</div>
</div>
<!-- Stat Card 3 -->
<div class="bg-surface-container-lowest p-6 rounded-xl border border-transparent transition-all hover:bg-surface-container-low group relative overflow-hidden">
<div class="mb-4 text-secondary bg-secondary-container/30 w-12 h-12 rounded-lg flex items-center justify-center">
<span class="material-symbols-outlined">group</span>
</div>
<p class="text-sm font-medium text-outline mb-1">Active Members</p>
<h3 class="text-4xl font-black text-on-surface">8,920</h3>
<p class="mt-4 text-xs text-secondary font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">verified</span>
                            Verified archivists
                        </p>
</div>
<!-- Stat Card 4 -->
<div class="bg-surface-container-lowest p-6 rounded-xl border border-transparent transition-all hover:bg-surface-container-low group relative overflow-hidden">
<div class="mb-4 text-error bg-error-container/20 w-12 h-12 rounded-lg flex items-center justify-center">
<span class="material-symbols-outlined">report_problem</span>
</div>
<p class="text-sm font-medium text-outline mb-1">Overdue</p>
<h3 class="text-4xl font-black text-error">42</h3>
<p class="mt-4 text-xs text-error font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">warning</span>
                            Action required
                        </p>
</div>
</div>
</section>
<!-- Main Content Split -->
<div class="grid grid-cols-12 gap-8">
<!-- Recent Transactions (Col 1-8) -->
<section class="col-span-8 bg-surface-container-lowest rounded-xl p-8">
<div class="flex items-center justify-between mb-8">
<h2 class="text-xl font-extrabold text-on-surface">Recent Transactions</h2>
<button class="text-primary font-bold text-sm hover:underline decoration-2 underline-offset-4">View All Journal</button>
</div>
<div class="overflow-hidden">
<table class="w-full text-left">
<thead class="border-b border-surface-container-high">
<tr class="text-[10px] uppercase tracking-widest text-outline font-bold">
<th class="pb-4 font-black">Book Title</th>
<th class="pb-4 font-black">Member</th>
<th class="pb-4 font-black text-center">Due Date</th>
<th class="pb-4 font-black text-right">Status</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container-low">
<tr class="group hover:bg-surface-container-low/30 transition-colors">
<td class="py-5">
<div class="flex items-center gap-3">
<div class="w-10 h-12 bg-surface-container-high rounded overflow-hidden shadow-sm">
<img alt="Book cover" class="w-full h-full object-cover" data-alt="abstract book cover with minimalist typography and geometric shapes on a soft paper texture" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDaRzhf-eQIYDzTV3qgmhOuJj0q_I5059KEQCMHvB6mMhBcEZDD4_MzT7uzTq4tuy-qL87jDAXkMH8yp-6Ps5ZzecDkXDQkoyTlx0fZqXdGHbBmMMc1ss2iSkUqaSaWZrIerfAWC_G29iN8z3ZTV6kWNaRWyQFEjUZNsx12FsaLj4uWBG5Iszefl90678wLzmn2kGWnGx5Fz5cgxcYAoRHhjPzGval9gdYDpm5YXMmHYIIxs_vfw2j2DsTyWxSTCWYi7pi34rqmCmNM"/>
</div>
<div>
<p class="font-bold text-sm text-on-surface">The Alchemist</p>
<p class="text-xs text-outline">Paulo Coelho</p>
</div>
</div>
</td>
<td class="py-5">
<div class="flex items-center gap-2">
<div class="w-6 h-6 rounded-full bg-primary-container text-[10px] flex items-center justify-center font-bold text-primary">JD</div>
<span class="text-sm font-medium text-on-surface">Julian Doss</span>
</div>
</td>
<td class="py-5 text-center">
<span class="text-sm font-mono text-outline">24 Oct, 2023</span>
</td>
<td class="py-5 text-right">
<span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-tight bg-tertiary-container text-on-tertiary-container">Returned</span>
</td>
</tr>
<tr class="group hover:bg-surface-container-low/30 transition-colors">
<td class="py-5">
<div class="flex items-center gap-3">
<div class="w-10 h-12 bg-surface-container-high rounded overflow-hidden shadow-sm">
<img alt="Book cover" class="w-full h-full object-cover" data-alt="classic literature book spine and cover with gold foil accents on a dark green background" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAD6Y1W6QtqVj1sniXByKGwDj7NpiLx2aTHBnsqy9jNajrHl6N1HuqVP6quwk64yjbClG7Oh2TAy58FJMNOSKeXYJT-8RMnkDDULcASVi3svc17nksQulUjQPQ_94QtLUlC4RGXGLSSP8vxLZDxRia-Gh8OzuDaYOFpYmIHzV3ZJM-7GLxhcZrfiyCkddykiuk_IdIvm0pAMX22HYNhKKKSC4FEJRe5ljdNYZjxJwQJ_q0TPHZZ6Ag7aD26B4TvgSzo1q__BrwR-U8B"/>
</div>
<div>
<p class="font-bold text-sm text-on-surface">Normal People</p>
<p class="text-xs text-outline">Sally Rooney</p>
</div>
</div>
</td>
<td class="py-5">
<div class="flex items-center gap-2">
<div class="w-6 h-6 rounded-full bg-secondary-container text-[10px] flex items-center justify-center font-bold text-secondary">AM</div>
<span class="text-sm font-medium text-on-surface">Amara Miller</span>
</div>
</td>
<td class="py-5 text-center">
<span class="text-sm font-mono text-outline">18 Nov, 2023</span>
</td>
<td class="py-5 text-right">
<span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-tight bg-primary-container text-on-primary-container">Pending</span>
</td>
</tr>
<tr class="group hover:bg-surface-container-low/30 transition-colors">
<td class="py-5">
<div class="flex items-center gap-3">
<div class="w-10 h-12 bg-surface-container-high rounded overflow-hidden shadow-sm">
<img alt="Book cover" class="w-full h-full object-cover" data-alt="modern fantasy novel cover featuring an intricate illustration of a mystical forest with glowing elements" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAnW1O6vX_C5zX_ZrNugzwUbo9FuwXguEAYgyCKB-LdlhuMF7Ut0gp_Vo8yUxaKI4zYr8aqS5VuizHRR5k1f0AHHpoiTd2-0MxnmKGWB_70cX3Ch-36CiLpC4Z8tMX25Vel_Gcdaxab5BTh5BFBNm7EJzuwiiHn3uyrkZQ9kCN-Vcr0qduQ1yY6piM50ZP_8U50Gg94vEhGFLBzC3GfcmyVrIYIHGNsxDGRAiBjmGg3cKFKY3017PDY25Lg78MBYiNEWXxbNaq-i0fr"/>
</div>
<div>
<p class="font-bold text-sm text-on-surface">Crying in H Mart</p>
<p class="text-xs text-outline">Michelle Zauner</p>
</div>
</div>
</td>
<td class="py-5">
<div class="flex items-center gap-2">
<div class="w-6 h-6 rounded-full bg-error-container/20 text-[10px] flex items-center justify-center font-bold text-error">LK</div>
<span class="text-sm font-medium text-on-surface">Leo Kim</span>
</div>
</td>
<td class="py-5 text-center">
<span class="text-sm font-mono text-error font-bold italic">12 Oct, 2023</span>
</td>
<td class="py-5 text-right">
<span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-tight bg-error-container text-on-error-container">Overdue</span>
</td>
</tr>
</tbody>
</table>
</div>
</section>
<!-- Trending Books (Col 9-12) -->
<section class="col-span-4 bg-surface-container-low rounded-xl p-8 flex flex-col">
<div class="flex items-center justify-between mb-8">
<h2 class="text-xl font-extrabold text-on-surface">Curated Picks</h2>
<span class="material-symbols-outlined text-primary cursor-pointer hover:rotate-180 transition-transform duration-500">sync</span>
</div>
<div class="space-y-6 flex-1">
<!-- Book Item 1 -->
<div class="group flex gap-4 p-3 rounded-xl hover:bg-surface-container-lowest transition-all cursor-pointer">
<div class="relative w-20 h-28 flex-shrink-0 bg-surface-container-highest rounded-lg overflow-hidden shadow-md group-hover:-translate-y-1 transition-transform">
<img alt="Book cover" class="w-full h-full object-cover" data-alt="artistic book cover with vibrant abstract paints and bold serif typography titled Architecture of Silence" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDf1ObZDG1vQfvZTGW5wHdeEK3jRsbJ53MXeIsSRVpg_xudX1yeSt4KSAJ4ggyGrAIYR-BfkS74hHa1e92AkEWgc6ZZM6NafgcqzVKo9phkidj4dXQR-0mrEadRAK6xbhUNpxiLXqTGwNmYX43_Wz_rW1HGrA4Ikp39_HKWpF3j6l1HnIHsEYfjlWA9YCG2i7AffFoEwzNSvIxD0j4LwUbt24YedvDfJW-hho-gK6Coic9HmOLDF3BbtyQR6zGuq9OzS4YTunZIHwhS"/>
<div class="absolute inset-0 bg-primary/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
<span class="material-symbols-outlined text-white">menu_book</span>
</div>
</div>
<div class="flex flex-col justify-center">
<span class="text-[10px] font-bold text-primary uppercase tracking-widest mb-1">Architecture</span>
<p class="font-bold text-on-surface text-base line-clamp-2">The Silence of Space</p>
<p class="text-sm text-outline mb-2">Tadao Ando</p>
<div class="flex items-center gap-1 text-primary">
<span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="text-xs font-bold">4.9</span>
</div>
</div>
</div>
<!-- Book Item 2 -->
<div class="group flex gap-4 p-3 rounded-xl hover:bg-surface-container-lowest transition-all cursor-pointer">
<div class="relative w-20 h-28 flex-shrink-0 bg-surface-container-highest rounded-lg overflow-hidden shadow-md group-hover:-translate-y-1 transition-transform">
<img alt="Book cover" class="w-full h-full object-cover" data-alt="book cover with deep blue sea waves illustration and elegant cursive font titled The Deep End" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCtKQOKv4rouv-vvKQimuF5V7TgWazU7izlV4LaPZzQawYYPeYXyiNrWSK9MjSlTLyFzy25nPOFUVoOmfcSJz8Lh71gcI4q-guh-HOSxwEmSDPeO9yahHZyY_Ly6z_-pli2aCNFBJyP_fGGAOQVPauVUkzowTBHIP4X-899luRFdKpTfu07Bw2vbikh6P0LYTJKjoTmglnlEfBGNkhOjFFNSIg-B2B4HHDPuFHrEDkKuvkLTqoI2Kink91CWSe2U_6-aU9x_SAA5L_4"/>
<div class="absolute inset-0 bg-primary/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
<span class="material-symbols-outlined text-white">menu_book</span>
</div>
</div>
<div class="flex flex-col justify-center">
<span class="text-[10px] font-bold text-primary uppercase tracking-widest mb-1">Sociology</span>
<p class="font-bold text-on-surface text-base line-clamp-2">The Deep End of Being</p>
<p class="text-sm text-outline mb-2">Dr. Sarah Jenks</p>
<div class="flex items-center gap-1 text-primary">
<span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="text-xs font-bold">4.7</span>
</div>
</div>
</div>
<!-- Book Item 3 -->
<div class="group flex gap-4 p-3 rounded-xl hover:bg-surface-container-lowest transition-all cursor-pointer">
<div class="relative w-20 h-28 flex-shrink-0 bg-surface-container-highest rounded-lg overflow-hidden shadow-md group-hover:-translate-y-1 transition-transform">
<img alt="Book cover" class="w-full h-full object-cover" data-alt="minimalist white book cover with a single botanical illustration and thin black sans-serif font" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBDWqw7SE-i_MmleKVsZ9x0-29YCz7iGX5aNRAYd3bL1EIkKRnJ1RPLriv3utGgvgckr4EDuUjmmpiHFzmWS9HjG6zgrM6c0OvHEEsUgwBKLIRMeWqURyh4XxqtnWgyA3K3RcD4Zxj_MBKlBZxevBVA_sgBJsaPqFclIquuY7-F7XWR-MO846rZP2fvbvpu7Eqt2sz31F2U68Z463ZdA3yfst8mtw-yQLeHfoWjO1-BSwKEP5z3UGuDwvDsXF5xH7Ohp66sZ6JxbMDy"/>
<div class="absolute inset-0 bg-primary/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
<span class="material-symbols-outlined text-white">menu_book</span>
</div>
</div>
<div class="flex flex-col justify-center">
<span class="text-[10px] font-bold text-primary uppercase tracking-widest mb-1">Poetry</span>
<p class="font-bold text-on-surface text-base line-clamp-2">Grains of Daylight</p>
<p class="text-sm text-outline mb-2">Oliver Thorne</p>
<div class="flex items-center gap-1 text-primary">
<span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="text-xs font-bold">5.0</span>
</div>
</div>
</div>
</div>
<div class="mt-8 pt-6 border-t border-outline-variant/20">
<div class="bg-primary-container/40 p-4 rounded-xl flex items-center gap-4">
<div class="text-primary">
<span class="material-symbols-outlined text-3xl">auto_awesome</span>
</div>
<div>
<p class="text-xs font-black text-on-primary-container uppercase tracking-tighter">Pro Tip</p>
<p class="text-[11px] text-on-primary-container leading-tight">Archive size increased by 4% this month. Time to review shelving capacity.</p>
</div>
</div>
</div>
</section>
</div>
</div>
</main>
</body></html>