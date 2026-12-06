@extends('layouts.app')

@section('title', 'Spreadsheet - ' . $dinas->nama_dinas)

@push('styles')
<style>
    html, body {
        height: 100%;
        overflow: hidden;
    }
</style>
@endpush

@section('content')
<div class="h-screen w-screen flex flex-col overflow-hidden transition-colors duration-300"
     :class="isDark ? 'bg-[#0e141b]' : 'bg-[#faf6f1]'">

    <!-- Top Bar Navigasi -->
    <header class="border-b shrink-0 z-20 transition-colors"
            :class="isDark ? 'bg-[#151e29] border-[#263244] text-white' : 'bg-[#faf6f1] border-[#e5d5c0] text-[#1c2430]'">
        <div class="h-1 w-full grid grid-cols-3" aria-hidden="true">
            <div class="bg-[#0072bc]"></div>
            <div class="bg-[#6dc067]"></div>
            <div class="bg-[#f58220]"></div>
        </div>
        <div class="h-16 px-4 sm:px-6 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <a href="{{ route('dinas.portal') }}"
                   class="inline-flex items-center gap-2 min-h-[44px] px-4 py-2 rounded-full text-xs font-semibold transition btn-tactile border shrink-0"
                   :class="isDark ? 'border-[#2d3b4e] bg-[#1c2736] hover:border-[#f58220] text-slate-200' : 'border-[#d8c3a8] bg-[#f0e5d7] hover:bg-[#eaddcc] text-[#0b4f8a]'">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span>Kembali ke Portal</span>
                </a>

                <div class="h-5 w-px shrink-0" :class="isDark ? 'bg-[#263244]' : 'bg-[#e5d5c0]'"></div>

                <div class="flex items-center gap-2.5 min-w-0">
                    <img src="{{ asset('images/bps-logo.svg') }}" alt="Logo BPS" class="h-7 w-auto shrink-0 object-contain">
                    <h1 class="font-display text-xs sm:text-sm font-bold truncate max-w-xs sm:max-w-md">
                        {{ $dinas->nama_dinas }}
                    </h1>
                </div>
            </div>
        </div>
    </header>

    <!-- Embedded Google Spreadsheet Container -->
    <main class="flex-1 w-full h-[calc(100vh-4.25rem)] bg-white relative">
        <iframe src="{{ $embedUrl }}"
                class="w-full h-full border-0"
                allow="clipboard-read; clipboard-write; fullscreen"
                loading="lazy">
        </iframe>
    </main>
</div>
@endsection
