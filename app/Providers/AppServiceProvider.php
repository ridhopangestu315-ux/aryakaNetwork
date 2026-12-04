<?php

namespace App\Providers;

use App\Services\SiteConfigService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SiteConfigService::class);
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            static $cached = null;
            if ($cached === null) {
                $service = app(SiteConfigService::class);
                try {
                    $cached = [
                        'siteConfig' => $service->getSiteConfig(),
                        'brandLogoUrl' => $service->getBrandLogoUrl(),
                    ];
                } catch (\Throwable) {
                    $cached = [
                        'siteConfig' => [
                            'infoBar' => SiteConfigService::DEFAULT_INFO_BAR,
                            'dashboardInfo' => SiteConfigService::DEFAULT_DASHBOARD_INFO,
                            'promo' => SiteConfigService::DEFAULT_PROMO,
                            'pengumuman' => SiteConfigService::DEFAULT_PENGUMUMAN,
                            'about' => SiteConfigService::DEFAULT_ABOUT,
                            'contact' => SiteConfigService::DEFAULT_CONTACT,
                        ],
                        'brandLogoUrl' => asset('images/brand/aryaka-logo.png'),
                    ];
                }
            }
            $view->with($cached);
        });
    }
}
