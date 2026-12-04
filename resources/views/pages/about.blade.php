@extends('layouts.app')

@section('title', 'Tentang Kami — aryaka network')

@section('content')
<main>
    <section class="hero-wave relative overflow-hidden px-4 py-20 text-white sm:px-6 sm:py-28">
        <div class="relative mx-auto max-w-4xl text-center">
            <p class="mb-4 text-xs font-bold tracking-[.18em] text-blue-200 uppercase">Tentang aryaka network</p>
            <h1 class="text-3xl font-extrabold tracking-tight sm:text-5xl">Konektivitas yang dirancang untuk tumbuh bersama Anda.</h1>
            <p class="mx-auto mt-6 max-w-2xl text-base leading-relaxed text-slate-200">
                {{ $siteConfig['about']['isi'] ?? '' }}
            </p>
            <a href="{{ route('daftar') }}"
               class="mt-8 inline-flex items-center gap-2 rounded-xl bg-brand-blue px-6 py-3 font-bold transition hover:-translate-y-0.5 hover:bg-brand-blue-dark">
                <span>Mulai Berlangganan</span>
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
            </a>
        </div>
    </section>

    <section class="surface-glow px-4 py-16 sm:px-6 sm:py-24">
        <div class="mx-auto max-w-6xl">
            <div class="grid gap-8 rounded-3xl border border-blue-100 dark:border-slate-700 bg-white dark:bg-navy p-7 shadow-[0_16px_48px_-28px_rgba(11,25,44,.35)] lg:grid-cols-[.85fr_1.15fr] lg:p-11">
                <div class="rounded-2xl bg-navy dark:bg-navy-dark p-7 text-white border border-white/10">
                    <span class="text-xs font-bold tracking-widest text-blue-300 uppercase">PT Aryaka Lintas Media</span>
                    <h2 class="mt-3 text-2xl font-extrabold">Internet yang terasa sederhana dan dapat diandalkan.</h2>
                    <div class="mt-7 h-px bg-white/15"></div>
                    <p class="mt-6 text-sm leading-relaxed text-slate-300">
                        Kami berfokus menyediakan akses yang jelas, dukungan yang mudah dihubungi, dan pilihan koneksi yang terjangkau untuk kebutuhan digital sehari-hari.
                    </p>
                </div>
                <div>
                    <p class="text-xs font-bold tracking-widest text-brand-blue dark:text-blue-400 uppercase">Profil perusahaan</p>
                    <h2 class="mt-2 text-2xl font-extrabold text-navy dark:text-white sm:text-3xl">
                        {{ $siteConfig['about']['judul'] ?? 'Tentang aryaka network' }}
                    </h2>
                    <p class="mt-5 leading-relaxed text-slate-600 dark:text-slate-300">
                        {{ $siteConfig['about']['isi'] ?? '' }}
                    </p>
                    <dl class="mt-8 grid grid-cols-2 gap-4">
                        <div class="rounded-xl bg-blue-50 dark:bg-navy-soft p-4">
                            <dt class="text-xs font-bold uppercase text-slate-500 dark:text-slate-300">Pemasangan</dt>
                            <dd class="mt-1 font-extrabold text-navy dark:text-white">Gratis</dd>
                        </div>
                        <div class="rounded-xl bg-blue-50 dark:bg-navy-soft p-4">
                            <dt class="text-xs font-bold uppercase text-slate-500 dark:text-slate-300">Dukungan</dt>
                            <dd class="mt-1 font-extrabold text-navy dark:text-white">Responsif</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </section>

    <section class="px-4 py-16 sm:px-6 sm:py-24 bg-white dark:bg-navy-dark">
        <div class="mx-auto max-w-6xl">
            <div class="mx-auto mb-12 max-w-3xl text-center">
                <p class="text-xs font-bold tracking-widest text-brand-blue dark:text-blue-400 uppercase">Layanan Kami</p>
                <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-navy dark:text-white sm:text-4xl">Solusi untuk koneksi yang lebih baik.</h2>
                <p class="mt-4 text-slate-600 dark:text-slate-300">
                    Harga yang Kompetitif, Transparan, dan Terjangkau, Dirancang untuk Sesuai dengan Setiap Anggaran Tanpa Mengorbankan Kualitas dan Keandalan.
                </p>
            </div>
            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach($services as $idx => $service)
                    <article class="group rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-navy p-6 transition hover:-translate-y-1 hover:border-blue-200 dark:hover:border-blue-500/50 hover:shadow-lg">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 dark:bg-navy-soft text-brand-blue dark:text-blue-400">
                            @switch($idx % 6)
                                @case(0)
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4.9 16.1C1 12.2 1 5.8 4.9 1.9"/><path d="M7.8 4.7a6.14 6.14 0 0 0-.8 7.5"/><circle cx="12" cy="9" r="2"/><path d="M16.2 4.8c2 2 2.26 5.11.8 7.47"/><path d="M19.1 1.9a9.96 9.96 0 0 1 0 14.1"/><path d="M9.5 18h5"/><path d="m8 22 4-11 4 11"/></svg>
                                    @break
                                @case(1)
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="16" y="16" width="6" height="6" rx="1"/><rect x="2" y="16" width="6" height="6" rx="1"/><rect x="9" y="2" width="6" height="6" rx="1"/><path d="M5 16v-3a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3"/><path d="M12 12V8"/></svg>
                                    @break
                                @case(2)
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a1 1 0 0 1-1-1v-1a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v1a1 1 0 0 1-1 1"/><path d="M19 15V6.5a1 1 0 0 0-7 0v11a1 1 0 0 1-7 0V9"/><path d="M21 21v-2h-4"/><path d="M3 5h4V3"/><path d="M7 5a1 1 0 0 1 1 1v1a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a1 1 0 0 1 1-1V3"/></svg>
                                    @break
                                @case(3)
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a9 9 0 0 1 18 0v7a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3"/></svg>
                                    @break
                                @case(4)
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"/></svg>
                                    @break
                                @default
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="8" x="2" y="2" rx="2" ry="2"/><rect width="20" height="8" x="2" y="14" rx="2" ry="2"/><line x1="6" x2="6.01" y1="6" y2="6"/><line x1="6" x2="6.01" y1="18" y2="18"/></svg>
                            @endswitch
                        </span>
                        <h3 class="mt-5 text-lg font-extrabold text-navy dark:text-white">{{ $service->title }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ $service->desc }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</main>
@endsection
