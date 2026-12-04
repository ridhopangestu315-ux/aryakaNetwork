<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use App\Models\WilayahCakupan;
use App\Services\SiteConfigService;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function __construct(private readonly SiteConfigService $siteConfig)
    {
    }

    public function home()
    {
        return view('pages.home', [
            'pakets' => $this->siteConfig->getPackages(),
            'services' => $this->siteConfig->getServices(),
        ]);
    }

    public function about()
    {
        return view('pages.about', [
            'services' => $this->siteConfig->getServices(),
        ]);
    }

    public function services()
    {
        return view('pages.services', [
            'portfolios' => $this->siteConfig->getPortfolios(),
            'services' => $this->siteConfig->getServices(),
            'pakets' => $this->siteConfig->getPackages(),
        ]);
    }

    public function cekArea(Request $request)
    {
        $areas = $this->siteConfig->getAreas();
        $selectedArea = trim((string) $request->query('area', ''));
        $result = null;

        if ($request->has('checked')) {
            if ($selectedArea === '') {
                $result = ['type' => 'empty'];
            } else {
                $isCovered = WilayahCakupan::where('status_aktif', true)
                    ->whereRaw('LOWER(TRIM(nama_wilayah)) = ?', [mb_strtolower($selectedArea)])
                    ->exists();
                $result = [
                    'type' => $isCovered ? 'covered' : 'uncovered',
                    'area' => $selectedArea,
                ];
            }
        }

        return view('pages.cek-area', [
            'areas' => $areas,
            'selectedArea' => $selectedArea,
            'result' => $result,
        ]);
    }

    public function cekPerangkat()
    {
        return view('pages.cek-perangkat', [
            'pakets' => $this->siteConfig->getPackages(),
        ]);
    }

    public function info()
    {
        return view('pages.info', [
            'vouchers' => Voucher::where('status_aktif', true)->latest('id')->get(),
        ]);
    }

    public function faq()
    {
        return view('pages.faq', [
            'faqs' => $this->siteConfig->getFaqs(),
        ]);
    }
}
