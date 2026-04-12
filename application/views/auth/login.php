<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>The Archive | Secure Entry</title>
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&amp;family=Manrope:wght@700;800&amp;display=swap" rel="stylesheet"/>
<!-- Material Symbols -->
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "on-error": "#fff7f6",
                    "outline": "#727d7c",
                    "primary-dim": "#315a53",
                    "on-secondary": "#f1fbf9",
                    "primary-fixed-dim": "#b2ddd4",
                    "secondary-container": "#dbe5e2",
                    "inverse-primary": "#d0fdf3",
                    "error": "#9f403d",
                    "on-surface-variant": "#576160",
                    "on-primary-container": "#305952",
                    "surface-tint": "#3d665f",
                    "surface-dim": "#cfdddb",
                    "surface-container-low": "#f0f4f3",
                    "error-dim": "#4e0309",
                    "tertiary-dim": "#425941",
                    "on-background": "#2a3434",
                    "secondary-fixed": "#dbe5e2",
                    "surface-container-high": "#e1eae9",
                    "on-tertiary-fixed": "#394f38",
                    "error-container": "#fe8983",
                    "on-primary": "#dcfff7",
                    "primary": "#3d665f",
                    "on-secondary-fixed": "#384140",
                    "on-secondary-container": "#4a5452",
                    "tertiary-container": "#e0fbdc",
                    "on-tertiary-fixed-variant": "#556c53",
                    "primary-fixed": "#bfebe2",
                    "primary-container": "#bfebe2",
                    "on-error-container": "#752121",
                    "tertiary-fixed": "#e0fbdc",
                    "surface-bright": "#f8faf9",
                    "tertiary": "#4e654d",
                    "surface-variant": "#dae5e3",
                    "surface-container-lowest": "#ffffff",
                    "on-secondary-fixed-variant": "#545d5c",
                    "secondary": "#57615f",
                    "on-primary-fixed-variant": "#3a635c",
                    "on-surface": "#2a3434",
                    "on-primary-fixed": "#1c4640",
                    "tertiary-fixed-dim": "#d2edce",
                    "surface-container-highest": "#dae5e3",
                    "on-tertiary-container": "#4b6149",
                    "inverse-on-surface": "#9b9d9d",
                    "surface-container": "#e9efee",
                    "surface": "#f8faf9",
                    "secondary-fixed-dim": "#ccd6d4",
                    "outline-variant": "#a9b4b3",
                    "on-tertiary": "#e9ffe4",
                    "background": "#f8faf9",
                    "secondary-dim": "#4b5554",
                    "inverse-surface": "#0b0f0f"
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
            display: inline-block;
            line-height: 1;
            text-transform: none;
            letter-spacing: normal;
            word-wrap: normal;
            white-space: nowrap;
            direction: ltr;
        }
        
        .hexagon-bg {
            background-color: #f0f2f2;
            background-image: 
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='56' height='100' viewBox='0 0 56 100'%3E%3Cpath d='M28 66L0 50L0 16L28 0L56 16L56 50L28 66L28 100' fill='none' stroke='%233d665f' stroke-opacity='0.03' stroke-width='1'/%3E%3C/svg%3E");
        }

        .asymmetric-clip {
            clip-path: polygon(0% 0%, 100% 5%, 100% 100%, 8% 95%);
        }
    </style>
</head>
<body class="font-body text-on-surface hexagon-bg min-h-screen flex flex-col justify-center items-center p-6 overflow-hidden">
<!-- Brand Identity Anchor (Top) -->
<header class="mb-12 text-center">
<h1 class="font-headline font-extrabold text-4xl tracking-tighter text-primary">
            The Archive
        </h1>
<p class="font-label text-xs uppercase tracking-[0.2em] text-outline mt-2">Curated Serenity</p>
</header>
<!-- Main Login Canvas -->
<main class="relative w-full max-w-[1000px] grid grid-cols-1 md:grid-cols-12 gap-0 items-center">
<!-- Decoration: Floating Hexagon Accent -->
<div class="hidden md:block absolute -left-12 top-1/4 w-32 h-32 bg-primary-container opacity-20 rounded-full blur-3xl"></div>
<div class="hidden md:block absolute -right-16 bottom-1/4 w-48 h-48 bg-tertiary-container opacity-30 rounded-full blur-3xl"></div>
<!-- Asymmetric Login Card -->
<div class="md:col-start-3 md:col-end-11 relative">
<div class="bg-surface-container-lowest/40 backdrop-blur-xl rounded-[2rem] p-1 md:p-2 shadow-2xl shadow-primary/5">
<div class="bg-surface-container-lowest rounded-[1.8rem] overflow-hidden flex flex-col md:flex-row min-h-[500px]">
<!-- Form Side -->
<div class="flex-1 p-8 md:p-14 flex flex-col justify-center">
<div class="mb-10">
<h2 class="font-headline font-bold text-2xl text-on-surface">Welcome Back</h2>
<p class="text-on-surface-variant text-sm mt-1">Please enter your credentials to access the library.</p>
</div>
<form action="<?= site_url('auth/proses_login') ?>" method="post" class="space-y-6">

    <div class="space-y-2">
        <label class="text-xs font-bold uppercase">Username</label>
        <input 
            name="username"
            type="text"
            class="w-full p-4 rounded-xl border"
            placeholder="username"
        />
    </div>

    <div class="space-y-2">
        <label class="text-xs font-bold uppercase">Password</label>
        <input 
            name="password"
            type="password"
            class="w-full p-4 rounded-xl border"
            placeholder="password"
        />
    </div>

    <button type="submit"
        class="w-full bg-black text-white p-4 rounded-xl">
        Login
    </button>

</form>
<div class="space-y-2">
<label class="font-label text-xs font-semibold uppercase tracking-wider text-outline ml-1">Username/Email</label>
<div class="relative group">
<span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline group-focus-within:text-primary transition-colors">person</span>
<input 
  name="username"
  class="w-full pl-12 pr-4 py-4 bg-surface-container-high border-none rounded-xl focus:ring-2 focus:ring-primary/20 focus:bg-surface-container-lowest transition-all placeholder:text-outline/50" 
  placeholder="archivist@archive.org" 
  type="text"
/>
</div>
</div>
<div class="space-y-2">
<div class="flex justify-between items-end ml-1">
<label class="font-label text-xs font-semibold uppercase tracking-wider text-outline">Password</label>
<a class="text-[10px] uppercase font-bold tracking-widest text-primary hover:text-primary-dim transition-colors" href="#">Forgot Password?</a>
</div>
<div class="relative group">
<span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline group-focus-within:text-primary transition-colors">lock</span>
<input 
  name="password"
  class="w-full pl-12 pr-4 py-4 bg-surface-container-high border-none rounded-xl focus:ring-2 focus:ring-primary/20 focus:bg-surface-container-lowest transition-all placeholder:text-outline/50" 
  placeholder="••••••••" 
  type="password"
/>
</div>
</div>
<div class="pt-4">
<button class="w-full bg-gradient-to-r from-primary to-primary-dim text-on-primary font-headline font-bold py-4 rounded-full shadow-lg shadow-primary/20 hover:scale-[1.02] active:scale-95 transition-all flex items-center justify-center gap-2" type="submit">
                                    Sign In
                                    <span class="material-symbols-outlined text-lg">arrow_forward</span>
</button>
</div>
</form>
<div class="mt-10 pt-8 border-t border-surface-variant/30 text-center">
<p class="text-sm text-on-surface-variant">
                                New to the collective? 
                                <a class="text-primary font-bold ml-1 hover:underline underline-offset-4" href="#">Request Access</a>
</p>
</div>
</div>
<!-- Visual Side: Asymmetric Image/Color Block -->
<div class="hidden md:block w-2/5 relative bg-primary-container overflow-hidden">
<img class="absolute inset-0 w-full h-full object-cover mix-blend-overlay opacity-60" data-alt="Interior of a modern academic library with high ceilings, warm wooden shelves, and soft natural sunlight filtering through windows" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDW6qYXD8Kgqa1qPi8T3bD7jGp0o8Q9vsTzlDqQHT511vpUIKzeE5RdbEoNk2_HOONKJRFFH5Na26ChMbHZg90cG_x2k3D1_N5FARQmSKLqvMdrjYTKYE-JQ1kd6OkxZCRGmxaraQbTTZ2-ddItFTk3s_6heowVZ480jAe0o2KE8uu-cUKac5yW30tmLOTOLOqWjptm8yh_LEe2DK_d3UfmszLgb6rfceJYuxbJmxTje0ml4qgpjSSOBaJ9mhZh_GgwVLiFsvwWaJ6K"/>
<!-- Overlaying Geometric Elements -->
<div class="absolute inset-0 bg-gradient-to-br from-primary/80 to-transparent"></div>
<div class="absolute bottom-10 left-10 right-10">
<div class="bg-surface-container-lowest/10 backdrop-blur-md p-6 rounded-2xl border border-white/10">
<span class="material-symbols-outlined text-on-primary mb-2" style="font-variation-settings: 'FILL' 1;">auto_stories</span>
<h3 class="font-headline font-bold text-white text-xl leading-tight">Preserving the past, <br/>defining the future.</h3>
<p class="text-on-primary/70 text-xs mt-3 leading-relaxed">System v4.2.0 | Digital Repository Access Protocol Enabled</p>
</div>
</div>
</div>
</div>
</div>
<!-- Asymmetric Accent Element -->
<div class="absolute -top-4 -right-4 w-24 h-24 bg-tertiary-container/40 rounded-full blur-xl -z-10"></div>
<div class="absolute -bottom-4 -left-4 w-32 h-32 bg-primary-container/40 rounded-full blur-2xl -z-10"></div>
</div>
</main>
<!-- Footer - The Anchor -->
<footer class="mt-auto w-full max-w-4xl px-8 pb-8 flex flex-col items-center gap-4">
<div class="flex gap-8 text-[10px] font-label font-bold tracking-[0.2em] uppercase text-outline/60">
<a class="hover:text-primary transition-colors" href="#">Privacy Policy</a>
<a class="hover:text-primary transition-colors" href="#">Terms of Service</a>
<a class="hover:text-primary transition-colors" href="#">Help Center</a>
</div>
<p class="font-label text-[10px] tracking-[0.1em] uppercase text-outline/40">
            © 2024 The Archive. Curated Serenity.
        </p>
</footer>
</body></html>