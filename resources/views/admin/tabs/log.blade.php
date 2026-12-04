<div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-4">
 <div class="flex items-center justify-between gap-2 flex-wrap">
 <h2 class="text-lg font-extrabold text-navy ">Riwayat / Log Aktivitas Admin</h2>
 <form method="POST" action="{{ route('admin.logs.clear') }}" onsubmit="return confirm('Bersihkan seluruh log aktivitas?')">
 @csrf
 @method('DELETE')
 <button type="submit" class="px-3.5 py-2 rounded-xl border border-red-200 text-red-600 text-xs font-bold hover:bg-red-50 transition cursor-pointer">
 Bersihkan Log
 </button>
 </form>
 </div>
 <div class="space-y-2.5">
 @forelse($activityLogs as $l)
 <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm flex flex-wrap items-center justify-between gap-2">
 <span class="text-navy font-medium">{{ $l->deskripsi_aktivitas }}</span>
 <span class="text-[11px] font-bold text-slate-500 ">Oleh: {{ $l->pelaku ?: 'Admin' }}</span>
 </div>
 @empty
 <p class="text-xs sm:text-sm text-slate-500 ">Belum ada log aktivitas tercatat.</p>
 @endforelse
 </div>
</div>
