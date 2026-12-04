<div class="space-y-6">
 <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
 <form method="POST" action="{{ route('admin.website.promo') }}" class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-3">
 @csrf
 @method('PUT')
 <h2 class="text-lg font-extrabold text-navy ">Edit Promo Beranda</h2>
 <div>
 <label class="block text-xs font-bold text-navy mb-1">Judul Promo</label>
 <input type="text" name="judul" value="{{ $siteConfig['promo']['judul'] ?? '' }}" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm text-navy " />
 </div>
 <div>
 <label class="block text-xs font-bold text-navy mb-1">Isi Promo</label>
 <textarea name="isi" rows="2" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm text-navy ">{{ $siteConfig['promo']['isi'] ?? '' }}</textarea>
 </div>
 <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
 <div>
 <label class="block text-xs font-bold text-navy mb-1">Tanggal Mulai</label>
 <input type="date" name="mulai" value="{{ $siteConfig['promo']['mulai'] ?? '' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm text-navy " />
 </div>
 <div>
 <label class="block text-xs font-bold text-navy mb-1">Tanggal Berakhir</label>
 <input type="date" name="akhir" value="{{ $siteConfig['promo']['akhir'] ?? '' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm text-navy " />
 </div>
 </div>
 <div>
 <label class="block text-xs font-bold text-navy mb-1">Status Promo</label>
 <select name="status" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm font-bold text-navy ">
 <option value="aktif" @selected(($siteConfig['promo']['status'] ?? '') === 'aktif')>Aktif</option>
 <option value="nonaktif" @selected(($siteConfig['promo']['status'] ?? '') === 'nonaktif')>Nonaktif</option>
 </select>
 </div>
 <button type="submit" class="bg-brand-blue hover:bg-brand-blue-dark text-white text-xs sm:text-sm font-bold px-5 py-2.5 rounded-xl cursor-pointer">
 Simpan Promo Beranda
 </button>
 </form>

 <form method="POST" action="{{ route('admin.website.pengumuman') }}" class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-3">
 @csrf
 @method('PUT')
 <input type="hidden" name="return_tab" value="promo" />
 <h2 class="text-lg font-extrabold text-navy ">Edit Pengumuman</h2>
 <div>
 <label class="block text-xs font-bold text-navy mb-1">Judul Pengumuman</label>
 <input type="text" name="judul" value="{{ $siteConfig['pengumuman']['judul'] ?? '' }}" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm text-navy " />
 </div>
 <div>
 <label class="block text-xs font-bold text-navy mb-1">Isi Pengumuman</label>
 <textarea name="isi" rows="3" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm text-navy ">{{ $siteConfig['pengumuman']['isi'] ?? '' }}</textarea>
 </div>
 <div>
 <label class="block text-xs font-bold text-navy mb-1">Status Pengumuman</label>
 <select name="status" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm font-bold text-navy ">
 <option value="aktif" @selected(($siteConfig['pengumuman']['status'] ?? '') === 'aktif')>Aktif</option>
 <option value="nonaktif" @selected(($siteConfig['pengumuman']['status'] ?? '') === 'nonaktif')>Nonaktif</option>
 </select>
 </div>
 <button type="submit" class="bg-brand-blue hover:bg-brand-blue-dark text-white text-xs sm:text-sm font-bold px-5 py-2.5 rounded-xl cursor-pointer">
 Simpan Pengumuman
 </button>
 </form>
 </div>

 @include('admin.tabs.voucher', ['returnTab' => 'promo'])
</div>
