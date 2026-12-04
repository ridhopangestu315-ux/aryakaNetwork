@php $rTab = $returnTab ?? 'voucher'; @endphp
<div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-4">
 <h2 class="text-lg font-extrabold text-navy ">Kelola Kode Voucher</h2>
 <form method="POST" action="{{ route('admin.vouchers.store') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5">
 @csrf
 <input type="hidden" name="return_tab" value="{{ $rTab }}" />
 <input type="text" name="code" required placeholder="Kode (contoh: MERDEKA50)" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm uppercase text-navy " />
 <input type="text" name="discount" required placeholder="Diskon (contoh: Diskon Rp 50 Ribu)" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm text-navy " />
 <input type="text" name="expiry" placeholder="dd/mm/yyyy (contoh: 31/12/2026)" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm text-navy " />
 <select name="status" class="px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm font-bold text-navy ">
 <option value="aktif">Aktif</option>
 <option value="nonaktif">Nonaktif</option>
 </select>
 <button type="submit" class="bg-brand-blue hover:bg-brand-blue-dark text-white text-xs sm:text-sm font-bold px-4 py-2 rounded-xl cursor-pointer">
 + Buat Voucher
 </button>
 </form>

 <div class="space-y-2">
 @forelse($vouchers as $v)
 <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 flex flex-wrap items-center justify-between gap-2 text-xs sm:text-sm">
 <div>
 <span class="font-extrabold text-brand-blue ">{{ $v->kode_voucher }}</span>
 <span class="text-navy font-semibold ml-2">{{ $v->deskripsi }}</span>
 <span class="text-xs text-slate-500 ml-2">Berlaku s/d: {{ $v->berlaku_label ?: '-' }}</span>
 </div>
 <div class="flex items-center gap-2">
 <form method="POST" action="{{ route('admin.vouchers.toggle', $v) }}">
 @csrf
 @method('PATCH')
 <input type="hidden" name="return_tab" value="{{ $rTab }}" />
 <button type="submit" class="px-2.5 py-1 rounded-lg border border-slate-300 bg-white text-navy text-xs font-bold cursor-pointer">
 {{ $v->status_label === 'aktif' ? 'Aktif' : 'Nonaktif' }}
 </button>
 </form>
 <form method="POST" action="{{ route('admin.vouchers.destroy', $v) }}">
 @csrf
 @method('DELETE')
 <input type="hidden" name="return_tab" value="{{ $rTab }}" />
 <button type="submit" class="px-2.5 py-1 rounded-lg border border-red-200 text-red-600 text-xs font-bold cursor-pointer">
 Hapus
 </button>
 </form>
 </div>
 </div>
 @empty
 <p class="text-xs text-slate-500 ">Belum ada kode voucher.</p>
 @endforelse
 </div>
</div>
