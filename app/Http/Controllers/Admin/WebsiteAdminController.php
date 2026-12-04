<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CoverageArea;
use App\Models\Package;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Services\ActivityLogger;
use App\Services\SiteConfigService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WebsiteAdminController extends Controller
{
    public function updateAboutServices(Request $request)
    {
        $validated = $request->validate([
            'about_judul' => ['required', 'string', 'max:200'],
            'about_isi' => ['required', 'string', 'max:3000'],
            'services' => ['nullable', 'array'],
            'services.*.id' => ['required', 'integer', 'exists:services,id'],
            'services.*.title' => ['required', 'string', 'max:200'],
            'services.*.desc' => ['required', 'string', 'max:1000'],
        ]);

        SiteSetting::setJson('about', [
            'judul' => trim($validated['about_judul']),
            'isi' => trim($validated['about_isi']),
        ]);

        foreach ($validated['services'] ?? [] as $item) {
            Service::where('id', $item['id'])->update([
                'title' => trim($item['title']),
                'desc' => trim($item['desc']),
            ]);
        }

        ActivityLogger::record('Memperbarui Tentang Kami & Services');

        return redirect()
            ->route('admin.index', ['tab' => 'website'])
            ->with('admin_alert', 'Tentang Kami & Services berhasil disimpan.');
    }

    public function addService(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'desc' => ['required', 'string', 'max:1000'],
        ]);

        $order = (int) Service::max('sort_order') + 1;
        Service::create([
            'title' => trim($validated['title']),
            'desc' => trim($validated['desc']),
            'sort_order' => $order,
        ]);

        ActivityLogger::record("Menambah layanan \"{$validated['title']}\"");

        return redirect()
            ->route('admin.index', ['tab' => 'website'])
            ->with('admin_alert', "Layanan \"{$validated['title']}\" berhasil ditambahkan.");
    }

    public function deleteService(Service $service)
    {
        $title = $service->title;
        $service->delete();
        ActivityLogger::record("Menghapus layanan \"{$title}\"");

        return redirect()
            ->route('admin.index', ['tab' => 'website'])
            ->with('admin_alert', "Layanan \"{$title}\" berhasil dihapus.");
    }

    public function updatePackages(Request $request)
    {
        $validated = $request->validate([
            'pakets' => ['required', 'array'],
            'pakets.*.id' => ['required', 'integer', 'exists:packages,id'],
            'pakets.*.name' => ['required', 'string', 'max:120'],
            'pakets.*.speed' => ['required', 'string', 'max:120'],
            'pakets.*.price' => ['required', 'string', 'max:120'],
            'pakets.*.desc' => ['nullable', 'string', 'max:500'],
            'pakets.*.alat' => ['nullable', 'string', 'max:500'],
        ]);

        foreach ($validated['pakets'] as $pk) {
            $mbpsClean = preg_replace('/^Up to\s+/i', '', trim($pk['speed']));
            Package::where('id', $pk['id'])->update([
                'name' => trim($pk['name']),
                'speed' => trim($pk['speed']),
                'price' => trim($pk['price']),
                'desc' => trim((string) ($pk['desc'] ?? '')),
                'alat' => trim((string) ($pk['alat'] ?? '')),
                'form_value' => trim($pk['name']) . ' - ' . $mbpsClean . ' - ' . trim($pk['price']),
            ]);
        }

        ActivityLogger::record('Memperbarui daftar Paket & Harga');

        return redirect()
            ->route('admin.index', ['tab' => 'website'])
            ->with('admin_alert', 'Perubahan paket berhasil disimpan.');
    }

    public function addPackage(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'speed' => ['nullable', 'string', 'max:120'],
            'price' => ['nullable', 'string', 'max:120'],
            'desc' => ['nullable', 'string', 'max:500'],
            'alat' => ['nullable', 'string', 'max:500'],
        ]);

        $name = trim($validated['name']);
        $speed = trim((string) ($validated['speed'] ?: 'Up to 15 Mbps'));
        $price = trim((string) ($validated['price'] ?: 'Rp 150 Ribu / Bulan'));
        $mbpsClean = preg_replace('/^Up to\s+/i', '', $speed);

        Package::create([
            'code' => 'PK-' . now()->timestamp,
            'name' => $name,
            'speed' => $speed,
            'price' => $price,
            'desc' => trim((string) ($validated['desc'] ?: 'Paket internet fiber cepat dan stabil.')),
            'alat' => trim((string) ($validated['alat'] ?: 'GRATIS Pinjam Modem Fiber / ONT + Router WiFi selama berlangganan.')),
            'form_value' => "{$name} - {$mbpsClean} - {$price}",
            'featured' => false,
            'sort_order' => (int) Package::max('sort_order') + 1,
        ]);

        ActivityLogger::record("Menambah paket \"{$name}\" ({$price})");

        return redirect()
            ->route('admin.index', ['tab' => 'website'])
            ->with('admin_alert', "Paket \"{$name}\" berhasil ditambahkan.");
    }

    public function deletePackage(Package $package)
    {
        $name = $package->name;
        $package->delete();
        ActivityLogger::record("Menghapus paket \"{$name}\"");

        return redirect()
            ->route('admin.index', ['tab' => 'website'])
            ->with('admin_alert', "Paket \"{$name}\" berhasil dihapus.");
    }

    public function addArea(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
        ]);

        $name = trim($validated['name']);
        if (! CoverageArea::whereRaw('LOWER(name) = ?', [mb_strtolower($name)])->exists()) {
            CoverageArea::create([
                'name' => $name,
                'sort_order' => (int) CoverageArea::max('sort_order') + 1,
            ]);
            ActivityLogger::record("Menambah area coverage \"{$name}\"");
        }

        return redirect()
            ->route('admin.index', ['tab' => 'website'])
            ->with('admin_alert', "Area coverage \"{$name}\" berhasil ditambahkan.");
    }

    public function deleteArea(CoverageArea $coverageArea)
    {
        $name = $coverageArea->name;
        $coverageArea->delete();
        ActivityLogger::record("Menghapus area coverage \"{$name}\"");

        return redirect()
            ->route('admin.index', ['tab' => 'website'])
            ->with('admin_alert', "Area coverage \"{$name}\" dihapus.");
    }

    public function updatePortfolios(Request $request)
    {
        $validated = $request->validate([
            'portfolios' => ['required', 'array'],
            'portfolios.*.id' => ['required', 'integer', 'exists:portfolios,id'],
            'portfolios.*.tag' => ['required', 'string', 'max:100'],
            'portfolios.*.title' => ['required', 'string', 'max:200'],
            'portfolios.*.desc' => ['required', 'string', 'max:1000'],
        ]);

        foreach ($validated['portfolios'] as $item) {
            Portfolio::where('id', $item['id'])->update([
                'tag' => trim($item['tag']),
                'title' => trim($item['title']),
                'desc' => trim($item['desc']),
            ]);
        }

        ActivityLogger::record('Memperbarui judul & detail Portfolio');

        return redirect()
            ->route('admin.index', ['tab' => 'website'])
            ->with('admin_alert', 'Perubahan portfolio berhasil disimpan.');
    }

    public function uploadPortfolioPhoto(Request $request, Portfolio $portfolio)
    {
        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        if ($portfolio->photo && ! str_starts_with($portfolio->photo, 'http')) {
            Storage::disk('public')->delete($portfolio->photo);
        }

        $path = $request->file('photo')->store('portfolio', 'public');
        $portfolio->update(['photo' => $path]);
        ActivityLogger::record("Mengunggah foto pada portfolio \"{$portfolio->title}\"");

        return redirect()
            ->route('admin.index', ['tab' => 'website'])
            ->with('admin_alert', "Foto portfolio \"{$portfolio->title}\" berhasil diperbarui.");
    }

    public function deletePortfolioPhoto(Portfolio $portfolio)
    {
        if ($portfolio->photo && ! str_starts_with($portfolio->photo, 'http')) {
            Storage::disk('public')->delete($portfolio->photo);
        }
        $portfolio->update(['photo' => null]);
        ActivityLogger::record("Menghapus foto pada portfolio \"{$portfolio->title}\"");

        return redirect()
            ->route('admin.index', ['tab' => 'website'])
            ->with('admin_alert', "Foto portfolio \"{$portfolio->title}\" dihapus.");
    }

    public function updateContact(Request $request)
    {
        $validated = $request->validate([
            'waDaftar' => ['required', 'string', 'max:30'],
            'waCs' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:150'],
            'jamLayanan' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string', 'max:500'],
            'mapsUrl' => ['required', 'url', 'max:1000'],
        ]);

        $waDaftar = preg_replace('/[^0-9]/', '', $validated['waDaftar']) ?: SiteConfigService::DEFAULT_CONTACT['waDaftar'];
        $waCs = preg_replace('/[^0-9]/', '', $validated['waCs']) ?: SiteConfigService::DEFAULT_CONTACT['waCs'];

        SiteSetting::setJson('contact', [
            'waDaftar' => $waDaftar,
            'waDaftarDisplay' => $waDaftar === '6281298130365' ? '0812-9813-0365' : $waDaftar,
            'waCs' => $waCs,
            'waCsDisplay' => $waCs === '6285772299332' ? '085772299332' : $waCs,
            'email' => trim($validated['email']),
            'jamLayanan' => trim($validated['jamLayanan']),
            'alamat' => trim($validated['alamat']),
            'mapsUrl' => trim($validated['mapsUrl']),
        ]);

        ActivityLogger::record('Memperbarui Kontak & Footer');

        return redirect()
            ->route('admin.index', ['tab' => 'website'])
            ->with('admin_alert', 'Kontak & Footer berhasil disimpan.');
    }

    public function updateAi(Request $request)
    {
        $validated = $request->validate([
            'systemPrompt' => ['required', 'string', 'max:3000'],
            'ansPaket' => ['required', 'string', 'max:1000'],
            'ansHarga' => ['required', 'string', 'max:1000'],
            'ansCoverage' => ['required', 'string', 'max:1000'],
            'ansDaftar' => ['required', 'string', 'max:1000'],
            'ansAlat' => ['required', 'string', 'max:1000'],
        ]);

        SiteSetting::setJson('ai_settings', array_map('trim', $validated));
        ActivityLogger::record('Memperbarui jawaban otomatis CS AI');

        return redirect()
            ->route('admin.index', ['tab' => 'website'])
            ->with('admin_alert', 'Pengaturan CS AI berhasil disimpan.');
    }

    public function updatePromo(Request $request)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'isi' => ['required', 'string', 'max:2000'],
            'mulai' => ['nullable', 'date'],
            'akhir' => ['nullable', 'date'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        SiteSetting::setJson('promo', $validated);
        ActivityLogger::record("Memperbarui Promo Beranda ({$validated['judul']})");

        return redirect()
            ->route('admin.index', ['tab' => 'promo'])
            ->with('admin_alert', 'Promo Beranda berhasil disimpan.');
    }

    public function updatePengumuman(Request $request)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'isi' => ['required', 'string', 'max:2000'],
            'status' => ['required', 'in:aktif,nonaktif'],
            'return_tab' => ['nullable', 'in:promo,pengumuman'],
        ]);

        SiteSetting::setJson('pengumuman', [
            'judul' => trim($validated['judul']),
            'isi' => trim($validated['isi']),
            'status' => $validated['status'],
        ]);

        ActivityLogger::record("Memperbarui Pengumuman ({$validated['judul']})");

        return redirect()
            ->route('admin.index', ['tab' => $validated['return_tab'] ?? 'pengumuman'])
            ->with('admin_alert', 'Pengumuman berhasil disimpan.');
    }
}
