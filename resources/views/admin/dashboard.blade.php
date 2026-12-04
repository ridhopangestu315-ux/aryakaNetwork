@extends('layouts.admin')

@section('title', 'Dashboard Admin — aryaka network')

@section('content')
@php
    $allTabs = [
        ['key' => 'dashboard', 'label' => 'Dashboard & Statistik', 'badge' => null, 'fullOnly' => false],
        ['key' => 'pendaftar', 'label' => 'Pendaftar Baru', 'badge' => $newRegCount, 'fullOnly' => false],
        ['key' => 'chat', 'label' => 'Chat Pelanggan', 'badge' => $unreadChatCount, 'fullOnly' => true],
        ['key' => 'website', 'label' => 'Pengaturan Website & AI', 'badge' => null, 'fullOnly' => true],
        ['key' => 'promo', 'label' => 'Promo & Voucher', 'badge' => null, 'fullOnly' => true],
        ['key' => 'pengumuman', 'label' => 'Pengumuman', 'badge' => null, 'fullOnly' => true],
        ['key' => 'voucher', 'label' => 'Kelola Kode Voucher', 'badge' => null, 'fullOnly' => true],
        ['key' => 'log', 'label' => 'Log Aktivitas', 'badge' => null, 'fullOnly' => true],
        ['key' => 'pengaturan', 'label' => 'Admin, Akses & Backup', 'badge' => null, 'fullOnly' => true],
        ['key' => 'logo', 'label' => 'Pengaturan Logo', 'badge' => null, 'fullOnly' => true],
    ];
    $visibleTabs = array_filter($allTabs, fn ($t) => $isFullAdmin || !$t['fullOnly']);
@endphp

<section class="py-8 sm:py-12 px-4 sm:px-6 bg-slate-50 dark:bg-navy-dark min-h-[80vh]">
    <div class="max-w-6xl mx-auto space-y-6">
        {{-- Live Alert --}}
        @if(session('admin_alert'))
            <div x-data="{ show: true }" x-show="show" class="p-4 rounded-2xl bg-blue-50 dark:bg-blue-950/50 border border-brand-blue text-navy dark:text-slate-100 flex items-center justify-between gap-3 shadow-xs">
                <p class="text-xs sm:text-sm font-bold inline-flex items-center gap-2">
                    <svg class="w-4 h-4 text-brand-blue dark:text-blue-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                    <span>{{ session('admin_alert') }}</span>
                </p>
                <button type="button" @click="show = false" class="text-xs font-extrabold text-brand-blue dark:text-blue-400 hover:underline cursor-pointer shrink-0">
                    Tutup
                </button>
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 rounded-2xl bg-red-50 dark:bg-red-950/40 border border-red-300 dark:border-red-700 text-red-700 dark:text-red-300 text-xs sm:text-sm space-y-1">
                @foreach($errors->all() as $err)
                    <p class="font-bold">• {{ $err }}</p>
                @endforeach
            </div>
        @endif

        {{-- Header Bar --}}
        <div class="bg-white dark:bg-navy border border-slate-200 dark:border-slate-700 rounded-2xl p-5 sm:p-6 flex flex-wrap items-center justify-between gap-4 shadow-sm">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-brand-blue dark:text-blue-400">
                    Dashboard Admin
                </span>
                <h1 class="text-xl sm:text-2xl font-extrabold text-navy dark:text-white">
                    aryaka network — PT ARYAKA LINTAS MEDIA
                </h1>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    Masuk sebagai: {{ auth()->user()->email }} ({{ auth()->user()->role }})
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('home') }}"
                   class="px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-navy dark:text-slate-100 text-xs font-bold hover:bg-slate-100 dark:hover:bg-navy-soft transition">
                    Lihat Beranda
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-navy hover:bg-navy-soft dark:bg-brand-blue dark:hover:bg-brand-blue-dark text-white text-xs font-bold transition cursor-pointer">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>

        {{-- Navigation Tabs --}}
        <div class="flex flex-wrap gap-2">
            @foreach($visibleTabs as $t)
                @php $active = $activeTab === $t['key']; @endphp
                <a href="{{ route('admin.index', ['tab' => $t['key']]) }}"
                   class="px-3.5 py-2 rounded-xl text-xs sm:text-sm font-bold transition inline-flex items-center gap-1.5 {{ $active ? 'bg-navy text-white shadow-xs dark:bg-brand-blue' : 'bg-white dark:bg-navy border border-slate-200 dark:border-slate-700 text-navy dark:text-slate-100 hover:bg-slate-100 dark:hover:bg-navy-soft' }}">
                    <span>{{ $t['label'] }}</span>
                    @if(!empty($t['badge']) && $t['badge'] > 0)
                        <span class="px-1.5 py-0.5 text-[10px] font-extrabold rounded-full bg-red-600 text-white">
                            {{ $t['badge'] }}
                        </span>
                    @endif
                </a>
            @endforeach
        </div>

        {{-- Active Tab Content --}}
        @include('admin.tabs.' . $activeTab)
    </div>
</section>
@endsection
