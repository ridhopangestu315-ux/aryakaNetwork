@extends('layouts.app')

@section('title', 'Layanan Kami — aryaka network')

@section('content')
@php
    $waDaftar = $siteConfig['contact']['waDaftar'] ?? '6281298130365';
@endphp

<main>
    <section class="hero-wave px-4 py-20 text-white sm:px-6 sm:py-24">
        <div class="mx-auto max-w-5xl">
            <p class="text-xs font-bold tracking-[.18em] text-blue-200 uppercase">Layanan Kami</p>
            <h1 class="mt-3 max-w-3xl text-3xl font-extrabold tracking-tight sm:text-5xl">
                Solusi konektivitas untuk rumah, usaha, dan infrastruktur Anda.
            </h1>
            <p class="mt-5 max-w-2xl leading-relaxed text-slate-200">
                Jelajahi portfolio solusi jaringan dan teknologi kami. Tim kami siap membantu menemukan kebutuhan yang tepat.
            </p>
        </div>
    </section>

    <section class="surface-glow px-4 py-16 sm:px-6 sm:py-24">
        <div class="mx-auto max-w-6xl">
            <div class="mb-10 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-bold tracking-widest text-brand-blue dark:text-blue-400 uppercase">Portfolio</p>
                    <h2 class="mt-2 text-3xl font-extrabold text-navy dark:text-white">Layanan yang dapat dikembangkan.</h2>
                </div>
                <p class="max-w-md text-sm text-slate-600 dark:text-slate-300">
                    Setiap solusi dapat dikonsultasikan sesuai kondisi lokasi dan kebutuhan Anda.
                </p>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                @foreach($portfolios as $idx => $item)
                    @php
                        $href = 'https://wa.me/' . $waDaftar . '?text=' . rawurlencode("Halo Admin aryaka network, saya ingin konsultasi {$item->title}.");
                    @endphp
                    <article class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-navy shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        @if($item->photo_url)
                            <img src="{{ $item->photo_url }}" alt="{{ $item->title }}" loading="lazy" class="h-52 w-full object-cover" />
                        @endif
                        <div class="p-7">
                            <div class="flex items-start justify-between gap-4">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 dark:bg-navy-soft text-brand-blue dark:text-blue-400">
                                    @switch($idx % 4)
                                        @case(0)
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 12h.01"/><path d="M16 6V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/><path d="M22 13a18.15 18.15 0 0 1-20 0"/><rect width="20" height="14" x="2" y="6" rx="2"/></svg>
                                            @break
                                        @case(1)
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/><path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                                            @break
                                        @case(2)
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" x2="21" y1="22" y2="22"/><line x1="6" x2="6" y1="18" y2="11"/><line x1="10" x2="10" y1="18" y2="11"/><line x1="14" x2="14" y1="18" y2="11"/><line x1="18" x2="18" y1="18" y2="11"/><polygon points="12 2 20 7 4 7"/></svg>
                                            @break
                                        @default
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4.9 19.1C1 15.2 1 8.8 4.9 4.9"/><path d="M7.8 16.2c-2.3-2.3-2.3-6.1 0-8.5"/><circle cx="12" cy="12" r="2"/><path d="M16.2 7.8c2.3 2.3 2.3 6.1 0 8.5"/><path d="M19.1 4.9C23 8.8 23 15.1 19.1 19"/></svg>
                                    @endswitch
                                </span>
                                <span class="rounded-full bg-slate-100 dark:bg-navy-soft px-3 py-1 text-[10px] font-bold tracking-wide text-slate-600 dark:text-slate-300 uppercase">
                                    {{ $item->tag }}
                                </span>
                            </div>
                            <h3 class="mt-5 text-xl font-extrabold text-navy dark:text-white">{{ $item->title }}</h3>
                            <p class="mt-3 text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ $item->desc }}</p>
                            <a href="{{ $href }}" target="_blank" rel="noreferrer"
                               class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-brand-blue dark:text-blue-400 hover:text-brand-blue-dark">
                                <span>Konsultasikan kebutuhan</span>
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</main>
@endsection
