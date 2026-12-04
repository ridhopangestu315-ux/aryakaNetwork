@extends('layouts.app')

@section('title', 'aryaka network — PT ARYAKA LINTAS MEDIA')

@section('content')
<main>
    {{-- Hero Section --}}
    <section id="beranda" class="hero-wave relative overflow-hidden px-4 py-16 text-white sm:px-6 sm:py-20 lg:py-24">
        <div class="relative mx-auto max-w-5xl text-center">
            <p class="text-xs font-bold tracking-[.14em] text-blue-200 sm:text-sm">
                PT ARYAKA LINTAS MEDIA <span class="px-1.5">•</span> {{ $siteConfig['contact']['jamLayanan'] ?? '08.00 - 17.00 WIB' }}
            </p>
            <h1 class="mx-auto mt-3 max-w-4xl text-4xl font-extrabold leading-[1.08] tracking-tight sm:text-5xl lg:text-6xl">
                Internet Fiber Cepat &amp; Stabil <span class="block">Bersama aryaka network</span>
            </h1>
            <p class="mx-auto mt-5 max-w-3xl text-base leading-relaxed text-slate-200 sm:text-lg">
                Koneksi internet untuk rumah dan usaha. Semua paket GRATIS Biaya Pemasangan.
            </p>
            <div class="mt-7 flex flex-wrap justify-center gap-3">
                <a href="#paket"
                   class="inline-flex items-center gap-2 rounded-xl bg-brand-blue px-7 py-3.5 font-bold shadow-lg shadow-blue-700/30 transition hover:-translate-y-0.5 hover:bg-brand-blue-dark">
                    <span>Lihat Paket</span>
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
                <a href="{{ route('cek-area') }}"
                   class="rounded-xl border border-white/60 bg-white/5 px-7 py-3.5 font-bold transition hover:bg-white/15">
                    Cek Area
                </a>
            </div>
        </div>
    </section>

    {{-- 3 Keunggulan --}}
    <section class="border-b border-slate-100 dark:border-slate-800 bg-white dark:bg-navy px-4 py-6 sm:px-6">
        <div class="mx-auto grid max-w-6xl gap-4 sm:grid-cols-3 sm:gap-0">
            <div class="flex items-center justify-center gap-3 py-2 text-navy dark:text-white sm:border-r sm:border-slate-200 dark:sm:border-slate-800">
                <svg class="h-8 w-8 text-brand-blue dark:text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h.01"/><path d="M2 8.82a15 15 0 0 1 20 0"/><path d="M5 12.859a10 10 0 0 1 14 0"/><path d="M8.5 16.429a5 5 0 0 1 7 0"/></svg>
                <span class="font-extrabold">Koneksi Stabil</span>
            </div>
            <div class="flex items-center justify-center gap-3 py-2 text-navy dark:text-white sm:border-r sm:border-slate-200 dark:sm:border-slate-800">
                <svg class="h-8 w-8 text-brand-blue dark:text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z"/><circle cx="7.5" cy="7.5" r=".5" fill="currentColor"/></svg>
                <span class="font-extrabold">Harga Terjangkau</span>
            </div>
            <div class="flex items-center justify-center gap-3 py-2 text-navy dark:text-white">
                <svg class="h-8 w-8 text-brand-blue dark:text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a9 9 0 0 1 18 0v7a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3"/></svg>
                <span class="font-extrabold">Dukungan Pelanggan</span>
            </div>
        </div>
    </section>

    {{-- Mengenal Kami --}}
    <section class="surface-glow px-4 py-10 sm:px-6 sm:py-14">
        <div class="mx-auto grid max-w-6xl items-center gap-6 rounded-3xl border border-blue-200 dark:border-slate-700 bg-[#f7fbff] dark:bg-navy p-5 shadow-[0_16px_40px_-28px_rgba(11,25,44,.4)] md:grid-cols-[.8fr_1.25fr_auto] md:p-7">
            <div class="flex h-40 min-w-0 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-50 via-white to-blue-50 dark:from-navy-soft dark:via-navy-dark dark:to-navy-soft">
                <img
                    src="{{ asset('favicon.svg') }}?v=2"
                    alt="Simbol AN PT ARYAKA LINTAS MEDIA"
                    width="160"
                    height="160"
                    class="h-full max-w-full object-contain"
                />
            </div>
            <div class="border-l-0 border-blue-500 md:border-l md:pl-7">
                <p class="text-xs font-bold tracking-widest text-brand-blue dark:text-blue-400 uppercase">Mengenal Kami</p>
                <h2 class="mt-1 text-2xl font-extrabold text-navy dark:text-white sm:text-3xl">Tentang Kami</h2>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-slate-700 dark:text-slate-300">
                    {{ $siteConfig['about']['isi'] ?? '' }}
                </p>
            </div>
            <a href="{{ route('about') }}"
               class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-brand-blue px-5 py-3 font-bold text-white transition hover:bg-brand-blue-dark">
                <span>Selengkapnya</span>
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
            </a>
        </div>
    </section>

    {{-- Paket Internet --}}
    <section id="paket" class="surface-glow scroll-mt-16 px-4 py-12 sm:px-6 sm:py-16">
        <div class="mx-auto max-w-6xl">
            <div class="mb-8 text-center">
                <p class="text-xs font-bold tracking-widest text-brand-blue dark:text-blue-400 uppercase">Koneksi untuk setiap kebutuhan</p>
                <h2 class="mt-1 text-3xl font-extrabold tracking-tight text-navy dark:text-white sm:text-4xl">Paket Internet</h2>
                <p class="mt-1 text-slate-600 dark:text-slate-300">Pilih paket sesuai kebutuhan Anda</p>
            </div>

            <div class="grid gap-6 md:grid-cols-3">
                @foreach($pakets as $p)
                    @php $featured = (bool) $p->featured; @endphp
                    <article class="flex min-h-72 flex-col justify-between rounded-2xl border p-7 transition hover:-translate-y-1 {{ $featured ? 'border-brand-blue bg-navy text-white shadow-xl shadow-blue-900/20' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-navy text-navy dark:text-white shadow-sm' }}">
                        <div>
                            @if($featured)
                                <span class="inline-flex items-center gap-1 rounded-full bg-blue-500/20 px-2.5 py-1 text-[10px] font-bold tracking-wider text-blue-200 uppercase">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"/><path d="m9 12 2 2 4-4"/></svg>
                                    Pilihan populer
                                </span>
                            @endif
                            <h3 class="mt-3 text-xl font-extrabold">{{ $p->name }}</h3>
                            <p class="mt-1 {{ $featured ? 'text-blue-200' : 'text-slate-600 dark:text-slate-300' }}">{{ $p->speed }}</p>
                            <p class="mt-3 text-2xl font-extrabold {{ $featured ? 'text-blue-300' : 'text-brand-blue dark:text-blue-400' }}">{{ $p->price }}</p>
                            <p class="mt-3 text-sm font-semibold leading-relaxed {{ $featured ? 'text-slate-200' : 'text-slate-600 dark:text-slate-300' }}">{{ $p->alat }}</p>
                        </div>
                        <a href="{{ route('daftar', ['paket' => $p->form_value]) }}"
                           class="mt-7 block w-full rounded-xl bg-brand-blue py-3 text-center font-bold text-white transition hover:bg-brand-blue-dark">
                            DAFTAR DISINI
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA Cek Area --}}
    <section class="bg-navy px-4 py-12 text-white sm:px-6">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-6 text-center md:flex-row md:text-left">
            <div>
                <p class="text-xs font-bold tracking-widest text-blue-300 uppercase">Butuh bantuan memilih paket?</p>
                <h2 class="mt-2 text-2xl font-extrabold">Cek jangkauan area Anda lebih dulu.</h2>
            </div>
            <a href="{{ route('cek-area') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 font-bold text-navy transition hover:bg-blue-50">
                <svg class="h-4 w-4 text-brand-blue" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
                <span>Cek Area</span>
            </a>
        </div>
    </section>
</main>
@endsection
