<div class="space-y-6">
 <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
 <form method="POST" action="{{ route('admin.account.primary') }}" x-data="{ showOld: false, showNew: false, showConfirm: false }"
 class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-4">
 @csrf
 @method('PUT')
 <h2 class="text-lg font-extrabold text-navy ">Ganti Password &amp; Akun Admin Utama</h2>
 <div>
 <label class="block text-xs font-bold text-navy mb-1">Email / Username Login</label>
 <input type="text" name="email" value="{{ auth()->user()->email }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-navy " />
 </div>
 <div>
 <label class="block text-xs font-bold text-navy mb-1">Password Lama</label>
 <div class="relative flex items-center">
 <input :type="showOld ? 'text' : 'password'" name="old_password" placeholder="Masukkan password lama" class="w-full px-4 py-2.5 pr-12 rounded-xl border border-slate-300 bg-white text-sm text-navy " />
 <button type="button" @click="showOld = !showOld" class="absolute right-3 text-xs font-bold text-slate-500 hover:text-navy cursor-pointer" x-text="showOld ? 'Sembunyi' : 'Lihat'"></button>
 </div>
 </div>
 <div>
 <label class="block text-xs font-bold text-navy mb-1">Password Baru</label>
 <div class="relative flex items-center">
 <input :type="showNew ? 'text' : 'password'" name="new_password" placeholder="Masukkan password baru (min 6 karakter)" class="w-full px-4 py-2.5 pr-12 rounded-xl border border-slate-300 bg-white text-sm text-navy " />
 <button type="button" @click="showNew = !showNew" class="absolute right-3 text-xs font-bold text-slate-500 hover:text-navy cursor-pointer" x-text="showNew ? 'Sembunyi' : 'Lihat'"></button>
 </div>
 </div>
 <div>
 <label class="block text-xs font-bold text-navy mb-1">Konfirmasi Password Baru</label>
 <div class="relative flex items-center">
 <input :type="showConfirm ? 'text' : 'password'" name="new_password_confirmation" placeholder="Ulangi password baru" class="w-full px-4 py-2.5 pr-12 rounded-xl border border-slate-300 bg-white text-sm text-navy " />
 <button type="button" @click="showConfirm = !showConfirm" class="absolute right-3 text-xs font-bold text-slate-500 hover:text-navy cursor-pointer" x-text="showConfirm ? 'Sembunyi' : 'Lihat'"></button>
 </div>
 </div>
 <button type="submit" class="bg-brand-blue hover:bg-brand-blue-dark text-white text-xs sm:text-sm font-bold px-5 py-2.5 rounded-xl transition cursor-pointer">
 Simpan Password &amp; Akun
 </button>
 </form>

 <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-4">
 <h2 class="text-lg font-extrabold text-navy ">Kelola Admin Baru / Staff Baru</h2>
 <form method="POST" action="{{ route('admin.account.staff.store') }}" class="space-y-3">
 @csrf
 <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
 <input type="email" name="email" required placeholder="Email Staff" class="px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm text-navy " />
 <input type="password" name="password" required minlength="6" placeholder="Password Staff" class="px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm text-navy " />
 <select name="role" class="px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm font-bold text-navy ">
 <option value="Admin Penuh">Admin Penuh</option>
 <option value="Hanya Lihat Pendaftar">Hanya Lihat Pendaftar</option>
 </select>
 </div>
 <button type="submit" class="bg-brand-blue hover:bg-brand-blue-dark text-white text-xs sm:text-sm font-bold px-4 py-2 rounded-xl cursor-pointer">
 + Tambah Admin / Staff
 </button>
 </form>
 <div class="space-y-2 pt-1">
 @forelse($staffAccounts as $st)
 <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-2 text-xs">
 <div>
 <span class="font-bold text-navy ">{{ $st->email }}</span>
 <span class="ml-2 px-2 py-0.5 rounded bg-blue-100 text-brand-blue font-bold">{{ $st->peran }}</span>
 </div>
 <form method="POST" action="{{ route('admin.account.staff.destroy', $st) }}">
 @csrf
 @method('DELETE')
 <button type="submit" class="text-red-600 font-bold cursor-pointer">Hapus</button>
 </form>
 </div>
 @empty
 <p class="text-xs text-slate-500 ">Belum ada admin/staff tambahan.</p>
 @endforelse
 </div>
 </div>
 </div>

 <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-3">
 <h2 class="text-lg font-extrabold text-navy ">Backup Data Pendaftar &amp; Pengaturan Website</h2>
 <p class="text-xs sm:text-sm text-slate-600 ">
 Unduh cadangan data pendaftar, chat pelanggan, voucher, dan seluruh pengaturan website dalam format JSON.
 </p>
 <a href="{{ route('admin.backup') }}"
 class="inline-flex items-center gap-2 bg-navy hover:bg-navy-soft text-white text-xs sm:text-sm font-bold px-5 py-2.5 rounded-xl">
 <span>Download Backup Data Pendaftar &amp; Pengaturan Website</span>
 </a>
 </div>
</div>
