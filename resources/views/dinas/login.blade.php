@extends('layouts.app')

@section('title', 'Portal Data Dinas - BPS Kabupaten Lampung Selatan')

@section('content')
<div class="min-h-screen flex flex-col justify-center items-center px-4 py-6 sm:py-10 font-sans transition-colors duration-200"
     :class="isDark ? 'bg-[#0e141b] text-slate-100' : 'bg-[#faf6f1] text-[#1c2430]'"
     x-data="{
        open: false,
        search: '',
        selectedId: '{{ old('dinas_id') }}',
        selectedName: '',
        dinasList: {{ Js::from($dinasList) }},
        get filteredDinas() {
            if (!this.search) return this.dinasList;
            return this.dinasList.filter(item =>
                item.nama_dinas.toLowerCase().includes(this.search.toLowerCase())
            );
        },
        currentSlide: 0,
        carouselTimer: null,
        carouselPaused: window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches,
        slides: [
            {
                tag: '01 / SINKRONISASI',
                title: 'Terintegrasi, Cepat, dan Akurat.',
                desc: 'Portal pengumpulan data sektoral daerah Kabupaten Lampung Selatan dalam satu pintu.'
            },
            {
                tag: '02 / SATU DATA',
                title: 'Satu Data Indonesia.',
                desc: 'Mewujudkan keterpaduan tata kelola data statistik yang mutakhir, akurat, dan akuntabel.'
            },
            {
                tag: '03 / PUBLIKASI',
                title: 'Lampung Selatan Dalam Angka 2026.',
                desc: 'Kolaborasi lintas dinas menyusun rujukan data utama perencanaan pembangunan daerah.'
            },
            {
                tag: '04 / KUALITAS',
                title: 'Statistik Sektoral Berkualitas.',
                desc: 'Fondasi tepercaya dalam perumusan kebijakan publik yang tepat sasaran.'
            },
            {
                tag: '05 / INTEGRITAS',
                title: 'BPS Melayani dengan Integritas.',
                desc: 'Menjunjung nilai profesionalisme, transparansi, amanah, dan pelayanan prima.'
            },
            {
                tag: '06 / SINERGI',
                title: 'Sinergi Pembangunan Daerah.',
                desc: 'Pengumpulan data terpadu yang aman, terjadwal, dan berkesinambungan.'
            }
        ],
        startCarousel() {
            this.stopCarousel();
            if (this.carouselPaused) return;
            this.carouselTimer = setInterval(() => {
                this.nextSlide(false);
            }, 7500);
        },
        toggleCarouselPause() {
            this.carouselPaused = !this.carouselPaused;
            if (this.carouselPaused) {
                this.stopCarousel();
            } else {
                this.startCarousel();
            }
        },
        stopCarousel() {
            if (this.carouselTimer) {
                clearInterval(this.carouselTimer);
                this.carouselTimer = null;
            }
        },
        nextSlide(manual = true) {
            this.currentSlide = (this.currentSlide + 1) % this.slides.length;
            if (manual) this.startCarousel();
        },
        prevSlide(manual = true) {
            this.currentSlide = (this.currentSlide - 1 + this.slides.length) % this.slides.length;
            if (manual) this.startCarousel();
        },
        setSlide(index) {
            this.currentSlide = index;
            this.startCarousel();
        },
        init() {
            if (this.selectedId) {
                const found = this.dinasList.find(d => d.id == this.selectedId);
                if (found) {
                    this.selectedName = found.nama_dinas;
                }
            }
            this.startCarousel();
        },
        select(item) {
            this.selectedId = item.id;
            this.selectedName = item.nama_dinas;
            this.search = '';
            this.open = false;
        },
        showPin: false,
        pinDigits: ['', '', '', '', '', ''],
        focusPinBox(index) {
            this.$nextTick(() => {
                const inputs = this.$refs.pinGrid?.querySelectorAll('input');
                if (inputs && inputs[index]) {
                    inputs[index].focus();
                }
            });
        },
        handlePinInput(index, event) {
            const val = event.target.value.replace(/\D/g, '');
            this.pinDigits[index] = val ? val.slice(-1) : '';
            event.target.value = this.pinDigits[index];
            if (this.pinDigits[index] && index < 5) {
                this.focusPinBox(index + 1);
            }
        },
        handlePinKeydown(index, event) {
            if (event.key === 'Backspace' && !this.pinDigits[index] && index > 0) {
                event.preventDefault();
                this.pinDigits[index - 1] = '';
                this.focusPinBox(index - 1);
            } else if (event.key === 'ArrowLeft' && index > 0) {
                event.preventDefault();
                this.focusPinBox(index - 1);
            } else if (event.key === 'ArrowRight' && index < 5) {
                event.preventDefault();
                this.focusPinBox(index + 1);
            }
        },
        handlePinPaste(event) {
            event.preventDefault();
            const pasted = (event.clipboardData || window.clipboardData)
                .getData('text')
                .replace(/\D/g, '')
                .slice(0, 6);
            if (!pasted) return;
            for (let i = 0; i < 6; i++) {
                this.pinDigits[i] = pasted[i] ?? '';
            }
            this.focusPinBox(Math.min(pasted.length, 5));
        }
     }">

    <!-- Centered Unified Login Card (Max-W-5xl) -->
    <div class="w-full max-w-5xl rounded-[28px] border-[1.5px] overflow-hidden transition-colors"
         :class="isDark ? 'bg-[#151e29] border-[#2a374a] text-white' : 'bg-white border-[#e5d5c0] text-[#1c2430]'">

        <!-- Garis Tri-Warna BPS -->
        <div class="h-1.5 w-full grid grid-cols-3" aria-hidden="true">
            <div class="bg-[#0072bc]"></div>
            <div class="bg-[#6dc067]"></div>
            <div class="bg-[#f58220]"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12">

            <!-- Kolom Kiri (6 cols): Form Login Ringkas -->
            <div class="md:col-span-6 flex flex-col justify-between p-6 sm:p-8 lg:p-10">

                <!-- Header Brand -->
                <div class="flex items-center justify-between gap-3">
                    @include('partials.bps-logo-lockup')

                    <!-- Theme Toggle untuk mobile -->
                    <button type="button"
                            @click="toggleTheme()"
                            class="md:hidden w-11 h-11 rounded-full border flex items-center justify-center transition btn-tactile"
                            :class="isDark ? 'bg-[#1c2736] border-[#2d3b4e] text-slate-200' : 'bg-[#faf6f1] border-[#d8c3a8] text-[#1c2430]'"
                            aria-label="Beralih tema terang/gelap">
                        <svg x-show="!isDark" class="w-4 h-4 text-[#9a3f00]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        <svg x-show="isDark" x-cloak class="w-4 h-4 text-[#6dc067]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    </button>
                </div>

                <!-- Title + Form -->
                <div class="my-7">
                    <h1 class="font-display text-2xl sm:text-[28px] font-extrabold tracking-tight leading-tight"
                        :class="isDark ? 'text-white' : 'text-[#0b4f8a]'">
                        Portal Data <span :class="isDark ? 'text-[#6dc067]' : 'text-[#2e7d32]'">Sektoral</span> Daerah
                    </h1>
                    <p class="text-xs mt-1.5 leading-relaxed"
                       :class="isDark ? 'text-slate-300' : 'text-[#4a5565]'">
                        Pilih nama instansi dan masukkan 6 digit PIN akses untuk masuk ke portal.
                    </p>

                    <form action="{{ route('dinas.login.submit') }}" method="POST" class="mt-6 space-y-4">
                        @csrf

                        <!-- Dropdown Pencarian Dinas -->
                        <div class="relative" @click.outside="open = false">
                            <label class="block text-[11px] font-bold uppercase tracking-wider mb-1.5"
                                   :class="isDark ? 'text-slate-200' : 'text-[#0b4f8a]'">
                                Nama Instansi / Dinas <span class="text-[#9a3f00]">*</span>
                            </label>

                            <input type="hidden" name="dinas_id" :value="selectedId" required>

                            <div @click="open = !open; if(open) { $nextTick(() => $refs.searchInput.focus()); }"
                                 role="button"
                                 tabindex="0"
                                 @keydown.enter.prevent="open = !open; if(open) { $nextTick(() => $refs.searchInput.focus()); }"
                                 @keydown.space.prevent="open = !open; if(open) { $nextTick(() => $refs.searchInput.focus()); }"
                                 class="w-full min-h-[46px] flex items-center justify-between px-4 py-2.5 rounded-2xl cursor-pointer transition border-[1.5px] text-xs"
                                 :class="isDark
                                    ? 'bg-[#1c2736] border-[#2d3b4e] text-white hover:border-[#0072bc]'
                                    : 'bg-[#faf6f1] border-[#d8c3a8] text-[#1c2430] hover:border-[#0072bc]'">
                                <span x-text="selectedName ? selectedName : 'Ketik atau cari nama dinas...'"
                                      :class="selectedName ? (isDark ? 'text-white font-semibold' : 'text-[#0b4f8a] font-semibold') : (isDark ? 'text-slate-400' : 'text-[#6e6a64]')"
                                      class="truncate">
                                </span>
                                <div class="flex items-center gap-1.5 shrink-0 ml-2">
                                    <button type="button"
                                            x-show="selectedId"
                                            @click.stop="selectedId = ''; selectedName = ''; search = ''; open = true; $nextTick(() => $refs.searchInput.focus());"
                                            title="Hapus pilihan dinas"
                                            aria-label="Hapus pilihan dinas"
                                            class="text-slate-500 hover:text-rose-600 p-1 rounded-full transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                    <svg class="w-4 h-4 text-slate-500 transition-transform duration-200"
                                         :class="open ? 'rotate-180' : ''"
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                            </div>

                            <!-- Dropdown Panel -->
                            <div x-show="open"
                                 @click.stop
                                 x-transition:enter="transition ease-out duration-150"
                                 x-transition:enter-start="opacity-0 -translate-y-1"
                                 x-transition:enter-end="opacity-100 translate-y-0"
                                 class="absolute z-30 mt-1.5 w-full rounded-2xl shadow-xl overflow-hidden border-[1.5px] max-h-60 flex flex-col"
                                 :class="isDark ? 'bg-[#151e29] border-[#2d3b4e] text-white' : 'bg-[#faf6f1] border-[#d8c3a8] text-[#1c2430]'">
                                <div class="p-2 border-b shrink-0 relative"
                                     :class="isDark ? 'bg-[#0e141b] border-[#263244]' : 'bg-[#f0e5d7] border-[#e5d5c0]'">
                                    <svg class="w-3.5 h-3.5 text-slate-500 absolute left-4.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                    <input x-ref="searchInput"
                                           x-model="search"
                                           @click.stop
                                           @keydown.escape="open = false"
                                           type="text"
                                           aria-label="Cari nama dinas"
                                           placeholder="Ketik nama dinas untuk memfilter..."
                                           class="w-full text-xs pl-8 pr-3 py-2 rounded-xl border focus:outline-none"
                                           :class="isDark ? 'bg-[#1c2736] border-[#2d3b4e] text-white placeholder-slate-400 focus:border-[#f58220]' : 'bg-white border-[#d8c3a8] text-[#1c2430] placeholder-[#6e6a64] focus:border-[#0072bc]'">
                                </div>
                                <ul class="overflow-y-auto divide-y text-xs flex-1 max-h-48"
                                    :class="isDark ? 'divide-[#263244]' : 'divide-[#e5d5c0]'">
                                    <template x-for="item in filteredDinas" :key="item.id">
                                        <li @click="select(item)"
                                            class="px-3.5 py-2.5 cursor-pointer transition flex items-center justify-between"
                                            :class="selectedId == item.id
                                                ? (isDark ? 'bg-[#0072bc]/20 font-bold text-[#6dc067]' : 'bg-[#0072bc]/10 font-bold text-[#0b4f8a]')
                                                : (isDark ? 'hover:bg-[#1c2736] text-slate-200' : 'hover:bg-[#f0e5d7] text-[#1c2430]')">
                                            <span x-text="item.nama_dinas"></span>
                                            <span x-show="selectedId == item.id" class="text-xs font-bold" :class="isDark ? 'text-[#6dc067]' : 'text-[#2e7d32]'">✓</span>
                                        </li>
                                    </template>
                                    <li x-show="filteredDinas.length === 0" class="px-4 py-3 text-xs text-slate-500 text-center italic">
                                        Dinas tidak ditemukan
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- Input PIN 6 Digit Angka -->
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="block text-[11px] font-bold uppercase tracking-wider"
                                       :class="isDark ? 'text-slate-200' : 'text-[#0b4f8a]'">
                                    PIN (6 Digit Angka) <span class="text-[#9a3f00]">*</span>
                                </label>
                                <button type="button"
                                        @click="showPin = !showPin"
                                        :title="showPin ? 'Sembunyikan PIN' : 'Lihat PIN'"
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold border transition"
                                        :class="isDark ? 'bg-[#1c2736] border-[#2d3b4e] text-slate-200 hover:border-[#f58220]' : 'bg-[#faf6f1] border-[#d8c3a8] text-[#0b4f8a] hover:bg-[#f0e5d7]'">
                                    <svg x-show="!showPin" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <svg x-show="showPin" x-cloak class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                                    </svg>
                                    <span x-text="showPin ? 'Sembunyikan' : 'Lihat'"></span>
                                </button>
                            </div>

                            <input type="hidden" name="pin" :value="pinDigits.join('')">

                            <div x-ref="pinGrid" class="grid grid-cols-6 gap-2">
                                <template x-for="(digit, idx) in pinDigits" :key="idx">
                                    <input :type="showPin ? 'text' : 'password'"
                                           inputmode="numeric"
                                           maxlength="1"
                                           autocomplete="one-time-code"
                                           :value="pinDigits[idx]"
                                           @input="handlePinInput(idx, $event)"
                                           @keydown="handlePinKeydown(idx, $event)"
                                           @paste="handlePinPaste($event)"
                                           :aria-label="'Digit PIN ' + (idx + 1)"
                                           required
                                           class="w-full h-12 rounded-2xl border-[1.5px] text-center text-base font-bold stat-nums transition focus:outline-none focus:ring-2"
                                           :class="isDark
                                              ? 'bg-[#1c2736] border-[#2d3b4e] text-white focus:border-[#f58220] focus:ring-[#f58220]/25'
                                              : 'bg-[#faf6f1] border-[#d8c3a8] text-[#0b4f8a] focus:border-[#0072bc] focus:ring-[#0072bc]/20'">
                                </template>
                            </div>

                            <p class="text-[11px] mt-2 leading-snug"
                               :class="isDark ? 'text-slate-400' : 'text-[#5c5c5c]'">
                                Hubungi pembina BPS terkait jika belum mengetahui PIN instansi Anda.
                            </p>
                        </div>

                        <!-- Pill Submit Button -->
                        <div class="pt-1">
                            <button type="submit"
                                    class="w-full min-h-[48px] py-3 px-6 font-display font-bold rounded-full text-sm tracking-tight transition btn-tactile flex items-center justify-center text-white bg-[#0072bc] hover:bg-[#0b4f8a]">
                                <span>Masuk ke Portal Dinas</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Footer Link: Admin Login -->
                <div class="pt-4 border-t text-center"
                     :class="isDark ? 'border-[#263244]' : 'border-[#e5d5c0]'">
                    <a href="{{ route('admin.login') }}"
                       class="inline-flex items-center justify-center gap-1.5 min-h-[44px] px-4 rounded-full text-xs font-semibold transition"
                       :class="isDark ? 'text-slate-300 hover:text-white' : 'text-[#0b4f8a] hover:text-[#0072bc]'">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <span>Login Pegawai BPS</span>
                    </a>
                </div>
            </div>

            <!-- Kolom Kanan (6 cols): Framed Menara Siger Showcase -->
            <div class="md:col-span-6 p-3 sm:p-4 flex flex-col">
                <div @mouseenter="stopCarousel()"
                     @mouseleave="startCarousel()"
                     class="relative flex-1 rounded-[22px] border overflow-hidden min-h-[400px] md:min-h-[520px] flex flex-col justify-between p-4 sm:p-5"
                     :class="isDark ? 'border-[#2a374a]' : 'border-[#e5d5c0]'"
                     :style="'background-image: url(' + (isDark ? '{{ asset('images/siger-dark.jpg') }}' : '{{ asset('images/siger-light.jpg') }}') + '); background-size: cover; background-position: center;'">

                    <div class="absolute inset-0 bg-gradient-to-t from-black/65 via-black/10 to-transparent pointer-events-none"></div>

                    <!-- Theme Switcher Desktop -->
                    <div class="relative z-10 hidden md:flex justify-end">
                        <button type="button"
                                @click="toggleTheme()"
                                class="min-h-[40px] px-3.5 py-2 rounded-full border text-xs font-semibold flex items-center gap-2 transition btn-tactile"
                                :class="isDark ? 'bg-[#151e29]/90 border-[#2d3b4e] text-white' : 'bg-[#faf6f1]/95 border-[#e5d5c0] text-[#1c2430]'"
                                title="Beralih antara Mode Terang dan Mode Gelap">
                            <span x-show="!isDark" class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-[#9a3f00]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                <span>Mode Terang</span>
                            </span>
                            <span x-show="isDark" x-cloak class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-[#6dc067]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                                <span>Mode Gelap</span>
                            </span>
                        </button>
                    </div>

                    <!-- Floating Editorial Caption Card -->
                    <div class="relative z-10 rounded-[18px] border p-4 sm:p-5 mt-auto transition-colors"
                         :class="isDark ? 'bg-[#151e29]/95 border-[#2d3b4e] text-white' : 'bg-[#faf6f1]/95 border-[#e5d5c0] text-[#1c2430]'">
                        <div class="min-h-[76px]">
                            <template x-for="(slide, idx) in slides" :key="idx">
                                <div x-show="currentSlide === idx"
                                     x-transition:enter="transition ease-out duration-250"
                                     x-transition:enter-start="opacity-0 translate-y-1"
                                     x-transition:enter-end="opacity-100 translate-y-0"
                                     class="space-y-1">
                                    <div class="text-[10px] font-mono font-semibold uppercase tracking-wider"
                                         :class="isDark ? 'text-[#f58220]' : 'text-[#9a3f00]'"
                                         x-text="slide.tag"></div>
                                    <h2 class="font-display text-lg sm:text-xl font-extrabold tracking-tight leading-snug"
                                        :class="isDark ? 'text-white' : 'text-[#0b4f8a]'"
                                        x-text="slide.title">
                                    </h2>
                                    <p class="text-xs leading-relaxed"
                                       :class="isDark ? 'text-slate-300' : 'text-[#4a5565]'"
                                       x-text="slide.desc">
                                    </p>
                                </div>
                            </template>
                        </div>

                        <div class="flex items-center justify-between gap-2 pt-3 mt-3 border-t"
                             :class="isDark ? 'border-[#263244]' : 'border-[#e5d5c0]'">
                            <div class="flex items-center gap-1.5">
                                <button type="button"
                                        @click="prevSlide()"
                                        class="w-9 h-9 rounded-full border flex items-center justify-center transition btn-tactile"
                                        :class="isDark ? 'bg-[#1c2736] border-[#2d3b4e] text-white hover:border-[#0072bc]' : 'bg-[#f0e5d7] border-[#d8c3a8] text-[#0b4f8a] hover:bg-white'"
                                        title="Slide Sebelumnya"
                                        aria-label="Slide Sebelumnya">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                </button>
                                <button type="button"
                                        @click="nextSlide()"
                                        class="w-9 h-9 rounded-full border flex items-center justify-center transition btn-tactile"
                                        :class="isDark ? 'bg-[#1c2736] border-[#2d3b4e] text-white hover:border-[#0072bc]' : 'bg-[#f0e5d7] border-[#d8c3a8] text-[#0b4f8a] hover:bg-white'"
                                        title="Slide Berikutnya"
                                        aria-label="Slide Berikutnya">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </button>
                                <button type="button"
                                        @click="toggleCarouselPause()"
                                        class="w-9 h-9 rounded-full border flex items-center justify-center transition btn-tactile"
                                        :class="isDark ? 'bg-[#1c2736] border-[#2d3b4e] text-white hover:border-[#f58220]' : 'bg-[#f0e5d7] border-[#d8c3a8] text-[#0b4f8a] hover:bg-white'"
                                        :title="carouselPaused ? 'Putar slide otomatis' : 'Jeda slide otomatis'"
                                        :aria-label="carouselPaused ? 'Putar slide otomatis' : 'Jeda slide otomatis'">
                                    <svg x-show="!carouselPaused" class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 5h4v14H6zm8 0h4v14h-4z"/></svg>
                                    <svg x-show="carouselPaused" x-cloak class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                                </button>
                            </div>

                            <div class="flex items-center gap-1">
                                <template x-for="(slide, idx) in slides" :key="idx">
                                    <button type="button"
                                            @click="setSlide(idx)"
                                            class="p-1 transition"
                                            :aria-label="'Slide ' + (idx + 1)"
                                            :title="'Slide ' + (idx + 1)">
                                        <span class="block transition-all duration-200"
                                              :class="currentSlide === idx
                                                ? (isDark ? 'w-5 h-1.5 rounded-full bg-[#6dc067]' : 'w-5 h-1.5 rounded-full bg-[#0072bc]')
                                                : (isDark ? 'w-1.5 h-1.5 rounded-full bg-slate-600' : 'w-1.5 h-1.5 rounded-full bg-[#d8c3a8]')"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
