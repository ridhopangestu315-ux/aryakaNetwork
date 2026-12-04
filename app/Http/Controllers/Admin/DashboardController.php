<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\Pendaftaran;
use App\Models\Pengguna;
use App\Models\RiwayatChat;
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
        /** @var Pengguna $user */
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

        $allRegs = Pendaftaran::with('paketLayanan')->latest('terdaftar_pada')->latest('id')->get();
        $now = now('Asia/Jakarta');
        $todayKey = $now->format('Y-m-d');
        $monthKey = $now->format('Y-m');

        $todayCount = $allRegs->filter(fn ($r) => optional($r->terdaftar_pada ?? $r->created_at)->timezone('Asia/Jakarta')->format('Y-m-d') === $todayKey)->count();
        $monthCount = $allRegs->filter(fn ($r) => optional($r->terdaftar_pada ?? $r->created_at)->timezone('Asia/Jakarta')->format('Y-m') === $monthKey)->count();

        $paketCounts = $allRegs->groupBy('paket_label')->map->count()->sortDesc();
        $areaCounts = $allRegs->groupBy('wilayah')->map->count()->sortDesc();
        $topPaket = $paketCounts->count() ? ($paketCounts->keys()->first() . ' (' . $paketCounts->first() . ')') : '-';
        $topArea = $areaCounts->count() ? ($areaCounts->keys()->first() . ' (' . $areaCounts->first() . ')') : '-';

        $newRegCount = $allRegs->where('status_pendaftaran', 'Baru')->count();
        $menungguCount = $allRegs->whereIn('status_pendaftaran', ['Menunggu', 'Menunggu Verifikasi'])->count();
        $diprosesCount = $allRegs->whereIn('status_pendaftaran', ['Diproses', 'Sudah Dihubungi'])->count();
        $disetujuiCount = $allRegs->whereIn('status_pendaftaran', ['Disetujui', 'Sudah Pasang'])->count();
        $revisiCount = $allRegs->whereIn('status_pendaftaran', ['Revisi', 'Perlu Revisi'])->count();
        $recentRegs = $allRegs->take(5);
        $unreadChatCount = RiwayatChat::where('sudah_dibalas', false)->count();

        // Chart data
        $periodBuckets = $chartPeriod === 'bulan'
            ? ['Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des']
            : ['Mg 1', 'Mg 2', 'Mg 3', 'Mg 4'];

        $periodCounts = [];
        foreach ($periodBuckets as $idx => $lbl) {
            if ($chartPeriod === 'bulan') {
                $targetMonth = $idx + 7;
                $periodCounts[] = $allRegs->filter(function ($r) use ($targetMonth) {
                    $d = Carbon::parse($r->terdaftar_pada ?? $r->created_at)->timezone('Asia/Jakarta');
                    return $d->month === $targetMonth;
                })->count();
            } else {
                $periodCounts[] = $allRegs->filter(function ($r) use ($idx) {
                    $d = Carbon::parse($r->terdaftar_pada ?? $r->created_at)->timezone('Asia/Jakarta');
                    return min(3, (int) floor(($d->day - 1) / 7)) === $idx;
                })->count();
            }
        }
        $maxPeriodCount = max(1, ...$periodCounts);

        $pakets = $this->siteConfig->getPackages();
        $paketChartItems = $pakets->map(function ($pk) use ($allRegs) {
            $count = $allRegs->filter(fn ($r) => $r->paket_layanan_id === $pk->id || $r->paket_label === $pk->nilai_formulir || str_contains((string) $r->paket_label, $pk->nama_paket))->count();
            return ['label' => $pk->nama_paket, 'count' => $count];
        })->all();
        $maxPaketCount = max(1, ...array_map(fn ($x) => $x['count'], $paketChartItems ?: [['count' => 1]]));

        // Filtered & paginated registrations
        $regsQuery = Pendaftaran::with('paketLayanan')->latest('terdaftar_pada')->latest('id');
        if ($statusFilter !== '' && $statusFilter !== 'ALL') {
            $regsQuery->where('status_pendaftaran', $statusFilter);
        }
        if ($search !== '') {
            $regsQuery->where(function ($q) use ($search) {
                $q->where('nama_pelanggan', 'like', "%{$search}%")
                  ->orWhere('nomor_telepon', 'like', "%{$search}%")
                  ->orWhere('wilayah', 'like', "%{$search}%")
                  ->orWhere('paket_label', 'like', "%{$search}%");
            });
        }
        $registrations = $regsQuery->paginate(10)->withQueryString();

        $detailReg = null;
        if ($request->filled('detail')) {
            $detailReg = Pendaftaran::with('paketLayanan')->find($request->query('detail'));
        } elseif ($activeTab === 'dashboard' && ! $request->boolean('close_detail')) {
            $detailReg = $allRegs->first();
        }
        $editingReg = $request->filled('edit') ? Pendaftaran::find($request->query('edit')) : null;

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
            'menungguCount' => $menungguCount,
            'diprosesCount' => $diprosesCount,
            'disetujuiCount' => $disetujuiCount,
            'revisiCount' => $revisiCount,
            'recentRegs' => $recentRegs,
            'unreadChatCount' => $unreadChatCount,
            'periodBuckets' => $periodBuckets,
            'periodCounts' => $periodCounts,
            'maxPeriodCount' => $maxPeriodCount,
            'paketChartItems' => $paketChartItems,
            'maxPaketCount' => $maxPaketCount,
            'registrations' => $registrations,
            'detailReg' => $detailReg,
            'editingReg' => $editingReg,
            'chatLogs' => RiwayatChat::latest('id')->get(),
            'services' => $this->siteConfig->getServices(),
            'pakets' => $pakets,
            'areas' => $this->siteConfig->getAreas(),
            'portfolios' => $this->siteConfig->getPortfolios(),
            'aiSettings' => $this->siteConfig->getAiSettings(),
            'vouchers' => Voucher::latest('id')->get(),
            'activityLogs' => LogAktivitas::latest('id')->limit(100)->get(),
            'staffAccounts' => Pengguna::where('admin_utama', false)->latest('id')->get(),
            'hasCustomLogo' => (bool) $this->siteConfig->getBrandLogoPath(),
        ]);
    }

    public function backup()
    {
        $payload = [
            'exportedAt' => now()->toIso8601String(),
            'pendaftaran' => Pendaftaran::latest('id')->get()->toArray(),
            'riwayat_chat' => RiwayatChat::latest('id')->get()->toArray(),
            'pengaturan_situs' => $this->siteConfig->getSiteConfig(),
            'paket_layanan' => $this->siteConfig->getPackages()->toArray(),
            'layanan' => $this->siteConfig->getServices()->toArray(),
            'wilayah_cakupan' => $this->siteConfig->getAreas()->pluck('nama_wilayah')->toArray(),
            'portofolio' => $this->siteConfig->getPortfolios()->toArray(),
            'faq' => $this->siteConfig->getFaqs()->toArray(),
            'ai_settings' => $this->siteConfig->getAiSettings(),
            'voucher' => Voucher::latest('id')->get()->toArray(),
            'log_aktivitas' => LogAktivitas::latest('id')->get()->toArray(),
        ];

        ActivityLogger::record('Mengunduh backup data pendaftar & pengaturan website', null, 'backup');

        $filename = 'backup-aryaka-network-' . now('Asia/Jakarta')->format('Y-m-d') . '.json';

        return response()->streamDownload(
            fn () => print(json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)),
            $filename,
            ['Content-Type' => 'application/json']
        );
    }
}
