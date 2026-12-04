<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="robots" content="noindex, nofollow" />
    <title>Dashboard Admin — aryaka network</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}" />
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}" />
    <link rel="icon" type="image/svg+xml" sizes="any" href="{{ asset('favicon.svg') }}?v=2" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>
  <body class="bg-[#F4F7FC] text-navy antialiased">
    @php
      $sidebarItems = [
          ['key' => 'dashboard', 'label' => 'Dashboard', 'url' => route('admin.index', ['tab' => 'dashboard']), 'icon' => 'home', 'fullOnly' => false],
          ['key' => 'pendaftar', 'label' => 'Pendaftaran', 'url' => route('admin.index', ['tab' => 'pendaftar']), 'icon' => 'file-text', 'fullOnly' => false],
          ['key' => 'chat', 'label' => 'Pelanggan', 'url' => route('admin.index', ['tab' => 'chat']), 'icon' => 'users', 'fullOnly' => true],
          ['key' => 'paket', 'label' => 'Paket & Layanan', 'url' => route('admin.index', ['tab' => 'website']) . '#paket-section', 'icon' => 'box', 'fullOnly' => true],
          ['key' => 'wilayah', 'label' => 'Wilayah Cakupan', 'url' => route('admin.index', ['tab' => 'website']) . '#area-section', 'icon' => 'map-pin', 'fullOnly' => true],
          ['key' => 'voucher', 'label' => 'Voucher', 'url' => route('admin.index', ['tab' => 'voucher']), 'icon' => 'ticket', 'fullOnly' => true],
          ['key' => 'website', 'label' => 'Konten Website', 'url' => route('admin.index', ['tab' => 'website']), 'icon' => 'globe', 'fullOnly' => true],
          ['key' => 'pengumuman', 'label' => 'FAQ', 'url' => route('admin.index', ['tab' => 'pengumuman']), 'icon' => 'help-circle', 'fullOnly' => true],
          ['key' => 'log', 'label' => 'Laporan', 'url' => route('admin.index', ['tab' => 'log']), 'icon' => 'bar-chart', 'fullOnly' => true],
          ['key' => 'pengaturan', 'label' => 'Pengaturan', 'url' => route('admin.index', ['tab' => 'pengaturan']), 'icon' => 'settings', 'fullOnly' => true],
      ];
      $visibleMenu = array_filter($sidebarItems, fn ($item) => $isFullAdmin || !$item['fullOnly']);

      $tabTitles = [
          'dashboard' => 'Dashboard',
          'pendaftar' => 'Pendaftaran',
          'chat' => 'Pelanggan & Chat',
          'website' => 'Konten Website',
          'promo' => 'Promo & Voucher',
          'pengumuman' => 'Pengumuman & FAQ',
          'voucher' => 'Voucher',
          'log' => 'Laporan & Aktivitas',
          'pengaturan' => 'Pengaturan',
          'logo' => 'Pengaturan Logo',
      ];
      $breadcrumbLabel = $tabTitles[$activeTab] ?? 'Dashboard';
      $showRightDetail = ($activeTab === 'dashboard' || $activeTab === 'pendaftar') && $detailReg !== null;
    @endphp

    <div x-data="{ mobileMenu: false, profileOpen: false, mobileDetail: {{ $showRightDetail && request()->filled('detail') ? 'true' : 'false' }} }" class="min-h-screen flex bg-[#F4F7FC] overflow-x-clip">
      {{-- Desktop Left Navy Sidebar --}}
      <aside class="hidden lg:flex lg:flex-col w-60 bg-[#0B192C] text-slate-300 shrink-0 select-none">
        <div class="px-5 py-5 border-b border-white/10">
          <a href="{{ route('admin.index') }}" class="block">
            <img src="{{ asset('images/brand/aryaka-logo-white.png') }}" alt="Aryaka Network" class="h-10 w-auto object-contain mix-blend-screen" />
          </a>
        </div>

        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto thin-scrollbar" aria-label="Menu Admin">
          @foreach($visibleMenu as $item)
            @php $isActive = $activeTab === $item['key']; @endphp
            <a href="{{ $item['url'] }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ $isActive ? 'bg-[#2563EB] text-white shadow-sm' : 'text-slate-300 hover:bg-white/8 hover:text-white' }}">
              @switch($item['icon'])
                @case('home')
                  <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/><path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                  @break
                @case('file-text')
                  <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg>
                  @break
                @case('users')
                  <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                  @break
                @case('box')
                  <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
                  @break
                @case('map-pin')
                  <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
                  @break
                @case('ticket')
                  <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/></svg>
                  @break
                @case('globe')
                  <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>
                  @break
                @case('help-circle')
                  <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/></svg>
                  @break
                @case('bar-chart')
                  <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="20" y2="10"/><line x1="18" x2="18" y1="20" y2="4"/><line x1="6" x2="6" y1="20" y2="16"/></svg>
                  @break
                @default
                  <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
              @endswitch
              <span>{{ $item['label'] }}</span>
            </a>
          @endforeach
        </nav>
      </aside>

      {{-- Mobile Sidebar Drawer --}}
      <div x-show="mobileMenu" x-cloak class="fixed inset-0 z-50 lg:hidden flex">
        <div @click="mobileMenu = false" class="fixed inset-0 bg-navy/60"></div>
        <aside class="relative w-64 max-w-[80vw] bg-[#0B192C] text-slate-300 flex flex-col h-full z-10">
          <div class="px-5 py-4 border-b border-white/10 flex items-center justify-between">
            <img src="{{ asset('images/brand/aryaka-logo-white.png') }}" alt="Aryaka Network" class="h-8 w-auto object-contain mix-blend-screen" />
            <button type="button" @click="mobileMenu = false" class="text-slate-300 hover:text-white p-1 cursor-pointer">✕</button>
          </div>
          <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            @foreach($visibleMenu as $item)
              @php $isActive = $activeTab === $item['key']; @endphp
              <a href="{{ $item['url'] }}" @click="mobileMenu = false"
                 class="block px-3.5 py-2.5 rounded-xl text-sm font-semibold {{ $isActive ? 'bg-[#2563EB] text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                {{ $item['label'] }}
              </a>
            @endforeach
          </nav>
        </aside>
      </div>

      {{-- Center + Right Container --}}
      <div class="flex-1 min-w-0 flex flex-col xl:flex-row">
        {{-- Center Main Column --}}
        <div class="flex-1 min-w-0 flex flex-col">
          {{-- Top Header Dashboard --}}
          <header class="bg-white border-b border-slate-200 px-4 sm:px-6 py-3.5 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
              <button type="button" @click="mobileMenu = true" aria-label="Buka menu" class="lg:hidden h-9 w-9 rounded-lg border border-slate-200 flex items-center justify-center text-navy cursor-pointer shrink-0">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
              </button>
              <div class="min-w-0">
                <p class="text-[11px] font-semibold text-slate-400">Admin / <span class="text-slate-600">{{ $breadcrumbLabel }}</span></p>
                <h1 class="text-lg sm:text-xl font-extrabold text-navy leading-tight truncate">Dashboard Admin</h1>
                <p class="text-xs text-slate-500 hidden sm:block">Kelola pendaftaran dan layanan Aryaka Network</p>
              </div>
            </div>

            <div class="flex items-center gap-3 shrink-0">
              {{-- Notification Bell --}}
              <a href="{{ route('admin.index', ['tab' => 'pendaftar']) }}" aria-label="Notifikasi pendaftaran"
                 class="relative h-9 w-9 rounded-xl border border-slate-200 hover:bg-slate-50 flex items-center justify-center text-slate-600 transition">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                @if($newRegCount > 0)
                  <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-red-500"></span>
                @endif
              </a>

              {{-- Admin Profile Dropdown --}}
              <div class="relative" @click.outside="profileOpen = false">
                <button type="button" @click="profileOpen = !profileOpen" class="flex items-center gap-2.5 pl-2 pr-2.5 py-1.5 rounded-xl border border-slate-200 hover:bg-slate-50 transition cursor-pointer">
                  <span class="w-8 h-8 rounded-full bg-slate-100 text-navy flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                  </span>
                  <div class="text-left hidden sm:block">
                    <p class="text-xs font-bold text-navy leading-tight">{{ auth()->user()->nama ?: 'Admin' }}</p>
                    <p class="text-[11px] text-slate-500 leading-tight">{{ auth()->user()->peran ?: 'Administrator' }}</p>
                  </div>
                  <svg class="w-4 h-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                </button>

                <div x-show="profileOpen" x-cloak x-transition class="absolute right-0 top-full mt-2 w-48 rounded-xl border border-slate-200 bg-white p-1.5 shadow-lg z-30 text-xs font-semibold">
                  <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-navy hover:bg-slate-100">Lihat Beranda</a>
                  @if($isFullAdmin)
                    <a href="{{ route('admin.index', ['tab' => 'logo']) }}" class="block px-3 py-2 rounded-lg text-navy hover:bg-slate-100">Pengaturan Logo</a>
                    <a href="{{ route('admin.index', ['tab' => 'promo']) }}" class="block px-3 py-2 rounded-lg text-navy hover:bg-slate-100">Promo &amp; Pengumuman</a>
                  @endif
                  <hr class="my-1 border-slate-100" />
                  <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-red-600 hover:bg-red-50 cursor-pointer">Logout</button>
                  </form>
                </div>
              </div>
            </div>
          </header>

          {{-- Main Body --}}
          <main class="flex-1 p-4 sm:p-6 space-y-5">
            @if(session('admin_alert'))
              <div x-data="{ show: true }" x-show="show" class="p-3.5 rounded-xl bg-blue-50 border border-blue-200 text-navy flex items-center justify-between gap-3 text-xs sm:text-sm">
                <span class="font-bold">{{ session('admin_alert') }}</span>
                <button type="button" @click="show = false" class="text-xs font-bold text-[#2563EB] hover:underline cursor-pointer">Tutup</button>
              </div>
            @endif

            @if($errors->any())
              <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
                @foreach($errors->all() as $err)
                  <p class="font-bold">• {{ $err }}</p>
                @endforeach
              </div>
            @endif

            @include('admin.tabs.' . $activeTab)
          </main>
        </div>

        {{-- Right Detail Panel (Desktop Sticky Column) --}}
        @if($showRightDetail)
          <aside class="hidden xl:block w-[340px] bg-white border-l border-slate-200 shrink-0">
            @include('admin.partials.detail-panel', ['reg' => $detailReg, 'activeTab' => $activeTab, 'isFullAdmin' => $isFullAdmin])
          </aside>

          {{-- Mobile/Tablet Detail Drawer --}}
          <div x-show="mobileDetail" x-cloak class="fixed inset-0 z-50 xl:hidden flex justify-end">
            <div @click="mobileDetail = false" class="fixed inset-0 bg-navy/50"></div>
            <aside class="relative w-full max-w-md bg-white h-full overflow-y-auto z-10 shadow-2xl">
              @include('admin.partials.detail-panel', ['reg' => $detailReg, 'activeTab' => $activeTab, 'isFullAdmin' => $isFullAdmin, 'isMobileDrawer' => true])
            </aside>
          </div>
        @endif
      </div>
    </div>
  </body>
</html>
