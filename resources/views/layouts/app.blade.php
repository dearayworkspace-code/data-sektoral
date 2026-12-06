<!DOCTYPE html>
<html lang="id"
      x-data="{
        isDark: (localStorage.getItem('theme_mode') === 'dark' || localStorage.getItem('theme_dinas') === 'dark'),
        toggleTheme() {
            this.isDark = !this.isDark;
            localStorage.setItem('theme_mode', this.isDark ? 'dark' : 'light');
            localStorage.setItem('theme_dinas', this.isDark ? 'dark' : 'light');
        }
      }"
      :class="{ 'dark': isDark }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Data Dinas - BPS Kab. Lampung Selatan')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=IBM+Plex+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        display: ['"Bricolage Grotesque"', 'sans-serif'],
                        sans: ['"DM Sans"', 'sans-serif'],
                        mono: ['"IBM Plex Mono"', 'monospace'],
                    },
                    colors: {
                        linen: '#faf6f1',
                        beige: '#f0e5d7',
                        sand: '#e5d5c0',
                        bps: {
                            blue: '#0072bc',
                            navy: '#0b4f8a',
                            green: '#2e7d32',
                            leaf: '#6dc067',
                            orange: '#f58220',
                            amber: '#9a3f00',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'DM Sans', sans-serif; }
        .font-display { font-family: 'Bricolage Grotesque', sans-serif; }
        .font-mono { font-family: 'IBM Plex Mono', monospace; }

        a[href],
        button:not(:disabled),
        [role="button"]:not([aria-disabled="true"]),
        select:not(:disabled),
        summary {
            cursor: pointer;
        }

        button:disabled,
        select:disabled,
        input:disabled {
            cursor: not-allowed;
        }

        :focus-visible {
            outline: 2px solid #0072bc;
            outline-offset: 2px;
        }

        .dark :focus-visible {
            outline: 2px solid #f58220;
            outline-offset: 2px;
        }

        .btn-tactile {
            transition: transform 120ms cubic-bezier(0.23, 1, 0.32, 1), background-color 140ms ease-out, border-color 140ms ease-out;
            user-select: none;
        }
        .btn-tactile:active {
            transform: scale(0.98);
        }

        .stat-nums {
            font-family: 'IBM Plex Mono', monospace;
            font-variant-numeric: tabular-nums;
            font-feature-settings: "tnum";
        }
    </style>
    @stack('styles')
</head>
<body :class="isDark ? 'bg-[#0e141b] text-slate-100' : 'bg-[#faf6f1] text-[#1c2430]'"
      class="antialiased min-h-screen flex flex-col transition-colors duration-200">

    <!-- Flash Messages -->
    <div class="fixed top-5 right-5 z-50 space-y-3 max-w-md w-full px-4 pointer-events-none" aria-live="polite">
        @if (session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                 class="pointer-events-auto flex items-start gap-3 bg-[#eef7ed] border border-[#6dc067] text-[#1b5e20] dark:bg-[#102618] dark:border-[#2e7d32] dark:text-[#b9f6ca] px-4 py-3.5 rounded-2xl shadow-lg transition">
                <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div class="flex-1 text-xs font-semibold">{{ session('success') }}</div>
                <button type="button" @click="show = false" aria-label="Tutup notifikasi" class="p-1 -m-1 rounded hover:opacity-75">✕</button>
            </div>
        @endif

        @if (session('error'))
            <div x-data="{ show: true }" x-show="show"
                 class="pointer-events-auto flex items-start gap-3 bg-[#fdf0ed] border border-[#e06c53] text-[#7f1d1d] dark:bg-[#2a1215] dark:border-[#991b1b] dark:text-[#fecaca] px-4 py-3.5 rounded-2xl shadow-lg transition">
                <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div class="flex-1 text-xs font-semibold">{{ session('error') }}</div>
                <button type="button" @click="show = false" aria-label="Tutup notifikasi" class="p-1 -m-1 rounded hover:opacity-75">✕</button>
            </div>
        @endif

        @if (session('warning'))
            <div x-data="{ show: true }" x-show="show"
                 class="pointer-events-auto flex items-start gap-3 bg-[#fff4ea] border border-[#f58220] text-[#7c3400] dark:bg-[#2a1b0d] dark:border-[#9a3f00] dark:text-[#fed7aa] px-4 py-3.5 rounded-2xl shadow-lg transition">
                <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div class="flex-1 text-xs font-semibold">{{ session('warning') }}</div>
                <button type="button" @click="show = false" aria-label="Tutup notifikasi" class="p-1 -m-1 rounded hover:opacity-75">✕</button>
            </div>
        @endif

        @if (isset($errors) && $errors->any())
            <div x-data="{ show: true }" x-show="show"
                 class="pointer-events-auto bg-[#fdf0ed] border border-[#e06c53] text-[#7f1d1d] dark:bg-[#2a1215] dark:border-[#991b1b] dark:text-[#fecaca] px-4 py-3.5 rounded-2xl shadow-lg">
                <div class="font-bold text-xs mb-1">Terjadi kendala pengisian:</div>
                <ul class="list-disc list-inside text-xs space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    @yield('content')

    @stack('scripts')
</body>
</html>
