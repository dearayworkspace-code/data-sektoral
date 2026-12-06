@extends('layouts.app')

@section('title', 'Aktivasi Akun - ' . $dinas->nama_dinas)

@section('content')
<div class="min-h-screen flex flex-col justify-center items-center px-4 py-8 sm:py-12 font-sans transition-colors duration-200"
     :class="isDark ? 'bg-[#0e141b] text-slate-100' : 'bg-[#faf6f1] text-[#1c2430]'">

    <div class="w-full max-w-xl" x-data="{ gantiPin: false }">

        <!-- Top Bar -->
        <div class="flex items-center justify-between mb-5">
            @include('partials.bps-logo-lockup')

            <button type="button"
                    @click="toggleTheme()"
                    class="min-h-[44px] px-4 py-2 rounded-full border text-xs font-semibold flex items-center gap-2 transition btn-tactile"
                    :class="isDark
                        ? 'bg-[#151e29] border-[#2a374a] text-slate-200 hover:border-[#6dc067]'
                        : 'bg-white border-[#e5d5c0] text-[#1c2430] hover:bg-[#f0e5d7]'"
                    title="Beralih tema"
                    aria-label="Beralih tema">
                <span x-show="!isDark" class="flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-[#9a3f00]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <span>Terang</span>
                </span>
                <span x-show="isDark" x-cloak class="flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-[#6dc067]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    <span>Gelap</span>
                </span>
            </button>
        </div>

        <!-- Main Activation Card -->
        <div class="rounded-[28px] border-[1.5px] overflow-hidden transition-colors"
             :class="isDark ? 'bg-[#151e29] border-[#2a374a] text-white' : 'bg-white border-[#e5d5c0] text-[#1c2430]'">

            <div class="h-1.5 w-full grid grid-cols-3" aria-hidden="true">
                <div class="bg-[#0072bc]"></div>
                <div class="bg-[#6dc067]"></div>
                <div class="bg-[#f58220]"></div>
            </div>

            <div class="p-6 sm:p-8 border-b"
                 :class="isDark ? 'bg-[#1c2736] border-[#2a374a]' : 'bg-[#f0e5d7] border-[#e5d5c0]'">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-mono font-semibold uppercase tracking-wider mb-3 border"
                      :class="isDark ? 'bg-[#151e29] border-[#2d3b4e] text-[#f58220]' : 'bg-[#fff4ea] border-[#f58220]/50 text-[#9a3f00]'">
                    Aktivasi Akun Pertama Kali
                </span>
                <h2 class="font-display text-xl sm:text-2xl font-extrabold tracking-tight"
                    :class="isDark ? 'text-white' : 'text-[#0b4f8a]'">
                    {{ $dinas->nama_dinas }}
                </h2>
                <p class="text-xs mt-1.5 leading-relaxed"
                   :class="isDark ? 'text-slate-300' : 'text-[#4a5565]'">
                    Mohon lengkapi identitas penanggung jawab data untuk kelancaran koordinasi teknis pengumpulan data BPS Kabupaten Lampung Selatan.
                </p>
            </div>

            <form action="{{ route('dinas.first_login.save') }}" method="POST" class="p-6 sm:p-8 space-y-5">
                @csrf

                <div>
                    <label for="first-login-pic-name" class="block text-xs font-bold uppercase tracking-wider mb-1.5"
                           :class="isDark ? 'text-slate-200' : 'text-[#0b4f8a]'">
                        Nama lengkap penanggung jawab (PIC) <span class="text-[#9a3f00]">*</span>
                    </label>
                    <input id="first-login-pic-name"
                           type="text"
                           name="pic_name"
                           value="{{ old('pic_name', $dinas->pic_name) }}"
                           required
                           placeholder="Contoh: Budi Santoso, S.Kom"
                           class="w-full px-4 py-3 rounded-2xl text-xs sm:text-sm transition border-[1.5px] focus:outline-none"
                           :class="isDark
                              ? 'bg-[#1c2736] border-[#2d3b4e] text-white placeholder-slate-400 focus:border-[#f58220]'
                              : 'bg-[#faf6f1] border-[#d8c3a8] text-[#1c2430] placeholder-[#6e6a64] focus:border-[#0072bc]'">
                    <p class="text-[11px] mt-1.5" :class="isDark ? 'text-slate-400' : 'text-[#5c5c5c]'">
                        Pejabat atau staf teknis yang bertugas mengelola atau menginput data dinas.
                    </p>
                </div>

                <div>
                    <label for="first-login-pic-phone" class="block text-xs font-bold uppercase tracking-wider mb-1.5"
                           :class="isDark ? 'text-slate-200' : 'text-[#0b4f8a]'">
                        Nomor WhatsApp / HP aktif <span class="text-[#9a3f00]">*</span>
                    </label>
                    <input id="first-login-pic-phone"
                           type="text"
                           name="pic_phone"
                           value="{{ old('pic_phone', $dinas->pic_phone) }}"
                           required
                           placeholder="Contoh: 081234567890"
                           class="w-full px-4 py-3 rounded-2xl text-xs sm:text-sm font-mono transition border-[1.5px] focus:outline-none"
                           :class="isDark
                              ? 'bg-[#1c2736] border-[#2d3b4e] text-white placeholder-slate-400 focus:border-[#f58220]'
                              : 'bg-[#faf6f1] border-[#d8c3a8] text-[#1c2430] placeholder-[#6e6a64] focus:border-[#0072bc]'">
                    <p class="text-[11px] mt-1.5" :class="isDark ? 'text-slate-400' : 'text-[#5c5c5c]'">
                        Digunakan tim BPS untuk koordinasi cepat jika terdapat anomali atau verifikasi isian data.
                    </p>
                </div>

                <div class="pt-4 border-t"
                     :class="isDark ? 'border-[#263244]' : 'border-[#e5d5c0]'">
                    <label class="flex items-start gap-3 cursor-pointer select-none">
                        <input type="checkbox"
                               name="ganti_pin"
                               value="1"
                               x-model="gantiPin"
                               class="mt-0.5 w-4 h-4 rounded text-[#0072bc] focus:ring-[#0072bc]"
                               :class="isDark ? 'bg-[#1c2736] border-[#2d3b4e]' : 'bg-[#faf6f1] border-[#d8c3a8]'">
                        <div>
                            <span class="text-xs font-bold"
                                  :class="isDark ? 'text-white' : 'text-[#0b4f8a]'">
                                Ubah PIN Sekarang (Opsional)
                            </span>
                            <p class="text-xs mt-0.5" :class="isDark ? 'text-slate-400' : 'text-[#5c5c5c]'">
                                Centang jika Anda ingin mengganti PIN akses dari BPS ke PIN baru pilihan Anda.
                            </p>
                        </div>
                    </label>

                    <div x-show="gantiPin" x-transition class="mt-3 p-4 rounded-2xl border space-y-3"
                         :class="isDark ? 'bg-[#1c2736] border-[#2d3b4e]' : 'bg-[#f0e5d7]/70 border-[#e5d5c0]'">
                        <div>
                            <label for="first-login-new-pin" class="block text-xs font-bold mb-1"
                                   :class="isDark ? 'text-slate-200' : 'text-[#0b4f8a]'">
                                PIN baru (minimal 4 digit)
                            </label>
                            <input id="first-login-new-pin"
                                   type="password"
                                   name="new_pin"
                                   placeholder="Masukkan PIN baru Anda"
                                   class="w-full px-3.5 py-2.5 rounded-xl text-xs border focus:outline-none"
                                   :class="isDark ? 'bg-[#151e29] border-[#2d3b4e] text-white focus:border-[#f58220]' : 'bg-white border-[#d8c3a8] text-[#1c2430] focus:border-[#0072bc]'">
                        </div>
                        <div>
                            <label for="first-login-new-pin-confirm" class="block text-xs font-bold mb-1"
                                   :class="isDark ? 'text-slate-200' : 'text-[#0b4f8a]'">
                                Konfirmasi PIN baru
                            </label>
                            <input id="first-login-new-pin-confirm"
                                   type="password"
                                   name="new_pin_confirmation"
                                   placeholder="Ketik ulang PIN baru Anda"
                                   class="w-full px-3.5 py-2.5 rounded-xl text-xs border focus:outline-none"
                                   :class="isDark ? 'bg-[#151e29] border-[#2d3b4e] text-white focus:border-[#f58220]' : 'bg-white border-[#d8c3a8] text-[#1c2430] focus:border-[#0072bc]'">
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="w-full min-h-[48px] py-3 px-6 font-display font-bold rounded-full text-sm transition btn-tactile flex items-center justify-center bg-[#0072bc] hover:bg-[#0b4f8a] text-white">
                        <span>Simpan &amp; Masuk ke Portal Dinas</span>
                    </button>
                </div>
            </form>
        </div>

        <div class="text-center mt-6">
            <form action="{{ route('dinas.logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="min-h-[44px] px-4 rounded-full text-xs font-semibold transition underline"
                        :class="isDark ? 'text-slate-400 hover:text-white' : 'text-[#5c5c5c] hover:text-[#0b4f8a]'">
                    Bukan instansi Anda? Keluar sesi login
                </button>
            </form>
        </div>

    </div>
</div>
@endsection
