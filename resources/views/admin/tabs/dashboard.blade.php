<div class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-navy border border-slate-200 dark:border-slate-700 rounded-2xl p-5 shadow-sm">
            <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase">Pendaftar Hari Ini</p>
            <p class="text-3xl font-extrabold text-brand-blue dark:text-blue-400 mt-1">{{ $todayCount }}</p>
        </div>
        <div class="bg-white dark:bg-navy border border-slate-200 dark:border-slate-700 rounded-2xl p-5 shadow-sm">
            <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase">Pendaftar Bulan Ini</p>
            <p class="text-3xl font-extrabold text-navy dark:text-white mt-1">{{ $monthCount }}</p>
        </div>
        <div class="bg-white dark:bg-navy border border-slate-200 dark:border-slate-700 rounded-2xl p-5 shadow-sm">
            <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase">Paket Paling Banyak Dipilih</p>
            <p class="text-sm font-extrabold text-navy dark:text-white mt-2">{{ $topPaket }}</p>
        </div>
        <div class="bg-white dark:bg-navy border border-slate-200 dark:border-slate-700 rounded-2xl p-5 shadow-sm">
            <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase">Area Paling Banyak Daftar</p>
            <p class="text-sm font-extrabold text-navy dark:text-white mt-2">{{ $topArea }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-navy border border-slate-200 dark:border-slate-700 rounded-2xl p-6 shadow-sm space-y-4">
            <div class="flex items-center justify-between gap-2 flex-wrap">
                <h2 class="text-base sm:text-lg font-extrabold text-navy dark:text-white">Grafik Pendaftar</h2>
                <div class="flex gap-1.5">
                    <a href="{{ route('admin.index', ['tab' => 'dashboard', 'period' => 'minggu']) }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-bold {{ $chartPeriod === 'minggu' ? 'bg-brand-blue text-white' : 'border border-slate-300 dark:border-slate-700 bg-white dark:bg-navy-dark text-navy dark:text-slate-200' }}">
                        Per Minggu
                    </a>
                    <a href="{{ route('admin.index', ['tab' => 'dashboard', 'period' => 'bulan']) }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-bold {{ $chartPeriod === 'bulan' ? 'bg-brand-blue text-white' : 'border border-slate-300 dark:border-slate-700 bg-white dark:bg-navy-dark text-navy dark:text-slate-200' }}">
                        Per Bulan
                    </a>
                </div>
            </div>
            <div class="space-y-3 pt-1">
                @foreach($periodBuckets as $idx => $lbl)
                    @php $pct = round(($periodCounts[$idx] / $maxPeriodCount) * 100); @endphp
                    <div class="space-y-1">
                        <div class="flex justify-between text-xs font-bold text-navy dark:text-slate-200">
                            <span>{{ $lbl }}</span>
                            <span>{{ $periodCounts[$idx] }} pendaftar</span>
                        </div>
                        <div class="w-full h-2.5 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                            <div class="h-full bg-brand-blue rounded-full transition-all duration-300" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white dark:bg-navy border border-slate-200 dark:border-slate-700 rounded-2xl p-6 shadow-sm space-y-4">
            <h2 class="text-base sm:text-lg font-extrabold text-navy dark:text-white">Grafik Paket Paling Laris</h2>
            <div class="space-y-3 pt-1">
                @foreach($paketChartItems as $item)
                    @php $pct = round(($item['count'] / $maxPaketCount) * 100); @endphp
                    <div class="space-y-1">
                        <div class="flex justify-between text-xs font-bold text-navy dark:text-slate-200">
                            <span>{{ $item['label'] }}</span>
                            <span>{{ $item['count'] }} pendaftar</span>
                        </div>
                        <div class="w-full h-2.5 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                            <div class="h-full bg-navy dark:bg-blue-400 rounded-full transition-all duration-300" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
