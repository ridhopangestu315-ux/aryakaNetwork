@extends('layouts.app')

@section('title', 'FAQ — aryaka network')

@section('content')
<section class="py-10 sm:py-14 px-4 sm:px-6 bg-slate-50 dark:bg-navy-dark min-h-[75vh]">
    <div class="max-w-4xl mx-auto space-y-6">
        <x-info-sub-nav />

        <div class="bg-white dark:bg-navy border border-slate-200 dark:border-slate-700 rounded-2xl p-6 sm:p-8 shadow-sm text-center space-y-2">
            <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-brand-blue dark:text-blue-400">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/></svg>
                <span>FAQ / Tanya Jawab</span>
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-navy dark:text-white">
                Pertanyaan Umum Seputar aryaka network
            </h1>
            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300">
                Klik pertanyaan di bawah untuk membuka atau menutup jawaban.
            </p>
        </div>

        <div x-data="{ openIdx: { 0: true } }" class="space-y-3">
            @foreach($faqs as $idx => $item)
                <div class="bg-white dark:bg-navy border border-slate-200 dark:border-slate-700 rounded-2xl overflow-hidden shadow-2xs transition">
                    <button
                        type="button"
                        @click="openIdx[{{ $idx }}] = !openIdx[{{ $idx }}]"
                        :aria-expanded="Boolean(openIdx[{{ $idx }}])"
                        class="w-full px-5 py-4 text-left flex items-center justify-between gap-4 font-bold text-xs sm:text-sm text-navy dark:text-white hover:bg-slate-50 dark:hover:bg-navy-soft transition cursor-pointer"
                    >
                        <span>{{ $item->question }}</span>
                        <svg
                            class="w-4 h-4 text-brand-blue dark:text-blue-400 shrink-0 transition-transform duration-200"
                            :class="{ 'rotate-180': openIdx[{{ $idx }}] }"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        >
                            <path d="m6 9 6 6 6-6"/>
                        </svg>
                    </button>
                    <div
                        x-show="openIdx[{{ $idx }}]"
                        x-cloak
                        class="px-5 pb-4 text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed border-t border-slate-100 dark:border-slate-800 pt-3"
                    >
                        {{ $item->answer }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
