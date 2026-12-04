<div class="bg-white dark:bg-navy border border-slate-200 dark:border-slate-700 rounded-2xl p-5 sm:p-6 shadow-sm space-y-4">
    <div class="flex items-center justify-between gap-2 flex-wrap">
        <h2 class="text-lg font-extrabold text-navy dark:text-white">Riwayat / Log Aktivitas Admin</h2>
        <form method="POST" action="{{ route('admin.logs.clear') }}" onsubmit="return confirm('Bersihkan seluruh log aktivitas?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-3.5 py-2 rounded-xl border border-red-200 dark:border-red-800 text-red-600 dark:text-red-400 text-xs font-bold hover:bg-red-50 transition cursor-pointer">
                Bersihkan Log
            </button>
        </form>
    </div>
    <div class="space-y-2.5">
        @forelse($activityLogs as $l)
            <div class="p-3 rounded-xl bg-slate-50 dark:bg-navy-dark border border-slate-200 dark:border-slate-700 text-xs sm:text-sm flex flex-wrap items-center justify-between gap-2">
                <span class="text-navy dark:text-slate-100 font-medium">{{ $l->action }}</span>
                <span class="text-[11px] font-bold text-slate-500 dark:text-slate-400">Oleh: {{ $l->actor ?: 'Admin' }}</span>
            </div>
        @empty
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400">Belum ada log aktivitas tercatat.</p>
        @endforelse
    </div>
</div>
