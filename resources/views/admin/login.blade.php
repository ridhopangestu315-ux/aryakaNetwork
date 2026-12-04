@extends('layouts.admin')

@section('title', 'Login Admin — aryaka network')

@section('content')
<section class="py-14 sm:py-20 px-4 sm:px-6 bg-slate-50 dark:bg-navy-dark min-h-[75vh] flex items-center">
    <div class="w-full max-w-md mx-auto bg-white dark:bg-navy border border-slate-200 dark:border-slate-700 rounded-2xl p-6 sm:p-8 shadow-sm">
        <div class="mb-5">
            <a href="{{ route('home') }}"
               class="inline-flex items-center gap-1.5 text-xs font-bold text-navy dark:text-slate-200 hover:text-brand-blue dark:hover:text-blue-400 transition">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
                <span>Kembali ke Beranda</span>
            </a>
        </div>

        <div class="text-center mb-6">
            <div class="w-12 h-12 rounded-2xl bg-navy dark:bg-brand-blue text-white mx-auto flex items-center justify-center mb-3">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>
            </div>
            <h1 class="text-2xl font-extrabold text-navy dark:text-white">Login Admin aryaka network</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                PT ARYAKA LINTAS MEDIA • Panel Pengelolaan
            </p>
        </div>

        @if(session('status'))
            <div class="mb-4 p-3 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-700 text-xs font-bold text-emerald-700 dark:text-emerald-300">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
            @csrf
            <div>
                <label for="adminUserInput" class="block text-xs font-bold text-navy dark:text-slate-200 mb-1">
                    Email / Username Admin
                </label>
                <input
                    type="text"
                    id="adminUserInput"
                    name="login"
                    required
                    autofocus
                    value="{{ old('login') }}"
                    placeholder="Email atau Username"
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-sm text-navy dark:text-slate-100 focus:outline-none focus:border-brand-blue focus:ring-2 focus:ring-blue-100"
                />
            </div>

            <div>
                <label for="adminPassInput" class="block text-xs font-bold text-navy dark:text-slate-200 mb-1">
                    Password
                </label>
                <input
                    type="password"
                    id="adminPassInput"
                    name="password"
                    required
                    placeholder="Password"
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-sm text-navy dark:text-slate-100 focus:outline-none focus:border-brand-blue focus:ring-2 focus:ring-blue-100"
                />
            </div>

            @if($errors->any())
                <p class="text-xs font-bold text-red-600 dark:text-red-400">{{ $errors->first() }}</p>
            @endif

            <button
                type="submit"
                class="w-full bg-navy hover:bg-navy-soft dark:bg-brand-blue dark:hover:bg-brand-blue-dark text-white font-bold py-3 rounded-xl transition text-sm cursor-pointer"
            >
                Masuk Dashboard
            </button>
        </form>
    </div>
</section>
@endsection
