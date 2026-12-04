<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ChatLog;
use App\Models\Registration;
use App\Models\User;
use App\Models\Voucher;
use App\Services\ActivityLogger;
use App\Services\SiteConfigService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct(private readonly SiteConfigService $siteConfig)
    {
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $isFullAdmin = $user->isFullAdmin();

        $allowedTabs = $isFullAdmin
            ? ['dashboard', 'pendaftar', 'chat', 'website', 'promo', 'pengumuman', 'voucher', 'log', 'pengaturan', 'logo']
            : ['dashboard', 'pendaftar'];

        $activeTab = (string) $request->query('tab', 'dashboard');
        if (! in_array($activeTab, $allowedTabs, true)) {
            $activeTab = 'dashboard';
        }

        $chartPeriod = $request->query('period', 'minggu') === 'bulan' ? 'bulan' : 'minggu';
        $search = trim((string) $request->query('search', ''));
        $statusFilter = (string) $request->query('status', 'ALL');

        $allRegs = Registration::latest('registered_at')->latest('id')->get();
        $now = now('Asia/Jakarta');
        $todayKey = $now->format('Y-m-d');
        $monthKey = $now->format('Y-m');

        $todayCount = $allRegs->filter(fn ($r) => optional($r->registered_at ?? $r->created_at)->timezone('Asia/Jakarta')->format('Y-m-d') === $todayKey)->count();
        $monthCount = $allRegs->filter(fn ($r) => optional($r->registered_at ?? $r->created_at)->timezone('Asia/Jakarta')->format('Y-m') === $monthKey)->count();

        $paketCounts = $allRegs->groupBy('paket')->map->count()->sortDesc();
        $areaCounts = $allRegs->groupBy('area')->map->count()->sortDesc();
        $topPaket = $paketCounts->count() ? ($paketCounts->keys()->first() . ' (' . $paketCounts->first() . ')') : '-';
        $topArea = $areaCounts->count() ? ($areaCounts->keys()->first() . ' (' . $areaCounts->first() . ')') : '-';

        $newRegCount = $allRegs->where('status', 'Baru')->count();
        $unreadChatCount = ChatLog::where('replied', false)->count();

        // Chart data
        $periodBuckets = $chartPeriod === 'bulan'
            ? ['Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des']
            : ['Mg 1', 'Mg 2', 'Mg 3', 'Mg 4'];

        $periodCounts = [];
        foreach ($periodBuckets as $idx => $lbl) {
            if ($chartPeriod === 'bulan') {
                $targetMonth = $idx + 7; // July = 7 ... Dec = 12
                $periodCounts[] = $allRegs->filter(function ($r) use ($targetMonth) {
                    $d = Carbon::parse($r->registered_at ?? $r->created_at)->timezone('Asia/Jakarta');
                    return $d->month === $targetMonth;
                })->count();
            } else {
                $periodCounts[] = $allRegs->filter(function ($r) use ($idx) {
                    $d = Carbon::parse($r->registered_at ?? $r->created_at)->timezone('Asia/Jakarta');
                    return min(3, (int) floor(($d->day - 1) / 7)) === $idx;
                })->count();
            }
        }
        $maxPeriodCount = max(1, ...$periodCounts);

        $pakets = $this->siteConfig->getPackages();
        $paketChartItems = $pakets->map(function ($pk) use ($allRegs) {
            $count = $allRegs->filter(fn ($r) => $r->paket === $pk->form_value || str_contains((string) $r->paket, $pk->name))->count();
            return ['label' => $pk->name, 'count' => $count];
        })->all();
        $maxPaketCount = max(1, ...array_map(fn ($x) => $x['count'], $paketChartItems ?: [['count' => 1]]));

        // Filtered & paginated registrations
        $regsQuery = Registration::query()->latest('registered_at')->latest('id');
        if ($statusFilter !== '' && $statusFilter !== 'ALL') {
            $regsQuery->where('status', $statusFilter);
        }
        if ($search !== '') {
            $regsQuery->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('hp', 'like', "%{$search}%")
                  ->orWhere('area', 'like', "%{$search}%")
                  ->orWhere('paket', 'like', "%{$search}%");
            });
        }
        $registrations = $regsQuery->paginate(10)->withQueryString();

        $detailReg = $request->filled('detail') ? Registration::find($request->query('detail')) : null;
        $editingReg = $request->filled('edit') ? Registration::find($request->query('edit')) : null;

        return view('admin.dashboard', [
            'activeTab' => $activeTab,
            'isFullAdmin' => $isFullAdmin,
            'chartPeriod' => $chartPeriod,
            'search' => $search,
            'statusFilter' => $statusFilter,
            'todayCount' => $todayCount,
            'monthCount' => $monthCount,
            'topPaket' => $topPaket,
            'topArea' => $topArea,
            'newRegCount' => $newRegCount,
            'unreadChatCount' => $unreadChatCount,
            'periodBuckets' => $periodBuckets,
            'periodCounts' => $periodCounts,
            'maxPeriodCount' => $maxPeriodCount,
            'paketChartItems' => $paketChartItems,
            'maxPaketCount' => $maxPaketCount,
            'registrations' => $registrations,
            'detailReg' => $detailReg,
            'editingReg' => $editingReg,
            'chatLogs' => ChatLog::latest('id')->get(),
            'services' => $this->siteConfig->getServices(),
            'pakets' => $pakets,
            'areas' => $this->siteConfig->getAreas(),
            'portfolios' => $this->siteConfig->getPortfolios(),
            'aiSettings' => $this->siteConfig->getAiSettings(),
            'vouchers' => Voucher::latest('id')->get(),
            'activityLogs' => ActivityLog::latest('id')->limit(100)->get(),
            'staffAccounts' => User::where('is_primary_admin', false)->latest('id')->get(),
            'hasCustomLogo' => (bool) $this->siteConfig->getBrandLogoPath(),
        ]);
    }

    public function backup()
    {
        $payload = [
            'exportedAt' => now()->toIso8601String(),
            'registrations' => Registration::latest('id')->get()->toArray(),
            'chatLogs' => ChatLog::latest('id')->get()->toArray(),
            'siteConfig' => $this->siteConfig->getSiteConfig(),
            'packages' => $this->siteConfig->getPackages()->toArray(),
            'services' => $this->siteConfig->getServices()->toArray(),
            'areas' => $this->siteConfig->getAreas()->pluck('name')->toArray(),
            'portfolios' => $this->siteConfig->getPortfolios()->toArray(),
            'faqs' => $this->siteConfig->getFaqs()->toArray(),
            'aiSettings' => $this->siteConfig->getAiSettings(),
            'vouchers' => Voucher::latest('id')->get()->toArray(),
            'activityLogs' => ActivityLog::latest('id')->get()->toArray(),
        ];

        ActivityLogger::record('Mengunduh backup data pendaftar & pengaturan website');

        $filename = 'backup-aryaka-network-' . now('Asia/Jakarta')->format('Y-m-d') . '.json';

        return response()->streamDownload(
            fn () => print(json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)),
            $filename,
            ['Content-Type' => 'application/json']
        );
    }
}
