@extends('layouts.app')

@section('title', 'Cek Area / Cek Coverage — aryaka network')

@section('content')
@php
    $waDaftar = $siteConfig['contact']['waDaftar'] ?? '6281298130365';
    $waManualHref = 'https://wa.me/' . $waDaftar . '?text=' . rawurlencode('Halo admin, saya mau cek area Aryaka Network');
@endphp

<section class="py-10 sm:py-14 px-4 sm:px-6 bg-slate-50 dark:bg-navy-dark min-h-[75vh]">
    <div class="max-w-4xl mx-auto space-y-6">
        <x-info-sub-nav />

        <div class="bg-white dark:bg-navy border border-slate-200 dark:border-slate-700 rounded-2xl p-6 sm:p-10 shadow-sm space-y-6">
            <div class="text-center space-y-2 max-w-2xl mx-auto">
                <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-brand-blue dark:text-blue-400">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
                    <span>Cek Area</span>
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-navy dark:text-white">
                    Cek Area / Cek Coverage
                </h1>
                <p class="text-sm text-slate-600 dark:text-slate-300">
                    Pilih area Anda pada dropdown di bawah untuk mengecek ketersediaan jaringan aryaka network.
                </p>
            </div>

            <div class="border border-slate-200 dark:border-slate-700 rounded-2xl p-5 sm:p-6 bg-slate-50 dark:bg-navy-dark space-y-5">
                <form method="GET" action="{{ route('cek-area') }}" class="space-y-2">
                    <input type="hidden" name="checked" value="1" />
                    <label for="selectCoverageArea" class="block text-sm font-bold text-navy dark:text-white">
                        Pilih Area
                    </label>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <select
                            id="selectCoverageArea"
                            name="area"
                            class="flex-1 h-11 px-4 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy text-navy dark:text-slate-100 font-medium text-sm focus:outline-none focus:border-brand-blue focus:ring-2 focus:ring-blue-100 min-w-0"
                        >
                            <option value="">-- Pilih Area Kamu --</option>
                            @foreach($areas as $area)
                                <option value="{{ $area->name }}" @selected($selectedArea === $area->name)>
                                    {{ $area->name }}
                                </option>
                            @endforeach
                        </select>
                        <button
                            type="submit"
                            class="w-full sm:w-auto h-11 bg-brand-blue hover:bg-brand-blue-dark text-white font-bold text-sm px-6 rounded-xl transition cursor-pointer shrink-0 shadow-xs"
                        >
                            Cek Area
                        </button>
                    </div>
                </form>

                @if($result && $result['type'] === 'empty')
                    <div class="p-4 rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-700 text-xs sm:text-sm text-amber-900 dark:text-amber-200 font-semibold text-center flex items-center justify-center gap-2">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
                        <span>Silakan pilih area terlebih dahulu sebelum mengecek ketersediaan jaringan.</span>
                    </div>
                @elseif($result && $result['type'] === 'covered')
                    <div class="p-5 rounded-xl bg-blue-50 dark:bg-blue-950/40 border border-brand-blue text-xs sm:text-sm text-navy dark:text-slate-100 space-y-2.5 text-center">
                        <p class="font-extrabold text-brand-blue dark:text-blue-400 inline-flex items-center justify-center gap-1.5 text-sm sm:text-base">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
                            <span>Area Tercover: {{ $result['area'] }}</span>
                        </p>
                        <p class="text-slate-700 dark:text-slate-300 leading-relaxed">
                            Jaringan aryaka network tersedia di area {{ $result['area'] }}. Semua paket GRATIS Biaya Pemasangan &amp; GRATIS Pinjam Modem Fiber / ONT + Router WiFi selama berlangganan.
                        </p>
                        <div class="pt-1">
                            <a href="{{ route('daftar', ['area' => $result['area']]) }}"
                               class="inline-block px-5 py-2.5 rounded-xl bg-brand-blue hover:bg-brand-blue-dark text-white font-bold text-xs sm:text-sm transition">
                                Daftar Sekarang
                            </a>
                        </div>
                    </div>
                @elseif($result && $result['type'] === 'uncovered')
                    <div class="p-5 rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-300 dark:border-amber-700 text-xs sm:text-sm text-navy dark:text-slate-100 space-y-2.5 text-center">
                        <p class="font-extrabold text-amber-900 dark:text-amber-300 text-sm sm:text-base">
                            Belum Tercover: {{ $result['area'] }}
                        </p>
                        <p class="text-slate-700 dark:text-slate-300">
                            Area {{ $result['area'] }} belum terdaftar pada coverage otomatis kami. Silakan konfirmasi manual bersama Admin melalui WhatsApp.
                        </p>
                        <a href="https://wa.me/{{ $waDaftar }}?text={{ rawurlencode('Halo Admin aryaka network, saya ingin cek ketersediaan jaringan di area ' . $result['area'] . '.') }}"
                           target="_blank" rel="noopener noreferrer"
                           class="inline-block mt-1 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm transition">
                            Hubungi Admin via WhatsApp
                        </a>
                    </div>
                @endif

                <div class="pt-4 border-t border-slate-200 dark:border-slate-700 flex flex-col sm:flex-row items-center justify-between gap-3 text-sm text-slate-600 dark:text-slate-300">
                    <span>
                        Cek manual bersama Admin aryaka network melalui tombol WhatsApp bila area Anda belum tercantum.
                    </span>
                    <a href="{{ $waManualHref }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shrink-0 transition">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
                        <span>Chat WhatsApp Admin</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
