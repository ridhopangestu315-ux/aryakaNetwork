@php
    $subTabs = [
        ['label' => 'Cek Area', 'route' => 'cek-area', 'path' => '/cek-area', 'icon' => 'map-pin'],
        ['label' => 'Cek Perangkat', 'route' => 'cek-perangkat', 'path' => '/cek-perangkat', 'icon' => 'laptop'],
        ['label' => 'Cek Speed', 'route' => 'speedtest', 'path' => '/speedtest', 'icon' => 'gauge'],
        ['label' => 'Info Lengkap', 'route' => 'info', 'path' => '/info', 'icon' => 'info'],
        ['label' => 'FAQ', 'route' => 'faq', 'path' => '/faq', 'icon' => 'help-circle'],
    ];
@endphp

<div class="space-y-4">
    <div class="flex items-center justify-between gap-2 flex-wrap">
        <a href="{{ route('home') }}"
           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-navy text-navy dark:text-slate-100 hover:bg-navy hover:text-white hover:border-navy dark:hover:bg-brand-blue transition text-xs font-bold">
            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
            <span>Kembali ke Beranda</span>
        </a>
        <span class="text-xs text-slate-500 dark:text-slate-400 font-semibold">Info Kami • /{{ ltrim(request()->path(), '/') }}</span>
    </div>

    <div class="flex items-center gap-2 overflow-x-auto pb-1 thin-scrollbar">
        @foreach($subTabs as $tab)
            @php $active = request()->routeIs($tab['route']); @endphp
            <a href="{{ route($tab['route']) }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold shrink-0 transition {{ $active ? 'bg-navy text-white shadow-xs dark:bg-brand-blue' : 'bg-white dark:bg-navy border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:border-brand-blue hover:text-brand-blue dark:hover:text-blue-300' }}">
                @if($tab['icon'] === 'map-pin')
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
                @elseif($tab['icon'] === 'laptop')
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 16V7a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v9m16 0H4m16 0 1.28 2.55a1 1 0 0 1-.9 1.45H3.62a1 1 0 0 1-.9-1.45L4 16"/></svg>
                @elseif($tab['icon'] === 'gauge')
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 14 4-4"/><path d="M3.34 19a10 10 0 1 1 17.32 0"/></svg>
                @elseif($tab['icon'] === 'info')
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                @else
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/></svg>
                @endif
                <span>{{ $tab['label'] }}</span>
            </a>
        @endforeach
    </div>
</div>
