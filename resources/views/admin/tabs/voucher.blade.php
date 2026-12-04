@php $rTab = $returnTab ?? 'voucher'; @endphp
<div class="bg-white dark:bg-navy border border-slate-200 dark:border-slate-700 rounded-2xl p-5 sm:p-6 shadow-sm space-y-4">
    <h2 class="text-lg font-extrabold text-navy dark:text-white">Kelola Kode Voucher</h2>
    <form method="POST" action="{{ route('admin.vouchers.store') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5">
        @csrf
        <input type="hidden" name="return_tab" value="{{ $rTab }}" />
        <input type="text" name="code" required placeholder="Kode (contoh: MERDEKA50)" class="px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-xs sm:text-sm uppercase text-navy dark:text-slate-100" />
        <input type="text" name="discount" required placeholder="Diskon (contoh: Diskon Rp 50 Ribu)" class="px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-xs sm:text-sm text-navy dark:text-slate-100" />
        <input type="text" name="expiry" placeholder="dd/mm/yyyy (contoh: 31/12/2026)" class="px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-xs sm:text-sm text-navy dark:text-slate-100" />
        <select name="status" class="px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-xs sm:text-sm font-bold text-navy dark:text-slate-100">
            <option value="aktif">Aktif</option>
            <option value="nonaktif">Nonaktif</option>
        </select>
        <button type="submit" class="bg-brand-blue hover:bg-brand-blue-dark text-white text-xs sm:text-sm font-bold px-4 py-2 rounded-xl cursor-pointer">
            + Buat Voucher
        </button>
    </form>

    <div class="space-y-2">
        @forelse($vouchers as $v)
            <div class="p-3 rounded-xl bg-slate-50 dark:bg-navy-dark border border-slate-200 dark:border-slate-700 flex flex-wrap items-center justify-between gap-2 text-xs sm:text-sm">
                <div>
                    <span class="font-extrabold text-brand-blue dark:text-blue-400">{{ $v->code }}</span>
                    <span class="text-navy dark:text-white font-semibold ml-2">{{ $v->discount }}</span>
                    <span class="text-xs text-slate-500 dark:text-slate-400 ml-2">Berlaku s/d: {{ $v->expiry ?: '-' }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <form method="POST" action="{{ route('admin.vouchers.toggle', $v) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="return_tab" value="{{ $rTab }}" />
                        <button type="submit" class="px-2.5 py-1 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy text-navy dark:text-slate-100 text-xs font-bold cursor-pointer">
                            {{ $v->status === 'aktif' ? 'Aktif' : 'Nonaktif' }}
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.vouchers.destroy', $v) }}">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="return_tab" value="{{ $rTab }}" />
                        <button type="submit" class="px-2.5 py-1 rounded-lg border border-red-200 dark:border-red-800 text-red-600 dark:text-red-400 text-xs font-bold cursor-pointer">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-xs text-slate-500 dark:text-slate-400">Belum ada kode voucher.</p>
        @endforelse
    </div>
</div>
