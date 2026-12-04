@extends('layouts.app')

@section('title', '404 Halaman Tidak Ditemukan — aryaka network')

@section('content')
<section class="py-20 px-4 sm:px-6 bg-slate-50 dark:bg-navy-dark min-h-[70vh] flex items-center">
    <div class="max-w-xl mx-auto text-center bg-white dark:bg-navy border border-slate-200 dark:border-slate-800 rounded-3xl p-8 sm:p-12 shadow-sm space-y-4">
        <p class="text-xs font-extrabold tracking-[.2em] text-brand-blue dark:text-blue-400 uppercase">Error 404</p>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-navy dark:text-white">Halaman Tidak Ditemukan</h1>
        <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
            Maaf, halaman yang Anda cari tidak tersedia atau telah dipindahkan.
        </p>
        <div class="pt-3 flex flex-wrap justify-center gap-3">
            <a href="{{ route('home') }}" class="rounded-xl bg-brand-blue hover:bg-brand-blue-dark px-6 py-3 text-sm font-bold text-white transition">
                Kembali ke Beranda
            </a>
            <a href="{{ route('cek-area') }}" class="rounded-xl border border-slate-300 dark:border-slate-700 px-6 py-3 text-sm font-bold text-navy dark:text-slate-100 hover:bg-slate-100 dark:hover:bg-navy-soft transition">
                Cek Area
            </a>
        </div>
    </div>
</section>
@endsection
