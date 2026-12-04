@php
    $infoItems = [
        ['label' => 'Cek Area', 'route' => 'cek-area', 'icon' => 'map-pin'],
        ['label' => 'Cek Perangkat', 'route' => 'cek-perangkat', 'icon' => 'laptop'],
        ['label' => 'Cek Speed', 'route' => 'speedtest', 'icon' => 'gauge'],
        ['label' => 'Info Lengkap', 'route' => 'info', 'icon' => 'info'],
        ['label' => 'FAQ', 'route' => 'faq', 'icon' => 'help-circle'],
    ];
    $isInfoActive = collect($infoItems)->contains(fn ($item) => request()->routeIs($item['route']));
    $logoSrc = $brandLogoUrl ?? asset('images/brand/aryaka-logo.png');
@endphp

<header
    x-data="{
        open: false,
        infoOpen: false,
        dark: document.documentElement.classList.contains('dark'),
        toggleTheme() {
            this.dark = window.aryakaTheme.toggle();
        }
    }"
    @aryaka-theme-changed.window="dark = $event.detail.dark"
    class="sticky top-0 z-50 border-b border-slate-200 bg-white dark:border-slate-800 dark:bg-navy"
>
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:h-[72px] sm:px-6">
        <a href="{{ route('home') }}" aria-label="Beranda aryaka network" class="min-w-0 max-w-[60%] rounded-sm">
            <img
                src="{{ $logoSrc }}"
                alt="Logo PT ARYAKA LINTAS MEDIA"
                width="1600"
                height="533"
                class="block aspect-[1600/533] h-auto w-40 max-w-full object-contain sm:w-48 dark:brightness-0 dark:invert"
            />
        </a>

        <nav class="hidden items-center gap-1 lg:flex" aria-label="Navigasi utama">
            <a href="{{ route('home') }}"
               class="rounded-lg px-3 py-2 text-sm font-bold transition {{ request()->routeIs('home') ? 'bg-blue-50 text-brand-blue dark:bg-blue-950/60 dark:text-blue-400' : 'text-slate-700 hover:bg-slate-100 hover:text-navy dark:text-slate-200 dark:hover:bg-navy-soft dark:hover:text-white' }}">
                Beranda
            </a>
            <a href="{{ route('home') }}#paket"
               class="rounded-lg px-3 py-2 text-sm font-bold transition text-slate-700 hover:bg-slate-100 hover:text-navy dark:text-slate-200 dark:hover:bg-navy-soft dark:hover:text-white">
                Paket Internet
            </a>
            <a href="{{ route('services') }}"
               class="rounded-lg px-3 py-2 text-sm font-bold transition {{ request()->routeIs('services') ? 'bg-blue-50 text-brand-blue dark:bg-blue-950/60 dark:text-blue-400' : 'text-slate-700 hover:bg-slate-100 hover:text-navy dark:text-slate-200 dark:hover:bg-navy-soft dark:hover:text-white' }}">
                Layanan Kami
            </a>
            <a href="{{ route('about') }}"
               class="rounded-lg px-3 py-2 text-sm font-bold transition {{ request()->routeIs('about') ? 'bg-blue-50 text-brand-blue dark:bg-blue-950/60 dark:text-blue-400' : 'text-slate-700 hover:bg-slate-100 hover:text-navy dark:text-slate-200 dark:hover:bg-navy-soft dark:hover:text-white' }}">
                Tentang Kami
            </a>

            {{-- Dropdown Info Kami --}}
            <div class="relative" @click.outside="infoOpen = false">
                <button
                    type="button"
                    @click="infoOpen = !infoOpen"
                    :aria-expanded="infoOpen"
                    class="inline-flex items-center gap-1 rounded-lg px-3 py-2 text-sm font-bold cursor-pointer {{ $isInfoActive ? 'bg-blue-50 text-brand-blue dark:bg-blue-950/60 dark:text-blue-400' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-navy-soft' }}"
                >
                    <span>Info Kami</span>
                    <svg class="h-4 w-4 transition" :class="{ 'rotate-180': infoOpen }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                </button>
                <div
                    x-show="infoOpen"
                    x-cloak
                    x-transition
                    class="absolute right-0 top-full mt-2 w-60 rounded-2xl border border-slate-200 bg-white p-2 shadow-xl dark:border-slate-700 dark:bg-navy"
                >
                    @foreach($infoItems as $item)
                        <a href="{{ route($item['route']) }}"
                           class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm font-semibold text-navy hover:bg-blue-50 dark:text-slate-100 dark:hover:bg-navy-soft {{ request()->routeIs($item['route']) ? 'bg-blue-50 text-brand-blue dark:bg-navy-soft dark:text-blue-300' : '' }}">
                            @if($item['icon'] === 'map-pin')
                                <svg class="h-4 w-4 text-brand-blue dark:text-blue-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
                            @elseif($item['icon'] === 'laptop')
                                <svg class="h-4 w-4 text-brand-blue dark:text-blue-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 16V7a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v9m16 0H4m16 0 1.28 2.55a1 1 0 0 1-.9 1.45H3.62a1 1 0 0 1-.9-1.45L4 16"/></svg>
                            @elseif($item['icon'] === 'gauge')
                                <svg class="h-4 w-4 text-brand-blue dark:text-blue-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 14 4-4"/><path d="M3.34 19a10 10 0 1 1 17.32 0"/></svg>
                            @elseif($item['icon'] === 'info')
                                <svg class="h-4 w-4 text-brand-blue dark:text-blue-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                            @else
                                <svg class="h-4 w-4 text-brand-blue dark:text-blue-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/></svg>
                            @endif
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Theme Toggle --}}
            <button
                type="button"
                @click="toggleTheme()"
                :aria-label="dark ? 'Aktifkan Light Mode' : 'Aktifkan Dark Mode'"
                :title="dark ? 'Light Mode' : 'Dark Mode'"
                class="ml-1 flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100 hover:text-navy dark:border-slate-700 dark:text-slate-200 dark:hover:bg-navy-soft transition cursor-pointer"
            >
                <svg x-show="!dark" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
                <svg x-show="dark" x-cloak class="h-4 w-4 text-amber-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
            </button>

            <a href="{{ route('daftar') }}"
               class="ml-1 rounded-xl bg-brand-blue px-4 py-2 text-sm font-bold text-white hover:bg-brand-blue-dark transition">
                Daftar
            </a>
            <a href="{{ route('admin.index') }}"
               class="inline-flex items-center gap-1 rounded-xl border border-slate-300 px-3 py-2 text-sm font-bold text-navy hover:bg-slate-100 dark:border-slate-700 dark:text-slate-100 dark:hover:bg-navy-soft transition">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>
                <span>Admin</span>
            </a>
        </nav>

        {{-- Mobile controls --}}
        <div class="flex items-center gap-2 lg:hidden">
            <button
                type="button"
                @click="toggleTheme()"
                :aria-label="dark ? 'Aktifkan Light Mode' : 'Aktifkan Dark Mode'"
                class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-300 text-navy dark:border-slate-700 dark:text-slate-100 cursor-pointer"
            >
                <svg x-show="!dark" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
                <svg x-show="dark" x-cloak class="h-4 w-4 text-amber-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
            </button>

            <button
                type="button"
                @click="open = !open"
                :aria-label="open ? 'Tutup navigasi' : 'Buka navigasi'"
                :aria-expanded="open"
                class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-300 text-navy dark:border-slate-700 dark:text-slate-100 cursor-pointer"
            >
                <svg x-show="!open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
                <svg x-show="open" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
    </div>

    {{-- Mobile drawer --}}
    <div x-show="open" x-cloak x-transition class="border-t border-slate-200 bg-white px-4 py-3 dark:border-slate-800 dark:bg-navy lg:hidden">
        <nav class="mx-auto max-w-7xl space-y-1">
            <a href="{{ route('home') }}" @click="open = false" class="block w-full rounded-xl px-3 py-3 text-left text-sm font-bold text-navy hover:bg-slate-100 dark:text-slate-100 dark:hover:bg-navy-soft">Beranda</a>
            <a href="{{ route('home') }}#paket" @click="open = false" class="block w-full rounded-xl px-3 py-3 text-left text-sm font-bold text-navy hover:bg-slate-100 dark:text-slate-100 dark:hover:bg-navy-soft">Paket Internet</a>
            <a href="{{ route('services') }}" @click="open = false" class="block w-full rounded-xl px-3 py-3 text-left text-sm font-bold text-navy hover:bg-slate-100 dark:text-slate-100 dark:hover:bg-navy-soft">Layanan Kami</a>
            <a href="{{ route('about') }}" @click="open = false" class="block w-full rounded-xl px-3 py-3 text-left text-sm font-bold text-navy hover:bg-slate-100 dark:text-slate-100 dark:hover:bg-navy-soft">Tentang Kami</a>

            <p class="px-3 pt-2 text-xs font-bold tracking-widest text-slate-400 uppercase">Info Kami</p>
            @foreach($infoItems as $item)
                <a href="{{ route($item['route']) }}" @click="open = false" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm font-semibold text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-navy-soft">
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach

            <div class="grid grid-cols-2 gap-3 pt-3">
                <a href="{{ route('daftar') }}" class="rounded-xl bg-brand-blue py-3 text-center text-sm font-bold text-white">Daftar</a>
                <a href="{{ route('admin.index') }}" class="rounded-xl border border-slate-300 py-3 text-center text-sm font-bold text-navy dark:border-slate-700 dark:text-slate-100">Admin</a>
            </div>
        </nav>
    </div>
</header>
