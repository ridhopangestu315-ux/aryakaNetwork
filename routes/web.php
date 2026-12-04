<?php

use App\Http\Controllers\Admin\AccountAdminController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ChatAdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RegistrationAdminController;
use App\Http\Controllers\Admin\VoucherAdminController;
use App\Http\Controllers\Admin\WebsiteAdminController;
use App\Http\Controllers\ChatApiController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\SpeedtestController;
use Illuminate\Support\Facades\Route;

// Public Pages
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/tentang-kami', [PageController::class, 'about'])->name('about');
Route::get('/layanan', [PageController::class, 'services'])->name('services');
Route::get('/cek-area', [PageController::class, 'cekArea'])->name('cek-area');
Route::get('/cek-perangkat', [PageController::class, 'cekPerangkat'])->name('cek-perangkat');
Route::get('/speedtest', [SpeedtestController::class, 'index'])->name('speedtest');
Route::get('/info', [PageController::class, 'info'])->name('info');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');

// Registration
Route::get('/daftar', [RegistrationController::class, 'create'])->name('daftar');
Route::post('/daftar', [RegistrationController::class, 'store'])->middleware('throttle:15,1')->name('daftar.store');

// Frontend Interactive Endpoints (CSRF-protected web routes)
Route::post('/api/voucher/check', [RegistrationController::class, 'checkVoucher'])->middleware('throttle:30,1')->name('api.voucher.check');
Route::post('/api/chat', [ChatApiController::class, 'store'])->middleware('throttle:30,1')->name('api.chat.store');
Route::get('/api/speedtest/ping', [SpeedtestController::class, 'ping'])->name('api.speedtest.ping');
Route::get('/api/speedtest/download', [SpeedtestController::class, 'download'])->name('api.speedtest.download');
Route::post('/api/speedtest/upload', [SpeedtestController::class, 'upload'])->name('api.speedtest.upload');

// Admin Auth
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('admin.login.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->middleware('auth')->name('admin.logout');

// Admin Protected Panel
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');
    Route::get('/registrations/export', [RegistrationAdminController::class, 'exportCsv'])->name('registrations.export');

    // Full Admin Only Routes
    Route::middleware('full.admin')->group(function () {
        // Pendaftaran
        Route::patch('/registrations/{pendaftaran}/status', [RegistrationAdminController::class, 'updateStatus'])->name('registrations.status');
        Route::put('/registrations/{pendaftaran}', [RegistrationAdminController::class, 'update'])->name('registrations.update');
        Route::delete('/registrations/{pendaftaran}', [RegistrationAdminController::class, 'destroy'])->name('registrations.destroy');

        // Riwayat Chat
        Route::post('/chats', [ChatAdminController::class, 'store'])->name('chats.store');
        Route::post('/chats/{riwayatChat}/reply', [ChatAdminController::class, 'reply'])->name('chats.reply');
        Route::patch('/chats/{riwayatChat}/toggle', [ChatAdminController::class, 'toggleReplied'])->name('chats.toggle');
        Route::delete('/chats', [ChatAdminController::class, 'clear'])->name('chats.clear');

        // Konten Website & AI
        Route::put('/website/about-services', [WebsiteAdminController::class, 'updateAboutServices'])->name('website.about-services');
        Route::post('/website/services', [WebsiteAdminController::class, 'addService'])->name('website.services.store');
        Route::delete('/website/services/{layanan}', [WebsiteAdminController::class, 'deleteService'])->name('website.services.destroy');

        Route::put('/website/packages', [WebsiteAdminController::class, 'updatePackages'])->name('website.packages.update');
        Route::post('/website/packages', [WebsiteAdminController::class, 'addPackage'])->name('website.packages.store');
        Route::delete('/website/packages/{paketLayanan}', [WebsiteAdminController::class, 'deletePackage'])->name('website.packages.destroy');

        Route::post('/website/areas', [WebsiteAdminController::class, 'addArea'])->name('website.areas.store');
        Route::delete('/website/areas/{wilayahCakupan}', [WebsiteAdminController::class, 'deleteArea'])->name('website.areas.destroy');

        Route::put('/website/portfolios', [WebsiteAdminController::class, 'updatePortfolios'])->name('website.portfolios.update');
        Route::post('/website/portfolios/{portofolio}/photo', [WebsiteAdminController::class, 'uploadPortfolioPhoto'])->name('website.portfolios.photo');
        Route::delete('/website/portfolios/{portofolio}/photo', [WebsiteAdminController::class, 'deletePortfolioPhoto'])->name('website.portfolios.photo.delete');

        Route::put('/website/contact', [WebsiteAdminController::class, 'updateContact'])->name('website.contact');
        Route::put('/website/ai', [WebsiteAdminController::class, 'updateAi'])->name('website.ai');
        Route::put('/website/promo', [WebsiteAdminController::class, 'updatePromo'])->name('website.promo');
        Route::put('/website/pengumuman', [WebsiteAdminController::class, 'updatePengumuman'])->name('website.pengumuman');

        // Voucher
        Route::post('/vouchers', [VoucherAdminController::class, 'store'])->name('vouchers.store');
        Route::patch('/vouchers/{voucher}/toggle', [VoucherAdminController::class, 'toggle'])->name('vouchers.toggle');
        Route::delete('/vouchers/{voucher}', [VoucherAdminController::class, 'destroy'])->name('vouchers.destroy');

        // Log Aktivitas, Pengguna, Backup, Logo
        Route::delete('/logs', [AccountAdminController::class, 'clearLogs'])->name('logs.clear');
        Route::put('/account/primary', [AccountAdminController::class, 'updatePrimary'])->name('account.primary');
        Route::post('/account/staff', [AccountAdminController::class, 'storeStaff'])->name('account.staff.store');
        Route::delete('/account/staff/{pengguna}', [AccountAdminController::class, 'destroyStaff'])->name('account.staff.destroy');
        Route::get('/backup', [DashboardController::class, 'backup'])->name('backup');
        Route::post('/logo', [AccountAdminController::class, 'uploadLogo'])->name('logo.upload');
        Route::delete('/logo', [AccountAdminController::class, 'resetLogo'])->name('logo.reset');
    });
});
