<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use App\Models\PaketLayanan;
use App\Models\PengaturanSitus;
use App\Models\Portofolio;
use App\Models\WilayahCakupan;
use App\Services\ActivityLogger;
use App\Services\SiteConfigService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class WebsiteAdminController extends Controller
{
    public function updateAboutServices(Request $request)
    {
        $validated = $request->validate([
            'about_judul' => ['required', 'string', 'max:200'],
            'about_isi' => ['required', 'string', 'max:3000'],
            'services' => ['nullable', 'array'],
            'services.*.id' => ['required', 'integer', 'exists:layanan,id'],
            'services.*.title' => ['required', 'string', 'max:200'],
            'services.*.desc' => ['required', 'string', 'max:1000'],
        ]);

        PengaturanSitus::setJson('about', [
            'judul' => trim($validated['about_judul']),
            'isi' => trim($validated['about_isi']),
        ], 'konten', 'Tentang perusahaan');

        foreach ($validated['services'] ?? [] as $item) {
            Layanan::where('id', $item['id'])->update([
                'nama_layanan' => trim($item['title']),
                'deskripsi' => trim($item['desc']),
            ]);
        }

        ActivityLogger::record('Memperbarui Tentang Kami & Services', null, 'website');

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

        $order = (int) Layanan::max('urutan_tampilan') + 1;
        Layanan::create([
            'nama_layanan' => trim($validated['title']),
            'slug' => Str::slug($validated['title']) . '-' . now()->timestamp,
            'deskripsi' => trim($validated['desc']),
            'status_aktif' => true,
            'urutan_tampilan' => $order,
        ]);

        ActivityLogger::record("Menambah layanan \"{$validated['title']}\"", null, 'website');

        return redirect()
            ->route('admin.index', ['tab' => 'website'])
            ->with('admin_alert', "Layanan \"{$validated['title']}\" berhasil ditambahkan.");
    }

    public function deleteService(Layanan $layanan)
    {
        $title = $layanan->nama_layanan;
        $layanan->delete();
        ActivityLogger::record("Menghapus layanan \"{$title}\"", null, 'website');

        return redirect()
            ->route('admin.index', ['tab' => 'website'])
            ->with('admin_alert', "Layanan \"{$title}\" berhasil dihapus.");
    }

    public function updatePackages(Request $request)
    {
        $validated = $request->validate([
            'pakets' => ['required', 'array'],
            'pakets.*.id' => ['required', 'integer', 'exists:paket_layanan,id'],
            'pakets.*.name' => ['required', 'string', 'max:120'],
            'pakets.*.speed' => ['required', 'string', 'max:120'],
            'pakets.*.price' => ['required', 'string', 'max:120'],
            'pakets.*.desc' => ['nullable', 'string', 'max:500'],
            'pakets.*.alat' => ['nullable', 'string', 'max:500'],
        ]);

        foreach ($validated['pakets'] as $pk) {
            $speedStr = trim($pk['speed']);
            $priceStr = trim($pk['price']);
            $mbpsClean = preg_replace('/^Up to\s+/i', '', $speedStr);
            preg_match('/(\d+)/', $speedStr, $spM);
            preg_match('/(\d+)/', $priceStr, $prM);
            $speedNum = isset($spM[1]) ? (int) $spM[1] : 0;
            $priceNum = isset($prM[1]) ? ((int) $prM[1] * 1000) : 0;

            PaketLayanan::where('id', $pk['id'])->update([
                'nama_paket' => trim($pk['name']),
                'label_kecepatan' => $speedStr,
                'kecepatan_unduh' => $speedNum,
                'kecepatan_unggah' => $speedNum,
                'label_harga' => $priceStr,
                'harga_bulanan' => $priceNum,
                'deskripsi' => trim((string) ($pk['desc'] ?? '')),
                'perangkat' => trim((string) ($pk['alat'] ?? '')),
                'nilai_formulir' => trim($pk['name']) . ' - ' . $mbpsClean . ' - ' . $priceStr,
            ]);
        }

        ActivityLogger::record('Memperbarui daftar Paket & Harga', null, 'paket');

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
        preg_match('/(\d+)/', $speed, $spM);
        preg_match('/(\d+)/', $price, $prM);

        PaketLayanan::create([
            'kode_paket' => 'PK-' . now()->timestamp,
            'nama_paket' => $name,
            'slug' => Str::slug($name) . '-' . now()->timestamp,
            'label_kecepatan' => $speed,
            'kecepatan_unduh' => isset($spM[1]) ? (int) $spM[1] : 0,
            'kecepatan_unggah' => isset($spM[1]) ? (int) $spM[1] : 0,
            'label_harga' => $price,
            'harga_bulanan' => isset($prM[1]) ? ((int) $prM[1] * 1000) : 0,
            'biaya_pemasangan' => 0,
            'deskripsi' => trim((string) ($validated['desc'] ?: 'Paket internet fiber cepat dan stabil.')),
            'perangkat' => trim((string) ($validated['alat'] ?: 'GRATIS Pinjam Modem Fiber / ONT + Router WiFi selama berlangganan.')),
            'nilai_formulir' => "{$name} - {$mbpsClean} - {$price}",
            'unggulan' => false,
            'status_aktif' => true,
            'urutan_tampilan' => (int) PaketLayanan::max('urutan_tampilan') + 1,
        ]);

        ActivityLogger::record("Menambah paket \"{$name}\" ({$price})", null, 'paket');

        return redirect()
            ->route('admin.index', ['tab' => 'website'])
            ->with('admin_alert', "Paket \"{$name}\" berhasil ditambahkan.");
    }

    public function deletePackage(PaketLayanan $paketLayanan)
    {
        $name = $paketLayanan->nama_paket;
        $paketLayanan->delete();
        ActivityLogger::record("Menghapus paket \"{$name}\"", null, 'paket');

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
        if (! WilayahCakupan::whereRaw('LOWER(nama_wilayah) = ?', [mb_strtolower($name)])->exists()) {
            WilayahCakupan::create([
                'nama_wilayah' => $name,
                'status_cakupan' => 'tercover',
                'status_aktif' => true,
                'urutan_tampilan' => (int) WilayahCakupan::max('urutan_tampilan') + 1,
            ]);
            ActivityLogger::record("Menambah area coverage \"{$name}\"", null, 'wilayah');
        }

        return redirect()
            ->route('admin.index', ['tab' => 'website'])
            ->with('admin_alert', "Area coverage \"{$name}\" berhasil ditambahkan.");
    }

    public function deleteArea(WilayahCakupan $wilayahCakupan)
    {
        $name = $wilayahCakupan->nama_wilayah;
        $wilayahCakupan->delete();
        ActivityLogger::record("Menghapus area coverage \"{$name}\"", null, 'wilayah');

        return redirect()
            ->route('admin.index', ['tab' => 'website'])
            ->with('admin_alert', "Area coverage \"{$name}\" dihapus.");
    }

    public function updatePortfolios(Request $request)
    {
        $validated = $request->validate([
            'portfolios' => ['required', 'array'],
            'portfolios.*.id' => ['required', 'integer', 'exists:portofolio,id'],
            'portfolios.*.tag' => ['required', 'string', 'max:100'],
            'portfolios.*.title' => ['required', 'string', 'max:200'],
            'portfolios.*.desc' => ['required', 'string', 'max:1000'],
        ]);

        foreach ($validated['portfolios'] as $item) {
            Portofolio::where('id', $item['id'])->update([
                'kategori_tag' => trim($item['tag']),
                'judul' => trim($item['title']),
                'deskripsi' => trim($item['desc']),
            ]);
        }

        ActivityLogger::record('Memperbarui judul & detail Portfolio', null, 'portofolio');

        return redirect()
            ->route('admin.index', ['tab' => 'website'])
            ->with('admin_alert', 'Perubahan portfolio berhasil disimpan.');
    }

    public function uploadPortfolioPhoto(Request $request, Portofolio $portofolio)
    {
        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        if ($portofolio->gambar && ! str_starts_with($portofolio->gambar, 'http')) {
            Storage::disk('public')->delete($portofolio->gambar);
        }

        $path = $request->file('photo')->store('portfolio', 'public');
        $portofolio->update(['gambar' => $path]);
        ActivityLogger::record("Mengunggah foto pada portfolio \"{$portofolio->judul}\"", null, 'portofolio');

        return redirect()
            ->route('admin.index', ['tab' => 'website'])
            ->with('admin_alert', "Foto portfolio \"{$portofolio->judul}\" berhasil diperbarui.");
    }

    public function deletePortfolioPhoto(Portofolio $portofolio)
    {
        if ($portofolio->gambar && ! str_starts_with($portofolio->gambar, 'http')) {
            Storage::disk('public')->delete($portofolio->gambar);
        }
        $portofolio->update(['gambar' => null]);
        ActivityLogger::record("Menghapus foto pada portfolio \"{$portofolio->judul}\"", null, 'portofolio');

        return redirect()
            ->route('admin.index', ['tab' => 'website'])
            ->with('admin_alert', "Foto portfolio \"{$portofolio->judul}\" dihapus.");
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

        PengaturanSitus::setJson('contact', [
            'waDaftar' => $waDaftar,
            'waDaftarDisplay' => $waDaftar === '6281298130365' ? '0812-9813-0365' : $waDaftar,
            'waCs' => $waCs,
            'waCsDisplay' => $waCs === '6285772299332' ? '085772299332' : $waCs,
            'email' => trim($validated['email']),
            'jamLayanan' => trim($validated['jamLayanan']),
            'alamat' => trim($validated['alamat']),
            'mapsUrl' => trim($validated['mapsUrl']),
        ], 'kontak', 'Kontak & footer');

        ActivityLogger::record('Memperbarui Kontak & Footer', null, 'kontak');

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

        PengaturanSitus::setJson('ai_settings', array_map('trim', $validated), 'ai', 'Pengaturan CS AI');
        ActivityLogger::record('Memperbarui jawaban otomatis CS AI', null, 'ai');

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

        PengaturanSitus::setJson('promo', $validated, 'konten', 'Promo beranda');
        ActivityLogger::record("Memperbarui Promo Beranda ({$validated['judul']})", null, 'promo');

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

        PengaturanSitus::setJson('pengumuman', [
            'judul' => trim($validated['judul']),
            'isi' => trim($validated['isi']),
            'status' => $validated['status'],
        ], 'konten', 'Pengumuman layanan');

        ActivityLogger::record("Memperbarui Pengumuman ({$validated['judul']})", null, 'pengumuman');

        return redirect()
            ->route('admin.index', ['tab' => $validated['return_tab'] ?? 'pengumuman'])
            ->with('admin_alert', 'Pengumuman berhasil disimpan.');
    }
}
