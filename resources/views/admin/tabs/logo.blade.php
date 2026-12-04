<div class="bg-white dark:bg-navy border border-slate-200 dark:border-slate-700 rounded-2xl p-5 sm:p-6 shadow-sm space-y-5 max-w-2xl">
    <div>
        <h2 class="text-lg font-extrabold text-navy dark:text-white">Pengaturan Logo / Upload Logo</h2>
        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 mt-0.5">
            Format PNG atau JPG, ukuran maksimal 2 MB. Logo akan tampil di Header pada semua halaman.
        </p>
    </div>

    <div class="p-4 rounded-2xl bg-slate-50 dark:bg-navy-dark border border-slate-200 dark:border-slate-700 flex items-center gap-4">
        <div class="space-y-1">
            <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase">Preview Logo Aktif</p>
            <div class="w-32 max-w-full rounded-lg border border-slate-300 bg-white p-1">
                <img src="{{ $brandLogoUrl }}" alt="Preview Logo" width="1600" height="533" class="aspect-[1600/533] w-full object-contain" />
            </div>
        </div>
        <div class="text-xs text-slate-600 dark:text-slate-300 space-y-1">
            <p class="font-bold text-navy dark:text-white">ARYAKA NETWORK</p>
            <p>PT ARYAKA LINTAS MEDIA</p>
            <p class="text-slate-500 dark:text-slate-400">
                {{ $hasCustomLogo ? 'Logo kustom aktif' : 'Menggunakan logo default' }}
            </p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.logo.upload') }}" enctype="multipart/form-data" class="space-y-3">
        @csrf
        <input type="file" name="logo" accept="image/png,image/jpeg,image/jpg" required
               class="block w-full text-xs sm:text-sm text-slate-700 dark:text-slate-200 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-navy file:text-white hover:file:bg-navy-soft cursor-pointer" />
        <div class="flex flex-wrap gap-2.5">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-brand-blue hover:bg-brand-blue-dark text-white text-xs sm:text-sm font-bold transition cursor-pointer">
                Simpan Logo
            </button>
        </div>
    </form>

    <form method="POST" action="{{ route('admin.logo.reset') }}">
        @csrf
        @method('DELETE')
        <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl border border-red-200 dark:border-red-800 text-red-600 dark:text-red-400 bg-white dark:bg-navy hover:bg-red-50 text-xs sm:text-sm font-bold transition cursor-pointer">
            <span>Hapus Logo / Kembali ke Default</span>
        </button>
    </form>
</div>
