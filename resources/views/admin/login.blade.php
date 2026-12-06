@extends('layouts.app')

@section('title', 'Autentikasi Administrator - BPS Kab. Lampung Selatan')

@section('content')
<div class="min-h-screen flex flex-col justify-center items-center px-4 py-8 sm:py-12 font-sans transition-colors duration-200"
     :class="isDark ? 'bg-[#0e141b] text-slate-100' : 'bg-[#faf6f1] text-[#1c2430]'">

    <div class="w-full max-w-[440px]" x-data="{ showPassword: false }">
        <!-- Unified Card (Warm Beige Header + Linen Body, 28px Radius) -->
        <div class="rounded-[28px] border-[1.5px] overflow-hidden transition-colors"
             :class="isDark ? 'bg-[#151e29] border-[#2a374a] text-white' : 'bg-white border-[#e5d5c0] text-[#1c2430]'">

            <div class="h-1.5 w-full grid grid-cols-3" aria-hidden="true">
                <div class="bg-[#0072bc]"></div>
                <div class="bg-[#6dc067]"></div>
                <div class="bg-[#f58220]"></div>
            </div>

            <!-- Card Header -->
            <div class="px-6 py-5 border-b flex items-center justify-between transition-colors"
                 :class="isDark ? 'bg-[#1c2736] border-[#2a374a]' : 'bg-[#f0e5d7] border-[#e5d5c0]'">
                @include('partials.bps-logo-lockup')

                <button type="button"
                        @click="toggleTheme()"
                        class="w-11 h-11 rounded-full border flex items-center justify-center transition btn-tactile"
                        :class="isDark
                            ? 'bg-[#151e29] border-[#2d3b4e] text-slate-200 hover:border-[#6dc067]'
                            : 'bg-[#faf6f1] border-[#d8c3a8] text-[#1c2430] hover:bg-white'"
                        title="Beralih mode tema"
                        aria-label="Beralih mode tema">
                    <svg x-show="!isDark" class="w-4 h-4 text-[#9a3f00]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <svg x-show="isDark" x-cloak class="w-4 h-4 text-[#6dc067]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                </button>
            </div>

            <!-- Card Body -->
            <div class="p-6 sm:p-8">
                <div class="mb-6">
                    <h2 class="font-display text-2xl font-extrabold tracking-tight"
                        :class="isDark ? 'text-white' : 'text-[#0b4f8a]'">
                        Masuk Administrator
                    </h2>
                    <p class="text-xs mt-1.5 leading-relaxed"
                       :class="isDark ? 'text-slate-400' : 'text-[#5c5c5c]'">
                        Masukkan kredensial pegawai BPS untuk mengelola pemetaan dinas dan tabel LSDA.
                    </p>
                </div>

                <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="admin-username" class="block text-xs font-bold uppercase tracking-wider mb-1.5"
                               :class="isDark ? 'text-slate-300' : 'text-[#0b4f8a]'">
                            Username <span class="text-[#9a3f00]">*</span>
                        </label>
                        <div class="relative">
                            <input id="admin-username"
                                   type="text"
                                   name="username"
                                   value="{{ old('username') }}"
                                   required
                                   autofocus
                                   placeholder="Masukkan username"
                                   class="w-full pl-10 pr-4 py-3 rounded-2xl text-xs sm:text-sm transition border-[1.5px] focus:outline-none"
                                   :class="isDark
                                      ? 'bg-[#1c2736] border-[#2d3b4e] text-white placeholder-slate-400 focus:border-[#f58220]'
                                      : 'bg-[#faf6f1] border-[#d8c3a8] text-[#1c2430] placeholder-[#6e6a64] focus:border-[#0072bc]'">
                            <svg class="w-4 h-4 text-slate-500 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                    </div>

                    <div>
                        <label for="admin-password" class="block text-xs font-bold uppercase tracking-wider mb-1.5"
                               :class="isDark ? 'text-slate-300' : 'text-[#0b4f8a]'">
                            Kata sandi <span class="text-[#9a3f00]">*</span>
                        </label>
                        <div class="relative">
                            <input id="admin-password"
                                   :type="showPassword ? 'text' : 'password'"
                                   name="password"
                                   required
                                   placeholder="Masukkan kata sandi"
                                   class="w-full pl-10 pr-12 py-3 rounded-2xl text-xs sm:text-sm transition border-[1.5px] focus:outline-none"
                                   :class="isDark
                                      ? 'bg-[#1c2736] border-[#2d3b4e] text-white placeholder-slate-400 focus:border-[#f58220]'
                                      : 'bg-[#faf6f1] border-[#d8c3a8] text-[#1c2430] placeholder-[#6e6a64] focus:border-[#0072bc]'">
                            <svg class="w-4 h-4 text-slate-500 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>

                            <button type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute right-2 top-1/2 -translate-y-1/2 p-2 rounded-full text-slate-500 hover:text-[#0072bc] dark:text-slate-400 dark:hover:text-white transition"
                                    :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'"
                                    :title="showPassword ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'">
                                <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg x-show="showPassword" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-xs pt-0.5">
                        <label class="flex items-center gap-2 cursor-pointer select-none">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded text-[#0072bc] focus:ring-[#0072bc]"
                                   :class="isDark ? 'bg-[#1c2736] border-[#2d3b4e]' : 'bg-[#faf6f1] border-[#d8c3a8]'">
                            <span :class="isDark ? 'text-slate-300' : 'text-[#4a5565]'">Ingat sesi saya</span>
                        </label>
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                                class="w-full min-h-[48px] py-3 px-6 font-display font-bold rounded-full text-sm transition btn-tactile flex items-center justify-center text-white bg-[#0072bc] hover:bg-[#0b4f8a]">
                            <span>Masuk Administrator</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Card Footer -->
            <div class="px-6 py-4 border-t text-center transition-colors"
                 :class="isDark ? 'bg-[#1c2736]/60 border-[#2a374a]' : 'bg-[#f0e5d7]/60 border-[#e5d5c0]'">
                <a href="{{ route('dinas.login') }}"
                   class="inline-flex items-center justify-center min-h-[44px] px-4 rounded-full text-xs font-semibold transition"
                   :class="isDark ? 'text-slate-300 hover:text-white' : 'text-[#0b4f8a] hover:text-[#0072bc]'">
                    <span>Beralih ke Login Dinas / Instansi</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
