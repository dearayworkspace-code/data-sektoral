@extends('layouts.app')

@section('title', 'Portal Data Dinas - ' . $dinas->nama_dinas)

@push('styles')
<style>
    @keyframes waFloatLively {
        0%, 100% { transform: translateY(0) scale(1) rotate(0deg); }
        25% { transform: translateY(-10px) scale(1.05) rotate(-5deg); }
        50% { transform: translateY(-4px) scale(1.02) rotate(4deg); }
        75% { transform: translateY(-12px) scale(1.06) rotate(-3deg); }
    }
    @keyframes waHaloPulse {
        0% { transform: scale(1); opacity: 0.45; }
        70%, 100% { transform: scale(1.48); opacity: 0; }
    }
    .wa-float-btn {
        animation: waFloatLively 2.4s ease-in-out infinite;
    }
    .wa-float-halo {
        animation: waHaloPulse 2.4s cubic-bezier(0.22, 1, 0.36, 1) infinite;
    }
    .group:hover .wa-float-btn,
    .group:hover .wa-float-halo {
        animation-play-state: paused;
    }
    @media (prefers-reduced-motion: reduce) {
        .wa-float-btn,
        .wa-float-halo { animation: none; }
    }
</style>
@endpush

@section('content')
@php
    $totalTabel = max((int) ($stats['total_tabel'] ?? 0), 0);
    $sudahDiisi = (int) ($stats['sudah_diisi'] ?? 0);
    $dataMasuk = (int) ($stats['data_masuk'] ?? 0);
    $progressPct = $totalTabel > 0 ? round(($dataMasuk / $totalTabel) * 100) : 0;
@endphp
<div class="min-h-screen flex flex-col font-sans transition-colors duration-200"
     :class="isDark ? 'bg-[#0e141b] text-slate-100' : 'bg-[#faf6f1] text-[#1c2430]'"
     x-data="{
        openUserMenu: false,
        modalProfile: false,
        modalCatatan: false,
        activeTabel: { id: '', nama: '', catatan: '' },
        searchTabel: '',
        sudahDiisiCount: {{ $sudahDiisi }},
        sortCol: 'no',
        sortDir: 'asc',
        currentPage: 1,
        perPage: '10',
        filteredTotal: {{ $tabels->count() }},
        get totalPages() {
            if (this.perPage === 'all') return 1;
            const limit = Math.max(1, parseInt(this.perPage, 10) || 10);
            return Math.max(1, Math.ceil(this.filteredTotal / limit));
        },
        get pageRangeStart() {
            if (this.filteredTotal === 0) return 0;
            if (this.perPage === 'all') return 1;
            const limit = parseInt(this.perPage, 10) || 10;
            return (this.currentPage - 1) * limit + 1;
        },
        get pageRangeEnd() {
            if (this.filteredTotal === 0) return 0;
            if (this.perPage === 'all') return this.filteredTotal;
            const limit = parseInt(this.perPage, 10) || 10;
            return Math.min(this.filteredTotal, this.currentPage * limit);
        },
        get pageNumbers() {
            const total = this.totalPages;
            const cur = this.currentPage;
            const pages = [];
            for (let i = 1; i <= total; i++) {
                if (i === 1 || i === total || (i >= cur - 1 && i <= cur + 1)) {
                    pages.push(i);
                } else if (pages[pages.length - 1] !== '...') {
                    pages.push('...');
                }
            }
            return pages;
        },
        updatePagination() {
            const tbody = this.$refs.tabelBody;
            if (!tbody) return;
            const rows = Array.from(tbody.querySelectorAll('tr[data-no]'));
            const q = this.searchTabel.trim().toLowerCase();
            const matched = rows.filter(row => !q || (row.dataset.search ?? '').includes(q));
            this.filteredTotal = matched.length;
            if (this.currentPage > this.totalPages) {
                this.currentPage = this.totalPages;
            }
            if (this.currentPage < 1) {
                this.currentPage = 1;
            }
            const limit = this.perPage === 'all' ? matched.length : (parseInt(this.perPage, 10) || 10);
            const start = (this.currentPage - 1) * limit;
            const end = start + limit;
            rows.forEach(row => { row.style.display = 'none'; });
            matched.forEach((row, idx) => {
                if (this.perPage === 'all' || (idx >= start && idx < end)) {
                    row.style.display = '';
                }
            });
        },
        goToPage(p) {
            if (p === '...' || p < 1 || p > this.totalPages) return;
            this.currentPage = p;
            this.updatePagination();
        },
        init() {
            this.$watch('searchTabel', () => {
                this.currentPage = 1;
                this.updatePagination();
            });
            this.$watch('perPage', () => {
                this.currentPage = 1;
                this.updatePagination();
            });
            this.$nextTick(() => this.updatePagination());
        },
        sortBy(col) {
            if (this.sortCol === col) {
                this.sortDir = this.sortDir === 'asc' ? 'desc' : 'asc';
            } else {
                this.sortCol = col;
                this.sortDir = 'asc';
            }
            const tbody = this.$refs.tabelBody;
            if (!tbody) return;
            const rows = Array.from(tbody.querySelectorAll('tr[data-no]'));
            const dir = this.sortDir === 'asc' ? 1 : -1;
            rows.sort((a, b) => {
                const va = (a.dataset[col] ?? '').toString();
                const vb = (b.dataset[col] ?? '').toString();
                return va.localeCompare(vb, 'id', { numeric: true, sensitivity: 'base' }) * dir;
            });
            rows.forEach(row => tbody.appendChild(row));
            this.currentPage = 1;
            this.updatePagination();
        },
        openCatatanModal(item) {
            this.activeTabel = { ...item };
            this.modalCatatan = true;
        }
     }">

    <!-- Top Navigation Bar -->
    <header class="border-b sticky top-0 z-30 transition-colors duration-200"
            :class="isDark ? 'bg-[#151e29] border-[#263244] text-white' : 'bg-[#faf6f1] border-[#e5d5c0] text-[#1c2430]'">
        <div class="h-1.5 w-full grid grid-cols-3" aria-hidden="true">
            <div class="bg-[#0072bc]"></div>
            <div class="bg-[#6dc067]"></div>
            <div class="bg-[#f58220]"></div>
        </div>
        <div class="w-full px-4 sm:px-6 lg:px-10 xl:px-12 h-16 flex items-center justify-between">
            @include('partials.bps-logo-lockup')

            <!-- Account Menu Trigger -->
            <div class="relative" @click.outside="openUserMenu = false">
                <button type="button"
                        @click="openUserMenu = !openUserMenu"
                        class="h-11 px-3.5 rounded-full flex items-center gap-2 border-[1.5px] transition btn-tactile text-xs font-semibold"
                        :class="isDark
                            ? 'bg-[#1c2736] hover:border-[#f58220] border-[#2d3b4e] text-slate-200'
                            : 'bg-[#f0e5d7] hover:bg-[#eaddcc] border-[#d8c3a8] text-[#0b4f8a]'"
                        title="{{ $dinas->pic_name ?? 'Menu Profil & Pengaturan' }}"
                        aria-label="Menu Profil & Pengaturan"
                        :aria-expanded="openUserMenu ? 'true' : 'false'">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span class="hidden sm:inline max-w-[140px] truncate">{{ $dinas->pic_name ?? 'Akun Dinas' }}</span>
                    <svg class="w-3.5 h-3.5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>

                <!-- Dropdown Menu Panel -->
                <div x-show="openUserMenu"
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                     x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                     class="absolute right-0 mt-2 w-64 rounded-2xl border-[1.5px] shadow-xl py-1.5 z-50 text-xs transition-colors"
                     :class="isDark ? 'bg-[#151e29] border-[#2d3b4e] text-white' : 'bg-[#faf6f1] border-[#d8c3a8] text-[#1c2430]'"
                     style="display: none;">

                    <div class="px-4 py-3 border-b"
                         :class="isDark ? 'border-[#263244] bg-[#1c2736]/60' : 'border-[#e5d5c0] bg-[#f0e5d7]/70'">
                        <div class="font-bold text-xs truncate" :class="isDark ? 'text-white' : 'text-[#0b4f8a]'">
                            {{ $dinas->pic_name ?? 'PIC Dinas' }}
                        </div>
                        <div class="text-[11px] mt-0.5 truncate leading-relaxed"
                             :class="isDark ? 'text-slate-400' : 'text-[#5c5c5c]'"
                             title="{{ $dinas->nama_dinas }}">
                            {{ $dinas->nama_dinas }}
                        </div>
                    </div>

                    <div class="p-1.5 space-y-1">
                        <button type="button"
                                @click="toggleTheme()"
                                class="w-full px-3 py-2.5 rounded-xl flex items-center justify-between transition text-left"
                                :class="isDark ? 'hover:bg-[#1c2736] text-slate-200' : 'hover:bg-[#f0e5d7] text-[#1c2430]'">
                            <span class="flex items-center gap-2 font-medium">
                                <svg x-show="!isDark" class="w-4 h-4 text-[#9a3f00]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                                <svg x-show="isDark" x-cloak class="w-4 h-4 text-[#6dc067]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                <span x-text="isDark ? 'Mode Terang' : 'Mode Gelap'"></span>
                            </span>
                        </button>

                        <button type="button"
                                @click="modalProfile = true; openUserMenu = false"
                                class="w-full px-3 py-2.5 rounded-xl flex items-center gap-2 font-medium transition text-left"
                                :class="isDark ? 'hover:bg-[#1c2736] text-slate-200' : 'hover:bg-[#f0e5d7] text-[#1c2430]'">
                            <svg class="w-4 h-4 text-[#0072bc]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>Ubah Profil PIC &amp; PIN</span>
                        </button>
                    </div>

                    <div class="border-t p-1.5" :class="isDark ? 'border-[#263244]' : 'border-[#e5d5c0]'">
                        <form action="{{ route('dinas.logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="w-full px-3 py-2.5 rounded-xl flex items-center gap-2 text-left font-semibold text-rose-700 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                <span>Keluar Sesi</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <main class="flex-1 w-full px-4 sm:px-6 lg:px-10 xl:px-12 py-6 sm:py-8 space-y-6">

        <!-- Hero Editorial Summary Card (28px Radius, Warm Beige) -->
        <div class="rounded-[28px] border-[1.5px] overflow-hidden transition-colors"
             :class="isDark ? 'bg-[#151e29] border-[#2a374a]' : 'bg-[#f0e5d7] border-[#e5d5c0]'">
            <div class="p-6 sm:p-8 flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                <div class="max-w-3xl">
                    <h2 class="font-display text-2xl sm:text-3xl font-extrabold tracking-tight leading-tight"
                        :class="isDark ? 'text-white' : 'text-[#0b4f8a]'">
                        {{ $dinas->nama_dinas }}
                    </h2>
                    <p class="hidden md:block text-xs sm:text-sm mt-2 leading-relaxed"
                       :class="isDark ? 'text-slate-300' : 'text-[#4a5565]'">
                        Akses lembar kerja instansi Anda, lengkapi data sesuai panduan, dan tandai setiap tabel yang telah selesai diisi untuk diverifikasi oleh tim BPS.
                    </p>
                </div>

                <!-- Progres Verifikasi Ringkas -->
                <div class="hidden md:block w-full lg:w-72 rounded-2xl p-4 border shrink-0"
                     :class="isDark ? 'bg-[#1c2736] border-[#2d3b4e]' : 'bg-[#faf6f1] border-[#d8c3a8]'">
                    <div class="flex items-center justify-between text-xs mb-2">
                        <span class="font-semibold" :class="isDark ? 'text-slate-300' : 'text-[#4a5565]'">Progres Verifikasi BPS</span>
                        <span class="font-mono font-bold" :class="isDark ? 'text-[#6dc067]' : 'text-[#2e7d32]'">{{ $progressPct }}%</span>
                    </div>
                    <div class="h-2.5 w-full rounded-full overflow-hidden"
                         :class="isDark ? 'bg-[#0e141b]' : 'bg-[#e5d5c0]'">
                        <div class="h-full rounded-full transition-all duration-500 bg-[#2e7d32] dark:bg-[#6dc067]"
                             style="width: {{ $progressPct }}%"></div>
                    </div>
                    <div class="text-[11px] mt-2 font-mono" :class="isDark ? 'text-slate-400' : 'text-[#5c5c5c]'">
                        {{ $dataMasuk }} dari {{ $totalTabel }} tabel diterima BPS
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x border-t text-xs"
                 :class="isDark ? 'border-[#263244] divide-[#263244] bg-[#0e141b]/40' : 'border-[#e5d5c0] divide-[#e5d5c0] bg-[#faf6f1]/70'">
                <div class="px-6 py-3.5 flex items-center justify-between sm:block">
                    <span class="text-[11px] font-semibold uppercase tracking-wider" :class="isDark ? 'text-slate-400' : 'text-[#5c5c5c]'">Penanggung Jawab (PIC)</span>
                    <div class="font-bold mt-0.5" :class="isDark ? 'text-white' : 'text-[#0b4f8a]'">{{ $dinas->pic_name ?? '-' }}</div>
                </div>
                <div class="px-6 py-3.5 flex items-center justify-between sm:block">
                    <span class="text-[11px] font-semibold uppercase tracking-wider" :class="isDark ? 'text-slate-400' : 'text-[#5c5c5c]'">Pembina BPS</span>
                    <div class="font-bold mt-0.5" :class="isDark ? 'text-[#6dc067]' : 'text-[#2e7d32]'">
                        {{ $dinas->petugas_bps ?: 'Tim BPS Lampung Selatan' }}
                    </div>
                </div>
                <div class="px-6 py-3.5 flex items-center justify-between sm:block">
                    <span class="text-[11px] font-semibold uppercase tracking-wider" :class="isDark ? 'text-slate-400' : 'text-[#5c5c5c]'">Template Tabel</span>
                    @php
                        $shortlinkUrl = $dinas->shortlink ? trim($dinas->shortlink) : null;
                        if ($shortlinkUrl && !preg_match('/^https?:\/\//i', $shortlinkUrl)) {
                            $shortlinkUrl = 'https://' . $shortlinkUrl;
                        }
                    @endphp
                    <div class="mt-0.5">
                        @if ($shortlinkUrl)
                            <a href="{{ $shortlinkUrl }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex items-center gap-1.5 font-bold uppercase tracking-wider text-xs transition hover:underline"
                               :class="isDark ? 'text-sky-400 hover:text-sky-300' : 'text-[#0072bc] hover:text-[#0b4f8a]'">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                <span>DOCS</span>
                            </a>
                        @else
                            <span class="font-bold font-mono" :class="isDark ? 'text-slate-400' : 'text-[#5c5c5c]'">-</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Asymmetric 7:5 Workspace: Spreadsheet (Kiri) & Panduan (Kanan) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

            <!-- Card Kiri (7 cols): Akses Google Spreadsheet -->
            <div class="lg:col-span-7 rounded-[28px] p-6 sm:p-8 border-[1.5px] flex flex-col justify-between transition-colors"
                 :class="isDark ? 'bg-[#151e29] border-[#2a374a]' : 'bg-white border-[#e5d5c0]'">
                <div>
                    <div class="flex items-center justify-between gap-3 mb-4">
                        <span class="text-xs font-mono font-semibold uppercase tracking-wider"
                              :class="isDark ? 'text-slate-400' : 'text-[#5c5c5c]'">
                            Lembar Kerja Terintegrasi
                        </span>
                        @if (empty($dinas->spreadsheet_url))
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border"
                                  :class="isDark ? 'bg-[#2a1b0d] text-[#f58220] border-[#9a3f00]' : 'bg-[#fff4ea] text-[#9a3f00] border-[#f58220]'">
                                Menunggu Mapping BPS
                            </span>
                        @endif
                    </div>

                    <h3 class="font-display text-2xl font-extrabold tracking-tight"
                        :class="isDark ? 'text-white' : 'text-[#0b4f8a]'">
                        Google Spreadsheet Instansi
                    </h3>
                    <p class="text-xs sm:text-sm mt-2 leading-relaxed"
                       :class="isDark ? 'text-slate-300' : 'text-[#4a5565]'">
                        Lembar kerja resmi untuk seluruh tabel statistik sektoral <strong>{{ $dinas->nama_dinas }}</strong>. Klik tombol di bawah untuk membukanya langsung di dalam portal ini.
                    </p>

                    <!-- 3 Kotak Ringkasan Warna BPS (Reflow rapi di mobile) -->
                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-2.5 sm:gap-3">
                        <div class="px-4 py-3 sm:p-4 rounded-2xl border flex items-center justify-between sm:block"
                             :class="isDark ? 'bg-[#1c2736] border-[#2d3b4e]' : 'bg-[#faf6f1] border-[#e5d5c0]'">
                            <span class="text-[11px] font-semibold uppercase tracking-wider" :class="isDark ? 'text-slate-400' : 'text-[#5c5c5c]'">Ditugaskan</span>
                            <div class="text-xl sm:text-2xl font-bold sm:mt-1 stat-nums"
                                 :class="isDark ? 'text-white' : 'text-[#0b4f8a]'">
                                {{ $totalTabel }}
                            </div>
                        </div>
                        <div class="px-4 py-3 sm:p-4 rounded-2xl border flex items-center justify-between sm:block"
                             :class="isDark ? 'bg-[#2a1b0d]/50 border-[#9a3f00]/50' : 'bg-[#fff4ea] border-[#f58220]/50'">
                            <span class="text-[11px] font-semibold uppercase tracking-wider" :class="isDark ? 'text-[#f58220]' : 'text-[#9a3f00]'">Telah Diisi</span>
                            <div class="text-xl sm:text-2xl font-bold sm:mt-1 stat-nums" :class="isDark ? 'text-[#f58220]' : 'text-[#9a3f00]'" x-text="sudahDiisiCount">
                                {{ $sudahDiisi }}
                            </div>
                        </div>
                        <div class="px-4 py-3 sm:p-4 rounded-2xl border flex items-center justify-between sm:block"
                             :class="isDark ? 'bg-[#102618]/60 border-[#2e7d32]/60' : 'bg-[#eef7ed] border-[#6dc067]/60'">
                            <span class="text-[11px] font-semibold uppercase tracking-wider" :class="isDark ? 'text-[#6dc067]' : 'text-[#2e7d32]'">Diterima BPS</span>
                            <div class="text-xl sm:text-2xl font-bold sm:mt-1 stat-nums" :class="isDark ? 'text-[#6dc067]' : 'text-[#2e7d32]'">
                                {{ $dataMasuk }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pill CTA -->
                <div class="mt-7 pt-5 border-t" :class="isDark ? 'border-[#263244]' : 'border-[#e5d5c0]'">
                    @if (!empty($dinas->spreadsheet_url))
                        <a href="{{ route('dinas.embed') }}"
                           class="w-full min-h-[50px] inline-flex items-center justify-center gap-2.5 py-3.5 px-6 font-display font-bold text-sm rounded-full transition btn-tactile bg-[#0072bc] hover:bg-[#0b4f8a] text-white">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            <span>Buka Google Spreadsheet</span>
                        </a>
                    @else
                        <button disabled
                                class="w-full min-h-[50px] py-3.5 px-6 font-semibold text-sm rounded-full cursor-not-allowed"
                                :class="isDark ? 'bg-[#1c2736] text-slate-400' : 'bg-[#f0e5d7] text-[#6e6a64]'">
                            Spreadsheet Belum Tersedia
                        </button>
                    @endif
                </div>
            </div>

            <!-- Card Kanan (5 cols): Panduan Pengisian 4 Tahap -->
            <div class="lg:col-span-5 rounded-[28px] p-6 sm:p-7 border-[1.5px] flex flex-col justify-between transition-colors"
                 :class="isDark ? 'bg-[#151e29] border-[#2a374a]' : 'bg-[#f0e5d7] border-[#e5d5c0]'">
                <div>
                    <div class="flex items-center justify-between pb-3.5 border-b mb-4"
                         :class="isDark ? 'border-[#263244]' : 'border-[#d8c3a8]'">
                        <h3 class="font-display text-base font-extrabold tracking-tight"
                            :class="isDark ? 'text-white' : 'text-[#0b4f8a]'">
                            Alur Pengisian Data
                        </h3>
                        <span class="text-[11px] font-mono font-semibold" :class="isDark ? 'text-slate-400' : 'text-[#5c5c5c]'">4 LANGKAH</span>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-start gap-3 p-3.5 rounded-2xl border"
                             :class="isDark ? 'bg-[#1c2736] border-[#2d3b4e]' : 'bg-[#faf6f1] border-[#d8c3a8]'">
                            <span class="px-2.5 py-1 rounded-full bg-[#0072bc] text-white font-mono text-[11px] font-bold shrink-0">01</span>
                            <div>
                                <div class="text-xs font-bold" :class="isDark ? 'text-white' : 'text-[#0b4f8a]'">Buka Google Spreadsheet</div>
                                <p class="text-[11px] mt-0.5" :class="isDark ? 'text-slate-400' : 'text-[#5c5c5c]'">Tekan tombol biru Buka Google Spreadsheet di panel sebelah kiri.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 p-3.5 rounded-2xl border"
                             :class="isDark ? 'bg-[#1c2736] border-[#2d3b4e]' : 'bg-[#faf6f1] border-[#d8c3a8]'">
                            <span class="px-2.5 py-1 rounded-full bg-[#0072bc] text-white font-mono text-[11px] font-bold shrink-0">02</span>
                            <div>
                                <div class="text-xs font-bold" :class="isDark ? 'text-white' : 'text-[#0b4f8a]'">Isi Data pada Sheet Terkait</div>
                                <p class="text-[11px] mt-0.5" :class="isDark ? 'text-slate-400' : 'text-[#5c5c5c]'">Pilih sheet sesuai nomor tabel dan lengkapi isian statistiknya.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 p-3.5 rounded-2xl border"
                             :class="isDark ? 'bg-[#1c2736] border-[#2d3b4e]' : 'bg-[#faf6f1] border-[#d8c3a8]'">
                            <span class="px-2.5 py-1 rounded-full bg-[#f58220] text-[#1c2430] font-mono text-[11px] font-bold shrink-0">03</span>
                            <div>
                                <div class="text-xs font-bold" :class="isDark ? 'text-white' : 'text-[#0b4f8a]'">Konfirmasi "Tandai Selesai"</div>
                                <p class="text-[11px] mt-0.5" :class="isDark ? 'text-slate-400' : 'text-[#5c5c5c]'">Kembali ke daftar tabel di bawah dan tekan tombol Tandai Selesai.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 p-3.5 rounded-2xl border"
                             :class="isDark ? 'bg-[#1c2736] border-[#2d3b4e]' : 'bg-[#faf6f1] border-[#d8c3a8]'">
                            <span class="px-2.5 py-1 rounded-full bg-[#2e7d32] text-white font-mono text-[11px] font-bold shrink-0">04</span>
                            <div>
                                <div class="text-xs font-bold" :class="isDark ? 'text-white' : 'text-[#0b4f8a]'">Verifikasi Pembina BPS</div>
                                <p class="text-[11px] mt-0.5" :class="isDark ? 'text-slate-400' : 'text-[#5c5c5c]'">Tim BPS memeriksa data hingga berstatus Diterima BPS.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Daftar Rincian Tabel Data LSDA 2026 -->
        <div class="rounded-[28px] border-[1.5px] p-5 sm:p-7 space-y-5 transition-colors"
             :class="isDark ? 'bg-[#151e29] border-[#2a374a]' : 'bg-white border-[#e5d5c0]'">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b"
                 :class="isDark ? 'border-[#263244]' : 'border-[#e5d5c0]'">
                <div>
                    <h3 class="font-display text-lg sm:text-xl font-extrabold tracking-tight"
                        :class="isDark ? 'text-white' : 'text-[#0b4f8a]'">
                        Daftar Rincian Tabel Data (LSDA 2026)
                    </h3>
                    <p class="text-xs mt-1" :class="isDark ? 'text-slate-400' : 'text-[#5c5c5c]'">
                        Tandai status pengisian setelah menyelesaikan input pada Google Spreadsheet.
                    </p>
                </div>

                <!-- Search -->
                <div class="flex items-center">
                    <div class="relative w-full sm:w-72">
                        <input type="text"
                               x-model="searchTabel"
                               aria-label="Cari tabel"
                               placeholder="Cari tabel, subjek, catatan..."
                               class="text-xs rounded-full pl-9 pr-4 py-2.5 w-full border-[1.5px] transition focus:outline-none"
                               :class="isDark
                                  ? 'bg-[#1c2736] border-[#2d3b4e] text-white placeholder-slate-400 focus:border-[#f58220]'
                                  : 'bg-[#faf6f1] border-[#d8c3a8] text-[#1c2430] placeholder-[#6e6a64] focus:border-[#0072bc]'">
                        <svg class="w-4 h-4 text-slate-500 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </div>
            </div>

            <!-- Tabel Data List -->
            <div class="overflow-x-auto rounded-2xl border-[1.5px]"
                 :class="isDark ? 'border-[#263244]' : 'border-[#e5d5c0]'">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b font-bold text-[11px] uppercase tracking-wider select-none"
                            :class="isDark ? 'bg-[#1c2736] border-[#263244] text-slate-300' : 'bg-[#f0e5d7] border-[#e5d5c0] text-[#0b4f8a]'">
                            <th class="py-3 px-3 text-center w-14">
                                <button type="button" @click="sortBy('no')" class="inline-flex items-center justify-center gap-1 uppercase hover:opacity-80">
                                    <span>No</span>
                                    <span class="text-[10px] font-mono" x-text="sortCol === 'no' ? (sortDir === 'asc' ? '↑' : '↓') : '↕'" :class="sortCol === 'no' ? 'opacity-100' : 'opacity-40'"></span>
                                </button>
                            </th>
                            <th class="py-3 px-3 w-32">
                                <button type="button" @click="sortBy('sheet')" class="inline-flex items-center gap-1 uppercase hover:opacity-80">
                                    <span>Nama Sheet</span>
                                    <span class="text-[10px] font-mono" x-text="sortCol === 'sheet' ? (sortDir === 'asc' ? '↑' : '↓') : '↕'" :class="sortCol === 'sheet' ? 'opacity-100' : 'opacity-40'"></span>
                                </button>
                            </th>
                            <th class="py-3 px-4 min-w-[200px]">
                                <button type="button" @click="sortBy('nama')" class="inline-flex items-center gap-1 uppercase hover:opacity-80">
                                    <span>Nama Tabel &amp; Subjek</span>
                                    <span class="text-[10px] font-mono" x-text="sortCol === 'nama' ? (sortDir === 'asc' ? '↑' : '↓') : '↕'" :class="sortCol === 'nama' ? 'opacity-100' : 'opacity-40'"></span>
                                </button>
                            </th>
                            <th class="py-3 px-4 w-60 min-w-[210px]">
                                <button type="button" @click="sortBy('catatanDinas')" class="inline-flex items-center gap-1 uppercase hover:opacity-80">
                                    <span>Catatan dari Dinas</span>
                                    <span class="text-[10px] font-mono" x-text="sortCol === 'catatanDinas' ? (sortDir === 'asc' ? '↑' : '↓') : '↕'" :class="sortCol === 'catatanDinas' ? 'opacity-100' : 'opacity-40'"></span>
                                </button>
                            </th>
                            <th class="py-3 px-4 w-52 min-w-[180px]">
                                <button type="button" @click="sortBy('catatanBps')" class="inline-flex items-center gap-1 uppercase hover:opacity-80">
                                    <span>Catatan dari BPS</span>
                                    <span class="text-[10px] font-mono" x-text="sortCol === 'catatanBps' ? (sortDir === 'asc' ? '↑' : '↓') : '↕'" :class="sortCol === 'catatanBps' ? 'opacity-100' : 'opacity-40'"></span>
                                </button>
                            </th>
                            <th class="py-3 px-4 text-center w-36">
                                <button type="button" @click="sortBy('status')" class="inline-flex items-center justify-center gap-1 uppercase hover:opacity-80">
                                    <span>Status</span>
                                    <span class="text-[10px] font-mono" x-text="sortCol === 'status' ? (sortDir === 'asc' ? '↑' : '↓') : '↕'" :class="sortCol === 'status' ? 'opacity-100' : 'opacity-40'"></span>
                                </button>
                            </th>
                            <th class="py-3 px-4 text-center w-44">
                                <button type="button" @click="sortBy('aksi')" class="inline-flex items-center justify-center gap-1 uppercase hover:opacity-80">
                                    <span>Aksi Pengisian</span>
                                    <span class="text-[10px] font-mono" x-text="sortCol === 'aksi' ? (sortDir === 'asc' ? '↑' : '↓') : '↕'" :class="sortCol === 'aksi' ? 'opacity-100' : 'opacity-40'"></span>
                                </button>
                            </th>
                        </tr>
                    </thead>
                    <tbody x-ref="tabelBody" class="divide-y transition-colors"
                           :class="isDark ? 'divide-[#263244] text-slate-200' : 'divide-[#e5d5c0] text-[#1c2430]'">
                        @forelse ($tabels as $idx => $tabel)
                            <tr class="transition"
                                :class="isDark ? 'hover:bg-[#1c2736]/60' : 'hover:bg-[#faf6f1]'"
                                x-data="{ statusPengisian: '{{ $tabel->status_pengisian }}', toggling: false }"
                                data-no="{{ $idx + 1 }}"
                                data-sheet="{{ strtolower($tabel->no_tabel ?? '') }}"
                                data-nama="{{ strtolower($tabel->nama_tabel) }}"
                                data-catatan-dinas="{{ strtolower($tabel->catatan_dinas ?? '') }}"
                                data-catatan-bps="{{ strtolower($tabel->catatan_bps ?? '') }}"
                                data-status="{{ $tabel->data_masuk ? '1' : '0' }}"
                                data-aksi="{{ $tabel->status_pengisian === 'sudah_diisi' ? '1' : '0' }}"
                                data-search="{{ strtolower(trim(($tabel->nama_tabel ?? '') . ' ' . ($tabel->no_tabel ?? '') . ' ' . ($tabel->subjek_web ?? '') . ' ' . ($tabel->catatan_dinas ?? '') . ' ' . ($tabel->catatan_bps ?? ''))) }}">

                                <td class="py-3.5 px-3 text-center font-medium stat-nums" :class="isDark ? 'text-slate-400' : 'text-[#5c5c5c]'">
                                    {{ $idx + 1 }}
                                </td>

                                <td class="py-3.5 px-3">
                                    <div class="font-bold font-mono stat-nums" :class="isDark ? 'text-white' : 'text-[#0b4f8a]'">
                                        {{ $tabel->no_tabel ?? '-' }}
                                    </div>
                                    @if ($tabel->no_tabel_lsda2025)
                                        <div class="text-[10px] font-mono" :class="isDark ? 'text-slate-400' : 'text-[#5c5c5c]'">2025: {{ $tabel->no_tabel_lsda2025 }}</div>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4">
                                    <div class="font-semibold leading-snug" :class="isDark ? 'text-white' : 'text-[#1c2430]'">
                                        {{ $tabel->nama_tabel }}
                                    </div>
                                    @if ($tabel->subjek_web)
                                        <div class="mt-1.5">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold border"
                                                  :class="isDark ? 'bg-[#0072bc]/20 text-sky-300 border-[#0072bc]/40' : 'bg-[#eef5fc] text-[#0072bc] border-[#0072bc]/30'">
                                                {{ $tabel->subjek_web }}
                                            </span>
                                        </div>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4">
                                    @if ($tabel->catatan_dinas)
                                        <div @click="openCatatanModal({{ json_encode(['id' => $tabel->id, 'nama' => $tabel->nama_tabel, 'catatan' => $tabel->catatan_dinas ?? '']) }})"
                                             title="Klik untuk mengubah catatan dinas"
                                             class="group cursor-pointer p-2.5 rounded-xl border transition"
                                             :class="isDark ? 'bg-[#1c2736] border-[#2d3b4e] hover:border-[#0072bc]' : 'bg-[#faf6f1] border-[#d8c3a8] hover:border-[#0072bc]'">
                                            <div class="flex items-center justify-between gap-1.5 mb-1">
                                                <span class="text-[10px] font-bold uppercase tracking-wider" :class="isDark ? 'text-sky-300' : 'text-[#0072bc]'">Catatan Dinas</span>
                                                <span class="text-[10px] font-semibold opacity-75 group-hover:opacity-100">Ubah</span>
                                            </div>
                                            <p class="text-xs leading-relaxed break-words line-clamp-3">{{ $tabel->catatan_dinas }}</p>
                                        </div>
                                    @else
                                        <button type="button"
                                                @click="openCatatanModal({{ json_encode(['id' => $tabel->id, 'nama' => $tabel->nama_tabel, 'catatan' => '']) }})"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold border border-dashed transition"
                                                :class="isDark ? 'border-[#2d3b4e] text-slate-300 hover:border-[#0072bc]' : 'border-[#d8c3a8] text-[#5c5c5c] hover:text-[#0072bc] hover:border-[#0072bc]'">
                                            <span>+ Tambah Catatan</span>
                                        </button>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4">
                                    @if ($tabel->catatan_bps)
                                        <div class="p-2.5 rounded-xl border text-xs"
                                             :class="isDark ? 'bg-[#2a1b0d]/60 border-[#9a3f00]/50 text-[#fed7aa]' : 'bg-[#fff4ea] border-[#f58220]/50 text-[#7c3400]'">
                                            <div class="text-[10px] font-bold uppercase tracking-wider mb-1">Catatan BPS</div>
                                            <p class="text-xs leading-relaxed break-words line-clamp-3">{{ $tabel->catatan_bps }}</p>
                                        </div>
                                    @else
                                        <span class="text-xs" :class="isDark ? 'text-slate-500' : 'text-[#6e6a64]'">-</span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 text-center">
                                    @if ($tabel->data_masuk)
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[11px] font-semibold border"
                                              :class="isDark ? 'bg-[#102618] text-[#6dc067] border-[#2e7d32]' : 'bg-[#eef7ed] text-[#2e7d32] border-[#6dc067]'">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            <span>Diterima BPS</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-semibold border"
                                              :class="isDark ? 'bg-[#1c2736] text-slate-300 border-[#2d3b4e]' : 'bg-[#f0e5d7] text-[#5c5c5c] border-[#d8c3a8]'">
                                            Belum Diterima
                                        </span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 text-center">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <button type="button"
                                                :disabled="toggling"
                                                @click="
                                                    if (toggling) return;
                                                    toggling = true;
                                                    fetch('{{ route('dinas.tabel.toggle_status', $tabel->id) }}', {
                                                        method: 'POST',
                                                        headers: {
                                                            'Content-Type': 'application/json',
                                                            'Accept': 'application/json',
                                                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                                        },
                                                        body: JSON.stringify({})
                                                    })
                                                    .then(res => { if (!res.ok) throw new Error('Request failed'); return res.json(); })
                                                    .then(data => {
                                                        statusPengisian = data.status_pengisian;
                                                        sudahDiisiCount = data.sudah_diisi_count;
                                                        const tr = $el.closest('tr');
                                                        if (tr) tr.dataset.aksi = (data.status_pengisian === 'sudah_diisi' ? '1' : '0');
                                                    })
                                                    .catch(() => {})
                                                    .finally(() => { toggling = false; });
                                                "
                                                :title="statusPengisian === 'sudah_diisi' ? 'Klik untuk membatalkan tanda selesai' : 'Klik untuk menandai tabel ini telah Anda isi di spreadsheet'"
                                                class="px-3.5 py-2 rounded-full text-xs font-semibold transition btn-tactile whitespace-nowrap inline-flex items-center justify-center gap-1.5 group disabled:opacity-60"
                                                :class="statusPengisian === 'sudah_diisi'
                                                    ? 'bg-[#2e7d32] hover:bg-rose-700 text-white'
                                                    : (isDark
                                                        ? 'bg-[#1c2736] hover:bg-[#0072bc] text-white border border-[#2d3b4e]'
                                                        : 'bg-[#faf6f1] hover:bg-[#0072bc] hover:text-white text-[#0b4f8a] border border-[#d8c3a8]')">
                                            <span x-show="statusPengisian === 'sudah_diisi'" class="group-hover:hidden">Selesai</span>
                                            <span x-show="statusPengisian === 'sudah_diisi'" class="hidden group-hover:inline">Batalkan</span>
                                            <span x-show="statusPengisian !== 'sudah_diisi'">Tandai Selesai</span>
                                        </button>

                                        <button type="button"
                                                @click="openCatatanModal({{ json_encode(['id' => $tabel->id, 'nama' => $tabel->nama_tabel, 'catatan' => $tabel->catatan_dinas ?? '']) }})"
                                                title="Tambah atau ubah catatan dinas"
                                                aria-label="Ubah catatan dinas"
                                                class="w-9 h-9 rounded-full flex items-center justify-center border transition btn-tactile"
                                                :class="isDark ? 'border-[#2d3b4e] text-slate-300 hover:bg-[#1c2736]' : 'border-[#d8c3a8] text-[#5c5c5c] hover:bg-[#f0e5d7]'">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 text-center" :class="isDark ? 'text-slate-400' : 'text-[#5c5c5c]'">
                                    Belum ada daftar rincian tabel yang ditugaskan ke instansi Anda.
                                </td>
                            </tr>
                        @endforelse
                        @if ($tabels->count() > 0)
                            <tr x-show="filteredTotal === 0" style="display: none;">
                                <td colspan="7" class="py-10 text-center" :class="isDark ? 'text-slate-400' : 'text-[#5c5c5c]'">
                                    Tidak ada tabel yang sesuai dengan kata kunci pencarian Anda.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <!-- Pagination Footer -->
            @if ($tabels->count() > 0)
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-2 text-xs">
                    <div class="font-medium stat-nums" :class="isDark ? 'text-slate-400' : 'text-[#5c5c5c]'">
                        Menampilkan <strong :class="isDark ? 'text-white' : 'text-[#0b4f8a]'" x-text="pageRangeStart"></strong>–<strong :class="isDark ? 'text-white' : 'text-[#0b4f8a]'" x-text="pageRangeEnd"></strong> dari <strong :class="isDark ? 'text-white' : 'text-[#0b4f8a]'" x-text="filteredTotal"></strong> tabel
                    </div>

                    <div class="flex flex-wrap items-center justify-center gap-2">
                        <div class="flex items-center gap-1" x-show="totalPages > 1">
                            <button type="button"
                                    @click="goToPage(currentPage - 1)"
                                    :disabled="currentPage <= 1"
                                    class="min-h-[36px] px-3 py-1.5 rounded-full border-[1.5px] font-semibold transition btn-tactile disabled:opacity-40"
                                    :class="isDark ? 'bg-[#1c2736] border-[#2d3b4e] text-slate-200 hover:border-[#0072bc]' : 'bg-[#faf6f1] border-[#d8c3a8] text-[#0b4f8a] hover:bg-[#f0e5d7]'">
                                Sebelumnya
                            </button>

                            <template x-for="(p, i) in pageNumbers" :key="i">
                                <button type="button"
                                        @click="goToPage(p)"
                                        :disabled="p === '...'"
                                        x-text="p"
                                        class="min-w-[36px] min-h-[36px] px-2.5 py-1.5 rounded-full border-[1.5px] font-mono font-bold transition"
                                        :class="p === currentPage
                                            ? 'bg-[#0072bc] border-[#0072bc] text-white'
                                            : (p === '...'
                                                ? 'border-transparent cursor-default text-slate-400'
                                                : (isDark ? 'bg-[#1c2736] border-[#2d3b4e] text-slate-200 hover:border-[#0072bc]' : 'bg-[#faf6f1] border-[#d8c3a8] text-[#0b4f8a] hover:bg-[#f0e5d7]'))">
                                </button>
                            </template>

                            <button type="button"
                                    @click="goToPage(currentPage + 1)"
                                    :disabled="currentPage >= totalPages"
                                    class="min-h-[36px] px-3 py-1.5 rounded-full border-[1.5px] font-semibold transition btn-tactile disabled:opacity-40"
                                    :class="isDark ? 'bg-[#1c2736] border-[#2d3b4e] text-slate-200 hover:border-[#0072bc]' : 'bg-[#faf6f1] border-[#d8c3a8] text-[#0b4f8a] hover:bg-[#f0e5d7]'">
                                Berikutnya
                            </button>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="font-medium" :class="isDark ? 'text-slate-400' : 'text-[#5c5c5c]'">Baris:</span>
                            <select x-model="perPage"
                                    aria-label="Jumlah baris per halaman"
                                    class="text-xs rounded-full px-3 py-1.5 border-[1.5px] font-semibold transition focus:outline-none"
                                    :class="isDark ? 'bg-[#1c2736] border-[#2d3b4e] text-white' : 'bg-[#f0e5d7] border-[#d8c3a8] text-[#0b4f8a]'">
                                <option value="10">10</option>
                                <option value="20">20</option>
                                <option value="50">50</option>
                                <option value="all">Semua</option>
                            </select>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </main>

    <!-- Modal catatan mandiri tabel -->
    <div x-show="modalCatatan" x-transition style="display: none;"
         role="dialog" aria-modal="true" aria-label="Catatan Konfirmasi Tabel"
         @keydown.escape.window="modalCatatan = false"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-xs">
        <div @click.outside="modalCatatan = false"
             class="rounded-[28px] border-[1.5px] shadow-xl max-w-md w-full overflow-hidden transition-colors"
             :class="isDark ? 'bg-[#151e29] border-[#2a374a] text-white' : 'bg-white border-[#e5d5c0] text-[#1c2430]'">
            <div class="flex items-center justify-between px-6 py-4 border-b"
                 :class="isDark ? 'bg-[#1c2736] border-[#263244]' : 'bg-[#f0e5d7] border-[#e5d5c0]'">
                <h3 class="font-display text-base font-bold" :class="isDark ? 'text-white' : 'text-[#0b4f8a]'">Catatan Konfirmasi Tabel</h3>
                <button type="button" @click="modalCatatan = false" aria-label="Tutup modal" class="w-9 h-9 rounded-full flex items-center justify-center hover:bg-black/10 transition">✕</button>
            </div>

            <form :action="'{{ url('portal/tabel') }}/' + activeTabel.id + '/catatan'" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider mb-1" :class="isDark ? 'text-slate-400' : 'text-[#5c5c5c]'">Tabel</div>
                    <div class="text-xs font-semibold p-3 rounded-2xl border leading-relaxed"
                         :class="isDark ? 'bg-[#1c2736] border-[#2d3b4e] text-white' : 'bg-[#faf6f1] border-[#d8c3a8] text-[#1c2430]'"
                         x-text="activeTabel.nama"></div>
                </div>

                <div>
                    <label for="catatan-dinas-textarea" class="block text-xs font-bold uppercase tracking-wider mb-1.5"
                           :class="isDark ? 'text-slate-300' : 'text-[#0b4f8a]'">
                        Catatan dari Instansi Anda
                    </label>
                    <textarea id="catatan-dinas-textarea" name="catatan_dinas"
                              rows="3"
                              x-model="activeTabel.catatan"
                              placeholder="Misal: Data tahun 2025 sudah diinput lengkap di sheet 3..."
                              class="w-full px-3.5 py-2.5 rounded-2xl text-xs border-[1.5px] focus:outline-none"
                              :class="isDark ? 'bg-[#1c2736] border-[#2d3b4e] text-white focus:border-[#f58220]' : 'bg-[#faf6f1] border-[#d8c3a8] text-[#1c2430] focus:border-[#0072bc]'"></textarea>
                </div>

                <div class="pt-2 flex gap-2.5">
                    <button type="button" @click="modalCatatan = false"
                            class="w-1/2 min-h-[44px] py-2.5 px-4 border-[1.5px] text-xs font-semibold rounded-full btn-tactile"
                            :class="isDark ? 'border-[#2d3b4e] text-slate-300 hover:bg-[#1c2736]' : 'border-[#d8c3a8] text-[#1c2430] hover:bg-[#f0e5d7]'">
                        Batal
                    </button>
                    <button type="submit"
                            class="w-1/2 min-h-[44px] py-2.5 px-4 font-bold text-xs rounded-full btn-tactile bg-[#0072bc] hover:bg-[#0b4f8a] text-white">
                        Simpan Catatan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal update profil PIC & ganti PIN -->
    <div x-show="modalProfile" x-transition style="display: none;"
         role="dialog" aria-modal="true" aria-label="Perbarui Profil dan PIN"
         @keydown.escape.window="modalProfile = false"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-xs">
        <div @click.outside="modalProfile = false"
             class="rounded-[28px] border-[1.5px] shadow-xl max-w-md w-full overflow-hidden transition-colors"
             :class="isDark ? 'bg-[#151e29] border-[#2a374a] text-white' : 'bg-white border-[#e5d5c0] text-[#1c2430]'">
            <div class="flex items-center justify-between px-6 py-4 border-b"
                 :class="isDark ? 'bg-[#1c2736] border-[#263244]' : 'bg-[#f0e5d7] border-[#e5d5c0]'">
                <div>
                    <h3 class="font-display text-base font-bold" :class="isDark ? 'text-white' : 'text-[#0b4f8a]'">Perbarui Profil &amp; PIN</h3>
                    <p class="text-[11px]" :class="isDark ? 'text-slate-400' : 'text-[#5c5c5c]'">{{ $dinas->nama_dinas }}</p>
                </div>
                <button type="button" @click="modalProfile = false" aria-label="Tutup modal" class="w-9 h-9 rounded-full flex items-center justify-center hover:bg-black/10 transition">✕</button>
            </div>

            <form action="{{ route('dinas.profile.update') }}" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label for="profile-pic-name" class="block text-xs font-bold mb-1" :class="isDark ? 'text-slate-300' : 'text-[#0b4f8a]'">
                        Nama lengkap PIC <span class="text-[#9a3f00]">*</span>
                    </label>
                    <input id="profile-pic-name" type="text" name="pic_name" value="{{ old('pic_name', $dinas->pic_name) }}" required
                           class="w-full px-3.5 py-2.5 rounded-2xl text-xs border-[1.5px] focus:outline-none"
                           :class="isDark ? 'bg-[#1c2736] border-[#2d3b4e] text-white focus:border-[#f58220]' : 'bg-[#faf6f1] border-[#d8c3a8] text-[#1c2430] focus:border-[#0072bc]'">
                </div>

                <div>
                    <label for="profile-pic-phone" class="block text-xs font-bold mb-1" :class="isDark ? 'text-slate-300' : 'text-[#0b4f8a]'">
                        Nomor WhatsApp / HP <span class="text-[#9a3f00]">*</span>
                    </label>
                    <input id="profile-pic-phone" type="text" name="pic_phone" value="{{ old('pic_phone', $dinas->pic_phone) }}" required
                           placeholder="Contoh: 081234567890"
                           class="w-full px-3.5 py-2.5 rounded-2xl text-xs font-mono border-[1.5px] focus:outline-none"
                           :class="isDark ? 'bg-[#1c2736] border-[#2d3b4e] text-white focus:border-[#f58220]' : 'bg-[#faf6f1] border-[#d8c3a8] text-[#1c2430] focus:border-[#0072bc]'">
                </div>

                <div class="pt-3 border-t space-y-3" :class="isDark ? 'border-[#263244]' : 'border-[#e5d5c0]'">
                    <div class="text-xs font-bold" :class="isDark ? 'text-slate-300' : 'text-[#0b4f8a]'">Ganti PIN Akses (Opsional)</div>
                    <div>
                        <input type="password" name="current_pin" placeholder="PIN saat ini" aria-label="PIN saat ini"
                               class="w-full px-3.5 py-2.5 rounded-2xl text-xs border-[1.5px] focus:outline-none"
                               :class="isDark ? 'bg-[#1c2736] border-[#2d3b4e] text-white focus:border-[#f58220]' : 'bg-[#faf6f1] border-[#d8c3a8] text-[#1c2430] focus:border-[#0072bc]'">
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <input type="password" name="new_pin" placeholder="PIN baru (min 4 digit)" aria-label="PIN baru"
                               class="w-full px-3.5 py-2.5 rounded-2xl text-xs border-[1.5px] focus:outline-none"
                               :class="isDark ? 'bg-[#1c2736] border-[#2d3b4e] text-white focus:border-[#f58220]' : 'bg-[#faf6f1] border-[#d8c3a8] text-[#1c2430] focus:border-[#0072bc]'">
                        <input type="password" name="new_pin_confirmation" placeholder="Ulangi PIN baru" aria-label="Konfirmasi PIN baru"
                               class="w-full px-3.5 py-2.5 rounded-2xl text-xs border-[1.5px] focus:outline-none"
                               :class="isDark ? 'bg-[#1c2736] border-[#2d3b4e] text-white focus:border-[#f58220]' : 'bg-[#faf6f1] border-[#d8c3a8] text-[#1c2430] focus:border-[#0072bc]'">
                    </div>
                </div>

                <div class="pt-2 flex gap-2.5">
                    <button type="button" @click="modalProfile = false"
                            class="w-1/2 min-h-[44px] py-2.5 px-4 border-[1.5px] text-xs font-semibold rounded-full btn-tactile"
                            :class="isDark ? 'border-[#2d3b4e] text-slate-300 hover:bg-[#1c2736]' : 'border-[#d8c3a8] text-[#1c2430] hover:bg-[#f0e5d7]'">
                        Batal
                    </button>
                    <button type="submit"
                            class="w-1/2 min-h-[44px] py-2.5 px-4 font-bold text-xs rounded-full btn-tactile bg-[#0072bc] hover:bg-[#0b4f8a] text-white">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Floating WhatsApp Layanan SELADA BPS -->
    @php
        $seladaWaText = rawurlencode("Halo Selada (Sistem Layanan Data) BPS Lampung Selatan, saya dari {$dinas->nama_dinas} ingin berkonsultasi terkait layanan data LSDA 2026.");
    @endphp
    <div class="fixed bottom-5 right-5 sm:bottom-6 sm:right-6 z-40 group flex items-center gap-2.5">
        <div class="pointer-events-none hidden sm:flex items-center px-3.5 py-2 rounded-full border text-xs font-semibold shadow-lg whitespace-nowrap opacity-0 translate-x-1 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-150"
             :class="isDark ? 'bg-[#151e29] border-[#2d3b4e] text-white' : 'bg-[#faf6f1] border-[#d8c3a8] text-[#0b4f8a]'">
            <span>Hubungi Pelayanan SELADA</span>
        </div>

        <div class="relative wa-float-btn">
            <span class="wa-float-halo absolute inset-0 rounded-full bg-[#2e7d32]/45 pointer-events-none" aria-hidden="true"></span>
            <a href="https://wa.me/6285819111803?text={{ $seladaWaText }}"
               target="_blank"
               rel="noopener noreferrer"
               aria-label="Hubungi Pelayanan WhatsApp SELADA BPS Lampung Selatan"
               title="Hubungi Pelayanan WhatsApp SELADA (Sistem Layanan Data) BPS Lampung Selatan"
               class="relative z-10 w-16 h-16 rounded-full bg-[#2e7d32] hover:bg-[#1b5e20] text-white border-2 border-white/90 shadow-xl flex items-center justify-center transition-all duration-200 group-hover:scale-105 btn-tactile">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969s-4.453-10-9.969-10zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.531.078-1.219.109-1.969-.125-.453-.141-1.047-.344-1.797-.672-3.156-1.359-5.219-4.531-5.375-4.734-.156-.219-1.281-1.703-1.281-3.25s.813-2.313 1.094-2.625c.281-.313.625-.391.828-.391.203 0 .422.016.609.016.188 0 .453-.078.703.531.266.625.891 2.172.969 2.328.078.156.125.344.016.547-.109.203-.156.344-.313.516-.156.188-.328.406-.469.547-.156.156-.328.328-.141.641.188.313.844 1.391 1.813 2.25 1.25 1.109 2.297 1.453 2.609 1.609.313.156.5.125.688-.094.188-.219.797-.938 1.016-1.25.219-.313.422-.266.719-.156.297.109 1.875.891 2.188 1.047.313.156.516.234.594.359.078.125.078.734-.172 1.438z"/>
                </svg>
            </a>
        </div>
    </div>
</div>
@endsection
