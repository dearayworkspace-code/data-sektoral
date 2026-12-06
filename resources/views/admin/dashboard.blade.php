@extends('layouts.app')

@section('title', 'Dashboard Admin BPS - Mapping Data Dinas & LSDA 2026')

@section('content')
<div class="min-h-screen flex flex-col font-sans transition-colors duration-200"
     :class="isDark ? 'bg-[#0e141b] text-slate-100' : 'bg-[#faf6f1] text-[#1c2430]'"
     x-data="{
        modalAdd: false,
        modalImport: false,
        modalEdit: false,
        modalReset: false,
        modalTables: false,
        modalEvaluasi: false,
        catatanEvaluasiBps: '',
        editData: { id: '', nama_dinas: '', spreadsheet_url: '', shortlink: '', petugas_bps: '', evaluasi: '', pic_name: '', pic_phone: '' },
        resetData: { id: '', nama_dinas: '' },
        viewingDinas: { id: '', nama_dinas: '', tables: [] },
        openEdit(item) {
            this.editData = { ...item };
            this.modalEdit = true;
        },
        openReset(item) {
            this.resetData = { id: item.id, nama_dinas: item.nama_dinas };
            this.modalReset = true;
        },
        openTables(item) {
            this.viewingDinas = {
                id: item.id,
                nama_dinas: item.nama_dinas,
                tables: item.tabels || []
            };
            this.modalTables = true;
        },
        openEvaluasi(evaluasi) {
            this.catatanEvaluasiBps = evaluasi;
            this.modalEvaluasi = true;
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

            <div class="flex items-center gap-2.5 text-xs">
                <button type="button"
                        @click="toggleTheme()"
                        class="w-11 h-11 rounded-full border-[1.5px] flex items-center justify-center transition btn-tactile"
                        :class="isDark
                            ? 'bg-[#1c2736] hover:border-[#6dc067] text-slate-200 border-[#2d3b4e]'
                            : 'bg-white hover:bg-[#f0e5d7] text-[#1c2430] border-[#d8c3a8]'"
                        title="Beralih tema terang/gelap"
                        aria-label="Beralih tema terang/gelap">
                    <svg x-show="!isDark" class="w-4 h-4 text-[#9a3f00]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <svg x-show="isDark" x-cloak class="w-4 h-4 text-[#6dc067]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                </button>

                <span class="hidden md:inline px-3 py-1.5 rounded-full border"
                      :class="isDark ? 'bg-[#1c2736] border-[#2d3b4e] text-slate-300' : 'bg-[#f0e5d7] border-[#e5d5c0] text-[#4a5565]'">
                    Hai, <strong :class="isDark ? 'text-white' : 'text-[#0b4f8a]'">{{ Auth::guard('admin')->user()->name }}</strong>
                </span>

                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            title="Keluar dari sesi"
                            aria-label="Keluar dari sesi"
                            class="w-11 h-11 rounded-full border-[1.5px] flex items-center justify-center transition btn-tactile"
                            :class="isDark
                                ? 'bg-[#1c2736] hover:bg-rose-950/50 text-slate-300 hover:text-rose-400 border-[#2d3b4e]'
                                : 'bg-white hover:bg-rose-50 text-[#5c5c5c] hover:text-rose-700 border-[#d8c3a8]'">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <main class="flex-1 w-full px-4 sm:px-6 lg:px-10 xl:px-12 py-6 sm:py-8 space-y-6">

        <!-- Color-Coded Editorial Metric Cards (24px Radius) -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            <!-- Total Dinas (Warm Beige + BPS Blue) -->
            <div class="rounded-[24px] p-5 sm:p-6 border-[1.5px] transition-colors"
                 :class="isDark ? 'bg-[#151e29] border-[#2a374a]' : 'bg-[#f0e5d7] border-[#e5d5c0]'">
                <div class="text-[11px] font-mono font-semibold uppercase tracking-wider"
                     :class="isDark ? 'text-slate-400' : 'text-[#5c5c5c]'">
                    Kontributor Data
                </div>
                <div class="font-display text-3xl sm:text-4xl font-extrabold tracking-tight mt-2 stat-nums"
                     :class="isDark ? 'text-white' : 'text-[#0b4f8a]'">
                    {{ $stats['total'] }}
                </div>
                <div class="text-xs font-medium mt-1" :class="isDark ? 'text-slate-400' : 'text-[#4a5565]'">Dinas / Instansi</div>
            </div>

            <!-- Narahubung (Soft Green + BPS Green) -->
            <div class="rounded-[24px] p-5 sm:p-6 border-[1.5px] transition-colors"
                 :class="isDark ? 'bg-[#102618]/70 border-[#2e7d32]/60' : 'bg-[#eef7ed] border-[#6dc067]/70'">
                <div class="text-[11px] font-mono font-semibold uppercase tracking-wider"
                     :class="isDark ? 'text-[#6dc067]' : 'text-[#2e7d32]'">
                    Narahubung Aktif
                </div>
                <div class="font-display text-3xl sm:text-4xl font-extrabold tracking-tight mt-2 stat-nums"
                     :class="isDark ? 'text-[#6dc067]' : 'text-[#2e7d32]'">
                    {{ $stats['sudah_isi'] }}
                </div>
                <div class="text-xs font-medium mt-1" :class="isDark ? 'text-slate-300' : 'text-[#1b5e20]'">Perwakilan Instansi</div>
            </div>

            <!-- Total Tabel LSDA (White + BPS Blue) -->
            <div class="rounded-[24px] p-5 sm:p-6 border-[1.5px] transition-colors"
                 :class="isDark ? 'bg-[#151e29] border-[#2a374a]' : 'bg-white border-[#e5d5c0]'">
                <div class="text-[11px] font-mono font-semibold uppercase tracking-wider"
                     :class="isDark ? 'text-sky-300' : 'text-[#0072bc]'">
                    Tabel LSDA 2026
                </div>
                <div class="font-display text-3xl sm:text-4xl font-extrabold tracking-tight mt-2 stat-nums"
                     :class="isDark ? 'text-sky-300' : 'text-[#0072bc]'">
                    {{ $stats['total_tabel'] }}
                </div>
                <div class="text-xs font-medium mt-1" :class="isDark ? 'text-slate-400' : 'text-[#5c5c5c]'">Total Tabel</div>
            </div>

            <!-- Tabel Terverifikasi (Soft Orange + BPS Orange) -->
            <div class="rounded-[24px] p-5 sm:p-6 border-[1.5px] transition-colors"
                 :class="isDark ? 'bg-[#2a1b0d]/70 border-[#9a3f00]/60' : 'bg-[#fff4ea] border-[#f58220]/70'">
                <div class="text-[11px] font-mono font-semibold uppercase tracking-wider"
                     :class="isDark ? 'text-[#f58220]' : 'text-[#9a3f00]'">
                    Tabel Terverifikasi
                </div>
                <div class="font-display text-3xl sm:text-4xl font-extrabold tracking-tight mt-2 stat-nums"
                     :class="isDark ? 'text-[#f58220]' : 'text-[#9a3f00]'">
                    {{ $stats['tabel_data_masuk'] }}
                </div>
                <div class="text-xs font-medium mt-1" :class="isDark ? 'text-slate-300' : 'text-[#7c3400]'">Data Masuk BPS</div>
            </div>
        </div>

        <!-- Action Bar -->
        <div class="rounded-[24px] p-4 sm:p-5 border-[1.5px] flex flex-col lg:flex-row items-center justify-between gap-4 transition-colors"
             :class="isDark ? 'bg-[#151e29] border-[#2a374a]' : 'bg-white border-[#e5d5c0]'">

            <form method="GET" action="{{ route('admin.dashboard') }}" class="flex flex-wrap items-center gap-2 w-full lg:w-auto flex-1">
                <div class="relative flex-1 min-w-[220px]">
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           aria-label="Cari dinas"
                           placeholder="Cari dinas, pembina BPS, shortlink, PIC..."
                           class="w-full pl-9 pr-4 py-2.5 text-xs rounded-full border-[1.5px] transition focus:outline-none"
                           :class="isDark
                              ? 'bg-[#1c2736] border-[#2d3b4e] text-white placeholder-slate-400 focus:border-[#f58220]'
                              : 'bg-[#faf6f1] border-[#d8c3a8] text-[#1c2430] placeholder-[#6e6a64] focus:border-[#0072bc]'">
                    <svg class="w-4 h-4 text-slate-500 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>

                <select name="status"
                        aria-label="Filter status dinas"
                        onchange="this.form.submit()"
                        class="text-xs rounded-full px-4 py-2.5 border-[1.5px] font-semibold transition focus:outline-none"
                        :class="isDark
                           ? 'bg-[#1c2736] border-[#2d3b4e] text-white focus:border-[#f58220]'
                           : 'bg-[#f0e5d7] border-[#d8c3a8] text-[#0b4f8a] focus:border-[#0072bc]'">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Sudah Aktif / PIC Lengkap</option>
                    <option value="belum" {{ request('status') === 'belum' ? 'selected' : '' }}>Belum Lengkapi PIC</option>
                    <option value="tanpa_link" {{ request('status') === 'tanpa_link' ? 'selected' : '' }}>Belum Ada Link Spreadsheet</option>
                    <option value="ada_evaluasi" {{ request('status') === 'ada_evaluasi' ? 'selected' : '' }}>Ada Catatan Evaluasi</option>
                </select>

                <button type="submit"
                        class="px-4 py-2.5 rounded-full text-xs font-bold transition btn-tactile bg-[#0072bc] hover:bg-[#0b4f8a] text-white">
                    Cari
                </button>
                @if (request()->hasAny(['q', 'status']))
                    <a href="{{ route('admin.dashboard') }}" class="text-xs font-semibold text-rose-600 dark:text-rose-400 hover:underline px-2">Reset</a>
                @endif
            </form>

            <div class="flex flex-wrap items-center gap-2 w-full lg:w-auto justify-end">
                <button type="button" @click="modalAdd = true"
                        class="px-4 py-2.5 bg-[#0072bc] hover:bg-[#0b4f8a] text-white text-xs font-bold rounded-full transition btn-tactile flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Dinas</span>
                </button>

                <button type="button" @click="modalImport = true"
                        class="px-4 py-2.5 bg-[#2e7d32] hover:bg-[#1b5e20] text-white text-xs font-bold rounded-full transition btn-tactile flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    <span>Import LSDA</span>
                </button>

                <a href="{{ route('admin.dinas.template') }}"
                   class="px-4 py-2.5 text-xs font-semibold rounded-full border-[1.5px] transition btn-tactile flex items-center gap-1.5"
                   :class="isDark ? 'bg-[#1c2736] hover:border-[#f58220] text-slate-200 border-[#2d3b4e]' : 'bg-[#faf6f1] hover:bg-[#f0e5d7] text-[#1c2430] border-[#d8c3a8]'">
                    <span>Template</span>
                </a>

                <a href="{{ route('admin.dinas.export') }}"
                   class="px-4 py-2.5 text-xs font-semibold rounded-full border-[1.5px] transition btn-tactile flex items-center gap-1.5"
                   :class="isDark ? 'bg-[#1c2736] hover:border-[#6dc067] text-slate-200 border-[#2d3b4e]' : 'bg-[#faf6f1] hover:bg-[#eef7ed] text-[#2e7d32] border-[#6dc067]/70'">
                    <span>Ekspor XLSX</span>
                </a>
            </div>
        </div>

        <!-- Dinas Data Table -->
        <div class="rounded-[24px] border-[1.5px] overflow-hidden transition-colors"
             :class="isDark ? 'bg-[#151e29] border-[#2a374a]' : 'bg-white border-[#e5d5c0]'">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b font-bold text-[11px] uppercase tracking-wider"
                            :class="isDark ? 'bg-[#1c2736] border-[#263244] text-slate-300' : 'bg-[#f0e5d7] border-[#e5d5c0] text-[#0b4f8a]'">
                            <th class="py-2.5 px-3 w-10 text-center">No</th>
                            <th class="py-2.5 px-4 min-w-[220px]">Nama Dinas / Instansi</th>
                            <th class="py-2.5 px-3 w-28">PJ BPS</th>
                            <th class="py-2.5 px-4 min-w-[180px]">Link Spreadsheet</th>
                            <th class="py-2.5 px-3 text-center w-28">Tabel LSDA</th>
                            <th class="py-2.5 px-4 w-28">PIN Akses</th>
                            <th class="py-2.5 px-4 min-w-[160px]">Kontak PIC</th>
                            <th class="py-2.5 px-4 text-center w-32">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y transition-colors"
                           :class="isDark ? 'divide-slate-800 text-slate-200' : 'divide-slate-100 text-slate-700'">
                        @forelse ($dinasList as $index => $item)
                            <tr class="transition"
                                :class="isDark ? 'hover:bg-slate-800/30' : 'hover:bg-slate-50/80'"
                                x-data="{ showPin: false }">
                                <td class="py-3 px-3 text-center text-slate-400 font-medium stat-nums">
                                    {{ $dinasList->firstItem() + $index }}
                                </td>

                                <!-- Nama Dinas & Shortlink -->
                                <td class="py-3 px-4">
                                    <div class="font-semibold leading-snug"
                                         :class="isDark ? 'text-white' : 'text-slate-900'">
                                        {{ $item->nama_dinas }}
                                    </div>
                                    <div class="flex flex-wrap items-center gap-1.5 mt-1">
                                        @if ($item->shortlink)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-mono border"
                                                  :class="isDark ? 'bg-[#131b2e] text-slate-300 border-slate-700' : 'bg-slate-100 text-slate-600 border-slate-200'">
                                                {{ $item->shortlink }}
                                            </span>
                                        @endif
                                        @if ($item->evaluasi)
                                            <button type="button" 
                                                    @click="openEvaluasi({{ json_encode($item->evaluasi) }})"
                                                    class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-medium border transition btn-tactile cursor-pointer"
                                                    :class="isDark ? 'bg-amber-950/25 text-amber-300 border-amber-500/30 hover:bg-amber-900/40' : 'bg-amber-50 text-amber-800 border-amber-200 hover:bg-amber-100'"
                                                    title="Klik untuk melihat catatan evaluasi BPS">
                                                <svg class="w-3 h-3 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                                <span>Ada Evaluasi</span>
                                            </button>
                                        @endif
                                    </div>
                                    @if ($item->last_login_at)
                                        <div class="text-[10px] text-slate-400 mt-0.5 stat-nums">Terakhir diakses: {{ $item->last_login_at->format('d/m/Y H:i') }}</div>
                                    @else
                                        <div class="text-[10px] text-amber-500 font-medium mt-0.5">Belum login</div>
                                    @endif
                                </td>

                                <!-- PJ BPS -->
                                <td class="py-3 px-3 font-medium"
                                    :class="isDark ? 'text-slate-200' : 'text-slate-700'">
                                    {{ $item->petugas_bps ? ucwords(strtolower($item->petugas_bps)) : '-' }}
                                </td>

                                <!-- Link Spreadsheet -->
                                <td class="py-3 px-4">
                                    @if (!empty($item->spreadsheet_url))
                                        <div class="flex items-center gap-1.5 text-blue-500">
                                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                                            <a href="{{ $item->spreadsheet_url }}" target="_blank" class="max-w-[170px] truncate text-[11px] font-medium hover:underline" title="{{ $item->spreadsheet_url }}">
                                                {{ $item->spreadsheet_url }}
                                            </a>
                                        </div>
                                    @else
                                        <span class="text-rose-500 italic text-[11px] font-medium">Belum dimapping</span>
                                    @endif
                                </td>

                                <!-- Rincian Tabel LSDA (Tombol Modal) -->
                                <td class="py-3 px-3 text-center">
                                    @php
                                        $tCount = $item->tabels->count();
                                        $masukCount = $item->tabels->where('data_masuk', true)->count();
                                    @endphp
                                    <button type="button" 
                                            @click="openTables({{ json_encode($item) }})"
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md font-medium text-[11px] border transition btn-tactile stat-nums"
                                            :class="isDark 
                                               ? 'bg-blue-950/30 hover:bg-blue-900/40 text-blue-300 border-blue-800/40' 
                                               : 'bg-blue-50 hover:bg-blue-100 text-blue-700 border-blue-200'"
                                            title="Klik untuk melihat dan memverifikasi rincian tabel">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                        <span>{{ $tCount }} Tabel</span>
                                        <span class="text-[10px]" :class="isDark ? 'text-sky-300' : 'text-blue-500'">({{ $masukCount }})</span>
                                    </button>
                                </td>

                                <!-- Kolom PIN + Salin -->
                                <td class="py-3 px-4" x-data="{ copied: false }">
                                    <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border"
                                         :class="isDark ? 'bg-[#1c2736] border-[#2d3b4e]' : 'bg-[#faf6f1] border-[#d8c3a8]'">
                                        <span class="font-mono font-semibold tracking-wider text-xs stat-nums"
                                              x-text="showPin ? '{{ $item->plain_pin }}' : '••••••'">
                                        </span>
                                        <button type="button"
                                                @click="showPin = !showPin"
                                                class="text-slate-500 hover:text-[#0072bc] dark:text-slate-400 dark:hover:text-white transition"
                                                :title="showPin ? 'Sembunyikan PIN' : 'Lihat PIN asli'"
                                                :aria-label="showPin ? 'Sembunyikan PIN' : 'Lihat PIN asli'">
                                            <svg x-show="!showPin" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            <svg x-show="showPin" x-cloak class="w-3.5 h-3.5 text-[#0072bc]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                                        </button>
                                        <button type="button"
                                                @click="navigator.clipboard.writeText('{{ $item->plain_pin }}'); copied = true; setTimeout(() => copied = false, 1500)"
                                                class="text-slate-500 hover:text-[#2e7d32] dark:text-slate-400 dark:hover:text-[#6dc067] transition"
                                                title="Salin PIN"
                                                aria-label="Salin PIN">
                                            <svg x-show="!copied" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                            <span x-show="copied" x-cloak class="text-[10px] font-bold text-[#2e7d32] dark:text-[#6dc067]">✓</span>
                                        </button>
                                    </div>
                                </td>

                                <!-- Kontak PIC -->
                                <td class="py-3 px-4">
                                    @if ($item->pic_name)
                                        <div class="font-medium" :class="isDark ? 'text-white' : 'text-slate-900'">{{ ucwords(strtolower($item->pic_name)) }}</div>
                                        <div class="text-[11px] text-slate-400 flex items-center gap-1 mt-0.5">
                                            <span class="stat-nums">{{ $item->pic_phone }}</span>
                                            @php
                                                $waClean = preg_replace('/[^0-9]/', '', $item->pic_phone);
                                                if (str_starts_with($waClean, '0')) {
                                                    $waClean = '62' . substr($waClean, 1);
                                                }
                                            @endphp
                                            <a href="https://wa.me/{{ $waClean }}" target="_blank" class="text-emerald-500 hover:text-emerald-400 font-medium" title="Chat via WhatsApp">
                                                [WA]
                                            </a>
                                        </div>
                                    @else
                                        <span class="text-slate-400 italic">Belum mengisi</span>
                                    @endif
                                </td>

                                <!-- Aksi -->
                                <td class="py-3 px-4 text-center">
                                    <div class="flex items-center justify-center gap-1">
                                        <!-- Edit -->
                                        <button type="button" 
                                                @click="openEdit({{ json_encode([
                                                    'id' => (string) $item->id,
                                                    'nama_dinas' => (string) $item->nama_dinas,
                                                    'spreadsheet_url' => (string) ($item->spreadsheet_url ?? ''),
                                                    'shortlink' => (string) ($item->shortlink ?? ''),
                                                    'petugas_bps' => (string) ($item->petugas_bps ?? ''),
                                                    'evaluasi' => (string) ($item->evaluasi ?? ''),
                                                    'pic_name' => (string) ($item->pic_name ?? ''),
                                                    'pic_phone' => (string) ($item->pic_phone ?? '')
                                                ]) }})"
                                                title="Edit Data Dinas"
                                                class="p-1.5 rounded-lg transition btn-tactile"
                                                :class="isDark ? 'text-slate-400 hover:text-white hover:bg-slate-800' : 'text-slate-500 hover:text-blue-600 hover:bg-slate-100'">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                        </button>

                                        <!-- Reset PIN -->
                                        <button type="button" 
                                                @click="openReset({{ json_encode([
                                                    'id' => (string) $item->id,
                                                    'nama_dinas' => (string) $item->nama_dinas
                                                ]) }})"
                                                title="Reset PIN"
                                                class="p-1.5 rounded-lg transition btn-tactile"
                                                :class="isDark ? 'text-slate-400 hover:text-amber-400 hover:bg-slate-800' : 'text-slate-500 hover:text-amber-600 hover:bg-amber-50'">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                                        </button>

                                        <!-- Delete -->
                                        <form action="{{ route('admin.dinas.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data dinas ini beserta rincian tabelnya?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    title="Hapus Dinas"
                                                    class="p-1.5 rounded-lg transition btn-tactile"
                                                    :class="isDark ? 'text-slate-400 hover:text-rose-400 hover:bg-slate-800' : 'text-slate-500 hover:text-rose-600 hover:bg-rose-50'">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-8 text-center text-slate-400">
                                    Tidak ada data dinas yang sesuai dengan pencarian atau filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Table Footer: Pagination & Dropdown Limit Baris (Di Bawah Tabel Bagian Kanan) -->
            <div class="px-4 py-3 border-t flex flex-col sm:flex-row items-center justify-between gap-3 transition-colors"
                 :class="isDark ? 'border-slate-800 bg-[#131b2e]/40' : 'border-slate-100 bg-slate-50/50'">
                <!-- Left: Pagination Links -->
                <div class="flex-1 w-full sm:w-auto">
                    {{ $dinasList->links() }}
                </div>

                <!-- Right: Dropdown Pemilih Limit Baris Tabel (10, 20, 50, 100) -->
                <div class="flex items-center gap-2 shrink-0 self-end sm:self-center">
                    <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">Tampilkan:</span>
                    <select onchange="window.location.href = this.value" 
                            class="text-xs rounded-lg px-2.5 py-1.5 border transition font-medium focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:outline-none cursor-pointer"
                            :class="isDark ? 'bg-[#131b2e] border-slate-700 text-white' : 'bg-white border-slate-200 text-slate-700'">
                        @foreach ([10, 20, 50, 100] as $limit)
                            <option value="{{ request()->fullUrlWithQuery(['per_page' => $limit, 'page' => 1]) }}"
                                    {{ request('per_page', 10) == $limit ? 'selected' : '' }}>
                                {{ $limit }} baris
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal rincian tabel dinas -->
    <div x-show="modalTables" x-transition role="dialog" aria-modal="true" aria-label="Rincian Tabel Dinas" @keydown.escape.window="modalTables = false" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-xs">
        <div @click.outside="modalTables = false" 
             class="rounded-xl shadow-xl max-w-4xl w-full p-6 border max-h-[85vh] flex flex-col transition-colors"
             :class="isDark ? 'bg-[#0d1424] border-slate-800 text-white' : 'bg-white border-slate-200 text-slate-900'">
            <div class="flex items-center justify-between pb-3 border-b shrink-0"
                 :class="isDark ? 'border-slate-800' : 'border-slate-100'">
                <div>
                    <h3 class="text-sm font-bold" x-text="viewingDinas.nama_dinas"></h3>
                    <p class="text-xs text-slate-400">Daftar rincian tabel statistik sektoral & status verifikasi BPS</p>
                </div>
                <button @click="modalTables = false" class="text-slate-400 hover:text-slate-200 btn-tactile">✕</button>
            </div>

            <div class="overflow-y-auto flex-1 mt-4 rounded-lg border"
                 :class="isDark ? 'border-slate-800' : 'border-slate-200'">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b font-semibold text-[11px] sticky top-0"
                            :class="isDark ? 'bg-[#131b2e] border-slate-800 text-slate-300' : 'bg-slate-50 border-slate-200 text-slate-700'">
                            <th class="py-2.5 px-3 w-10 text-center">No</th>
                            <th class="py-2.5 px-3 w-24">No Tabel</th>
                            <th class="py-2.5 px-4">Nama Tabel & Subjek</th>
                            <th class="py-2.5 px-3">Catatan BPS</th>
                            <th class="py-2.5 px-3 text-center w-28">Status Dinas</th>
                            <th class="py-2.5 px-3 text-center w-36">Data Masuk BPS</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y transition-colors"
                           :class="isDark ? 'divide-slate-800 text-slate-200' : 'divide-slate-100 text-slate-700'">
                        <template x-for="(tabel, tIdx) in viewingDinas.tables" :key="tabel.id">
                            <tr :class="isDark ? 'hover:bg-slate-800/30' : 'hover:bg-slate-50'">
                                <td class="py-2.5 px-3 text-center text-slate-400 stat-nums" x-text="tIdx + 1"></td>
                                <td class="py-2.5 px-3 font-mono font-medium stat-nums" :class="isDark ? 'text-white' : 'text-slate-800'" x-text="tabel.no_tabel || '-'"></td>
                                <td class="py-2.5 px-4">
                                    <div class="font-medium" :class="isDark ? 'text-white' : 'text-slate-900'" x-text="tabel.nama_tabel"></div>
                                    <div class="flex items-center gap-2 mt-0.5">
                                        <span x-show="tabel.subjek_web" class="text-[10px] font-medium text-blue-500" x-text="tabel.subjek_web"></span>
                                        <span x-show="tabel.catatan_dinas" class="text-[10px] text-slate-400 italic" x-text="'Catatan dinas: ' + tabel.catatan_dinas"></span>
                                    </div>
                                </td>
                                <td class="py-2.5 px-3">
                                    <span x-show="tabel.catatan_bps" class="text-[11px] px-2 py-0.5 rounded-md border font-medium"
                                          :class="isDark ? 'bg-amber-950/20 text-amber-300 border-amber-500/30' : 'bg-amber-50 text-amber-800 border-amber-200'"
                                          x-text="tabel.catatan_bps"></span>
                                    <span x-show="!tabel.catatan_bps" class="text-slate-400">-</span>
                                </td>
                                <td class="py-2.5 px-3 text-center">
                                    <span x-show="tabel.status_pengisian === 'sudah_diisi'" class="px-2 py-0.5 rounded-md text-[10px] font-medium border"
                                          :class="isDark ? 'bg-emerald-500/15 text-emerald-400 border-emerald-500/30' : 'bg-emerald-50 text-emerald-700 border-emerald-200'">
                                        ✓ Sudah Diisi
                                    </span>
                                    <span x-show="tabel.status_pengisian !== 'sudah_diisi'" class="px-2 py-0.5 rounded-md text-[10px] font-medium border"
                                          :class="isDark ? 'bg-slate-800 text-slate-400 border-slate-700' : 'bg-slate-100 text-slate-500 border-slate-200'">
                                        Belum
                                    </span>
                                </td>
                                <td class="py-2.5 px-3 text-center">
                                    <form :action="'{{ url('admin/tabel') }}/' + tabel.id + '/toggle-data-masuk'" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" 
                                                class="px-2.5 py-1 rounded-lg text-xs font-medium transition btn-tactile shadow-xs"
                                                :class="tabel.data_masuk 
                                                    ? 'bg-emerald-600 text-white hover:bg-emerald-700' 
                                                    : (isDark ? 'bg-[#131b2e] text-slate-300 hover:bg-blue-600 hover:text-white border border-slate-700' : 'bg-slate-100 text-slate-700 hover:bg-blue-600 hover:text-white border border-slate-200')">
                                            <span x-text="tabel.data_masuk ? '✓ Diterima BPS' : 'Tandai Diterima'"></span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="!viewingDinas.tables || viewingDinas.tables.length === 0">
                            <td colspan="6" class="py-6 text-center text-slate-400">
                                Belum ada rincian tabel untuk instansi ini.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="pt-3 border-t mt-3 flex justify-end"
                 :class="isDark ? 'border-slate-800' : 'border-slate-100'">
                <button type="button" @click="modalTables = false" 
                        class="py-1.5 px-4 rounded-lg text-xs font-medium transition btn-tactile border"
                        :class="isDark ? 'bg-[#131b2e] hover:bg-slate-800 text-white border-slate-700' : 'bg-slate-100 hover:bg-slate-200 text-slate-700 border-slate-200'">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- Modal tambah dinas -->
    <div x-show="modalAdd" x-transition role="dialog" aria-modal="true" aria-label="Tambah Dinas" @keydown.escape.window="modalAdd = false" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-xs">
        <div @click.outside="modalAdd = false" 
             class="rounded-xl shadow-xl max-w-lg w-full p-6 border max-h-[90vh] overflow-y-auto transition-colors"
             :class="isDark ? 'bg-[#0d1424] border-slate-800 text-white' : 'bg-white border-slate-200 text-slate-900'">
            <div class="flex items-center justify-between pb-3 border-b"
                 :class="isDark ? 'border-slate-800' : 'border-slate-100'">
                <h3 class="text-sm font-bold">Tambah Dinas Baru</h3>
                <button @click="modalAdd = false" class="text-slate-400 hover:text-slate-200 btn-tactile">✕</button>
            </div>
            <form action="{{ route('admin.dinas.store') }}" method="POST" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold mb-1" :class="isDark ? 'text-slate-300' : 'text-slate-700'">
                        Nama dinas / instansi <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="nama_dinas" required placeholder="Contoh: Dinas Pariwisata Dan Kebudayaan" 
                           class="w-full px-3 py-2 rounded-lg text-xs border focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:outline-none"
                           :class="isDark ? 'bg-[#131b2e] border-slate-700 text-white focus:border-blue-500' : 'bg-white border-slate-300 text-slate-900 focus:border-blue-600'">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1" :class="isDark ? 'text-slate-300' : 'text-slate-700'">
                        Tautan Google Spreadsheet
                    </label>
                    <input type="url" name="spreadsheet_url" placeholder="https://docs.google.com/spreadsheets/d/..." 
                           class="w-full px-3 py-2 rounded-lg text-xs border focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:outline-none"
                           :class="isDark ? 'bg-[#131b2e] border-slate-700 text-white focus:border-blue-500' : 'bg-white border-slate-300 text-slate-900 focus:border-blue-600'">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold mb-1" :class="isDark ? 'text-slate-300' : 'text-slate-700'">
                            Shortlink (WORD)
                        </label>
                        <input type="text" name="shortlink" placeholder="s.bps.go.id/LSDA_..." 
                               class="w-full px-3 py-2 rounded-lg text-xs border focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:outline-none"
                               :class="isDark ? 'bg-[#131b2e] border-slate-700 text-white focus:border-blue-500' : 'bg-white border-slate-300 text-slate-900 focus:border-blue-600'">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1" :class="isDark ? 'text-slate-300' : 'text-slate-700'">
                            Pembina BPS
                        </label>
                        <input type="text" name="petugas_bps" placeholder="Contoh: INDRI / TIM IPDS" 
                               class="w-full px-3 py-2 rounded-lg text-xs border focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:outline-none"
                               :class="isDark ? 'bg-[#131b2e] border-slate-700 text-white focus:border-blue-500' : 'bg-white border-slate-300 text-slate-900 focus:border-blue-600'">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1" :class="isDark ? 'text-slate-300' : 'text-slate-700'">
                        Catatan evaluasi BPS
                    </label>
                    <textarea name="evaluasi" rows="2" placeholder="Catatan evaluasi untuk dinas..." 
                              class="w-full px-3 py-2 rounded-lg text-xs border focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:outline-none"
                              :class="isDark ? 'bg-[#131b2e] border-slate-700 text-white focus:border-blue-500' : 'bg-white border-slate-300 text-slate-900 focus:border-blue-600'"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1" :class="isDark ? 'text-slate-300' : 'text-slate-700'">
                        PIN Akses (Opsional)
                    </label>
                    <input type="text" name="pin" value="" placeholder="Kosongkan untuk generate otomatis (1803**)" 
                           class="w-full px-3 py-2 rounded-lg text-xs border font-mono focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:outline-none"
                           :class="isDark ? 'bg-[#131b2e] border-slate-700 text-white focus:border-blue-500' : 'bg-white border-slate-300 text-slate-900 focus:border-blue-600'">
                </div>
                <div class="pt-3 flex gap-2">
                    <button type="button" @click="modalAdd = false" 
                            class="w-1/2 py-2 px-3 border text-xs font-medium rounded-lg btn-tactile"
                            :class="isDark ? 'border-slate-700 text-slate-300 hover:bg-slate-800' : 'border-slate-200 text-slate-700 hover:bg-slate-50'">
                        Batal
                    </button>
                    <button type="submit" 
                            class="w-1/2 py-2 px-3 font-semibold text-xs rounded-lg shadow-xs btn-tactile text-white bg-blue-600 hover:bg-blue-700">
                        Simpan Dinas
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal edit dinas -->
    <div x-show="modalEdit" x-transition role="dialog" aria-modal="true" aria-label="Edit Dinas" @keydown.escape.window="modalEdit = false" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-xs">
        <div @click.outside="modalEdit = false" 
             class="rounded-xl shadow-xl max-w-lg w-full p-6 border max-h-[90vh] overflow-y-auto transition-colors"
             :class="isDark ? 'bg-[#0d1424] border-slate-800 text-white' : 'bg-white border-slate-200 text-slate-900'">
            <div class="flex items-center justify-between pb-3 border-b"
                 :class="isDark ? 'border-slate-800' : 'border-slate-100'">
                <h3 class="text-sm font-bold">Edit Data Dinas</h3>
                <button @click="modalEdit = false" class="text-slate-400 hover:text-slate-200 btn-tactile">✕</button>
            </div>
            <form :action="'{{ url('admin/dinas') }}/' + editData.id" method="POST" class="mt-4 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold mb-1" :class="isDark ? 'text-slate-300' : 'text-slate-700'">
                        Nama dinas <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="nama_dinas" x-model="editData.nama_dinas" required 
                           class="w-full px-3 py-2 rounded-lg text-xs border focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:outline-none"
                           :class="isDark ? 'bg-[#131b2e] border-slate-700 text-white focus:border-blue-500' : 'bg-white border-slate-300 text-slate-900 focus:border-blue-600'">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1" :class="isDark ? 'text-slate-300' : 'text-slate-700'">
                        Link Google Spreadsheet
                    </label>
                    <input type="url" name="spreadsheet_url" x-model="editData.spreadsheet_url" placeholder="https://docs.google.com/spreadsheets/d/..." 
                           class="w-full px-3 py-2 rounded-lg text-xs border focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:outline-none"
                           :class="isDark ? 'bg-[#131b2e] border-slate-700 text-white focus:border-blue-500' : 'bg-white border-slate-300 text-slate-900 focus:border-blue-600'">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold mb-1" :class="isDark ? 'text-slate-300' : 'text-slate-700'">
                            Shortlink (WORD)
                        </label>
                        <input type="text" name="shortlink" x-model="editData.shortlink" 
                               class="w-full px-3 py-2 rounded-lg text-xs border focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:outline-none"
                               :class="isDark ? 'bg-[#131b2e] border-slate-700 text-white focus:border-blue-500' : 'bg-white border-slate-300 text-slate-900 focus:border-blue-600'">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1" :class="isDark ? 'text-slate-300' : 'text-slate-700'">
                            Pembina BPS
                        </label>
                        <input type="text" name="petugas_bps" x-model="editData.petugas_bps" 
                               class="w-full px-3 py-2 rounded-lg text-xs border focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:outline-none"
                               :class="isDark ? 'bg-[#131b2e] border-slate-700 text-white focus:border-blue-500' : 'bg-white border-slate-300 text-slate-900 focus:border-blue-600'">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1" :class="isDark ? 'text-slate-300' : 'text-slate-700'">
                        Catatan evaluasi
                    </label>
                    <textarea name="evaluasi" rows="2" x-model="editData.evaluasi" 
                              class="w-full px-3 py-2 rounded-lg text-xs border focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:outline-none"
                              :class="isDark ? 'bg-[#131b2e] border-slate-700 text-white focus:border-blue-500' : 'bg-white border-slate-300 text-slate-900 focus:border-blue-600'"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold mb-1" :class="isDark ? 'text-slate-300' : 'text-slate-700'">
                            Nama PIC
                        </label>
                        <input type="text" name="pic_name" x-model="editData.pic_name" 
                               class="w-full px-3 py-2 rounded-lg text-xs border focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:outline-none"
                               :class="isDark ? 'bg-[#131b2e] border-slate-700 text-white focus:border-blue-500' : 'bg-white border-slate-300 text-slate-900 focus:border-blue-600'">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1" :class="isDark ? 'text-slate-300' : 'text-slate-700'">
                            No. WhatsApp PIC
                        </label>
                        <input type="text" name="pic_phone" x-model="editData.pic_phone" 
                               class="w-full px-3 py-2 rounded-lg text-xs border focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:outline-none"
                               :class="isDark ? 'bg-[#131b2e] border-slate-700 text-white focus:border-blue-500' : 'bg-white border-slate-300 text-slate-900 focus:border-blue-600'">
                    </div>
                </div>
                <div class="pt-3 flex gap-2">
                    <button type="button" @click="modalEdit = false" 
                            class="w-1/2 py-2 px-3 border text-xs font-medium rounded-lg btn-tactile"
                            :class="isDark ? 'border-slate-700 text-slate-300 hover:bg-slate-800' : 'border-slate-200 text-slate-700 hover:bg-slate-50'">
                        Batal
                    </button>
                    <button type="submit" 
                            class="w-1/2 py-2 px-3 font-semibold text-xs rounded-lg shadow-xs btn-tactile text-white bg-blue-600 hover:bg-blue-700">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal reset PIN -->
    <div x-show="modalReset" x-transition role="dialog" aria-modal="true" aria-label="Reset PIN Dinas" @keydown.escape.window="modalReset = false" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-xs">
        <div @click.outside="modalReset = false" 
             class="rounded-xl shadow-xl max-w-sm w-full p-6 border transition-colors"
             :class="isDark ? 'bg-[#0d1424] border-slate-800 text-white' : 'bg-white border-slate-200 text-slate-900'">
            <div class="flex items-center justify-between pb-3 border-b"
                 :class="isDark ? 'border-slate-800' : 'border-slate-100'">
                <h3 class="text-sm font-bold">Reset PIN Dinas</h3>
                <button @click="modalReset = false" class="text-slate-400 hover:text-slate-200 btn-tactile">✕</button>
            </div>
            <form :action="'{{ url('admin/dinas') }}/' + resetData.id + '/reset-pin'" method="POST" class="mt-4 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <div class="text-xs text-slate-400 mb-2">Instansi: <strong :class="isDark ? 'text-white' : 'text-slate-800'" x-text="resetData.nama_dinas"></strong></div>
                    <label class="block text-xs font-semibold mb-1" :class="isDark ? 'text-slate-300' : 'text-slate-700'">
                        PIN baru <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="pin" value="" placeholder="Masukkan 6 digit PIN baru (cth: 180301)" required 
                           class="w-full px-3 py-2 rounded-lg text-xs font-mono border focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:outline-none"
                           :class="isDark ? 'bg-[#131b2e] border-slate-700 text-white focus:border-blue-500' : 'bg-white border-slate-300 text-slate-900 focus:border-blue-600'">
                    <p class="text-[11px] text-slate-400 mt-1">PIN baru ini akan langsung aktif dan dapat dilihat di tabel dashboard.</p>
                </div>
                <div class="pt-3 flex gap-2">
                    <button type="button" @click="modalReset = false" 
                            class="w-1/2 py-2 px-3 border text-xs font-medium rounded-lg btn-tactile"
                            :class="isDark ? 'border-slate-700 text-slate-300 hover:bg-slate-800' : 'border-slate-200 text-slate-700 hover:bg-slate-50'">
                        Batal
                    </button>
                    <button type="submit" 
                            class="w-1/2 py-2 px-3 bg-amber-600 hover:bg-amber-700 text-white font-semibold text-xs rounded-lg shadow-xs btn-tactile">
                        Reset PIN
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal import massal LSDA 2026 -->
    <div x-show="modalImport" x-transition role="dialog" aria-modal="true" aria-label="Import Massal LSDA 2026" @keydown.escape.window="modalImport = false" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-xs">
        <div @click.outside="modalImport = false" 
             class="rounded-xl shadow-xl max-w-lg w-full p-6 border transition-colors"
             :class="isDark ? 'bg-[#0d1424] border-slate-800 text-white' : 'bg-white border-slate-200 text-slate-900'">
            <div class="flex items-center justify-between pb-3 border-b"
                 :class="isDark ? 'border-slate-800' : 'border-slate-100'">
                <h3 class="text-sm font-bold">Import Massal Template LSDA 2026</h3>
                <button @click="modalImport = false" class="text-slate-400 hover:text-slate-200 btn-tactile">✕</button>
            </div>
            <form action="{{ route('admin.dinas.import') }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-4">
                @csrf
                <div class="p-3.5 rounded-lg border text-xs space-y-1.5 transition-colors"
                     :class="isDark ? 'bg-blue-950/20 border-blue-900/40 text-blue-200' : 'bg-blue-50/70 border-blue-200 text-blue-950'">
                    <div class="font-semibold flex items-center gap-1.5" :class="isDark ? 'text-sky-300' : 'text-blue-800'">
                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Mendukung format resmi sheet LSDA2026</span>
                    </div>
                    <p class="leading-relaxed text-[11px]">
                        Anda dapat langsung mengunggah berkas Excel (<strong>.xlsx</strong>) atau <strong>.csv</strong> dari sheet <strong>LSDA2026</strong>. Sistem secara otomatis membaca:
                    </p>
                    <ul class="list-disc list-inside text-[11px] space-y-0.5">
                        <li>Nama dinas & link spreadsheet instansi</li>
                        <li>Kontak PIC dari <strong>CONTACT PERSON 2026</strong></li>
                        <li>Petugas pembina BPS, shortlink & catatan evaluasi</li>
                        <li>Seluruh rincian tabel statistik sektoral instansi</li>
                    </ul>
                </div>

                <div>
                    <label class="block text-xs font-semibold mb-1" :class="isDark ? 'text-slate-300' : 'text-slate-700'">
                        Pilih berkas Excel / CSV <span class="text-rose-500">*</span>
                    </label>
                    <input type="file" name="file" accept=".csv,.xlsx,.xls,.txt" required 
                           class="w-full text-xs text-slate-400 file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>

                <div class="pt-3 flex gap-2">
                    <button type="button" @click="modalImport = false" 
                            class="w-1/2 py-2 px-3 border text-xs font-medium rounded-lg btn-tactile"
                            :class="isDark ? 'border-slate-700 text-slate-300 hover:bg-slate-800' : 'border-slate-200 text-slate-700 hover:bg-slate-50'">
                        Batal
                    </button>
                    <button type="submit" 
                            class="w-1/2 py-2 px-3 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs rounded-lg shadow-xs btn-tactile">
                        Mulai Import
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal catatan evaluasi BPS -->
    <div x-show="modalEvaluasi" 
         x-transition 
         role="dialog" aria-modal="true" aria-label="Catatan Evaluasi BPS"
         @keydown.escape.window="modalEvaluasi = false"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-xs"
         style="display: none;">
        <div @click.outside="modalEvaluasi = false" 
             class="rounded-xl shadow-xl max-w-md w-full p-6 border transition-colors"
             :class="isDark ? 'bg-[#0d1424] border-slate-800 text-white' : 'bg-white border-slate-200 text-slate-900'">
            <div class="flex items-center justify-between pb-3 border-b"
                 :class="isDark ? 'border-slate-800' : 'border-slate-100'">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0"
                         :class="isDark ? 'bg-amber-950/50 text-amber-400' : 'bg-amber-50 text-amber-600'">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold">Catatan Evaluasi BPS</h3>
                </div>
                <button type="button" 
                        @click="modalEvaluasi = false" 
                        class="p-1 rounded-lg text-slate-400 hover:text-slate-200 transition btn-tactile text-sm" 
                        title="Tutup">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="mt-4">
                <div class="p-3.5 rounded-lg border text-xs leading-relaxed font-normal whitespace-pre-wrap break-words"
                     :class="isDark ? 'bg-amber-950/20 border-amber-500/30 text-amber-200' : 'bg-amber-50/80 border-amber-200 text-amber-950'"
                     x-text="catatanEvaluasiBps || 'Tidak ada catatan evaluasi khusus.'">
                </div>
            </div>
            <div class="mt-5 flex justify-end">
                <button type="button" 
                        @click="modalEvaluasi = false" 
                        class="px-4 py-2 text-xs font-semibold rounded-lg border transition btn-tactile"
                        :class="isDark ? 'border-slate-700 bg-slate-800 hover:bg-slate-700 text-white' : 'border-slate-200 bg-slate-100 hover:bg-slate-200 text-slate-800'">
                    Tutup
                </button>
            </div>
        </div>
    </div>

</div>
@endsection
