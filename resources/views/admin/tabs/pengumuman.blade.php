<form method="POST" action="{{ route('admin.website.pengumuman') }}" class="bg-white dark:bg-navy border border-slate-200 dark:border-slate-700 rounded-2xl p-5 sm:p-6 shadow-sm space-y-3 max-w-2xl">
    @csrf
    @method('PUT')
    <input type="hidden" name="return_tab" value="pengumuman" />
    <h2 class="text-lg font-extrabold text-navy dark:text-white">Pengumuman</h2>
    <div>
        <label class="block text-xs font-bold text-navy dark:text-slate-200 mb-1">Judul Pengumuman</label>
        <input type="text" name="judul" value="{{ $siteConfig['pengumuman']['judul'] ?? '' }}" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-sm text-navy dark:text-slate-100" />
    </div>
    <div>
        <label class="block text-xs font-bold text-navy dark:text-slate-200 mb-1">Isi Pengumuman</label>
        <textarea name="isi" rows="3" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-sm text-navy dark:text-slate-100">{{ $siteConfig['pengumuman']['isi'] ?? '' }}</textarea>
    </div>
    <div>
        <label class="block text-xs font-bold text-navy dark:text-slate-200 mb-1">Status Pengumuman</label>
        <select name="status" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-xs sm:text-sm font-bold text-navy dark:text-slate-100">
            <option value="aktif" @selected(($siteConfig['pengumuman']['status'] ?? '') === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(($siteConfig['pengumuman']['status'] ?? '') === 'nonaktif')>Nonaktif</option>
        </select>
    </div>
    <button type="submit" class="bg-brand-blue hover:bg-brand-blue-dark text-white text-xs sm:text-sm font-bold px-5 py-2.5 rounded-xl cursor-pointer">
        Simpan Pengumuman
    </button>
</form>
