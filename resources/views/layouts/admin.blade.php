<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="robots" content="noindex, nofollow" />
    <title>@yield('title', 'Admin Panel — aryaka network')</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}" />
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}" />
    <link rel="icon" type="image/svg+xml" sizes="any" href="{{ asset('favicon.svg') }}?v=2" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    {{-- Anti-FOUC theme initializer --}}
    <script>
      (function () {
        try {
          var saved = localStorage.getItem('aryaka_theme');
          if (saved === 'dark') {
            document.documentElement.classList.add('dark');
          } else {
            document.documentElement.classList.remove('dark');
          }
        } catch (e) {}
      })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
  </head>
  <body class="bg-slate-50 text-navy dark:bg-navy-dark dark:text-slate-100 antialiased">
    <div class="min-h-screen flex flex-col bg-slate-50 text-navy dark:bg-navy-dark dark:text-slate-100 overflow-x-clip">
      <x-navbar />
      <div class="flex-1">
        @yield('content')
      </div>
      <x-footer />
    </div>
    @stack('scripts')
  </body>
</html>
