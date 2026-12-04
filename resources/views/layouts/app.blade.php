<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="description" content="@yield('meta_description', 'aryaka network — layanan internet fiber cepat, stabil, dan terjangkau dari PT Aryaka Lintas Media.')" />
    <title>@yield('title', 'aryaka network — PT ARYAKA LINTAS MEDIA')</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}" />
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}" />
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}" />
    <link rel="icon" type="image/svg+xml" sizes="any" href="{{ asset('favicon.svg') }}?v=2" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}" />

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
  <body class="bg-white text-navy dark:bg-navy-dark dark:text-slate-100 antialiased">
    <div class="min-h-screen flex flex-col bg-white text-navy dark:bg-navy-dark dark:text-slate-100 overflow-x-clip">
      <x-navbar />
      <div class="flex-1">
        @yield('content')
      </div>
      <x-footer />
    </div>
    @stack('scripts')
  </body>
</html>
