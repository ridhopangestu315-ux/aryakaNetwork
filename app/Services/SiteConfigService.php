<?php

namespace App\Services;

use App\Models\Faq;
use App\Models\Layanan;
use App\Models\PaketLayanan;
use App\Models\PengaturanSitus;
use App\Models\Portofolio;
use App\Models\WilayahCakupan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class SiteConfigService
{
    public const DEFAULT_AI_SETTINGS = [
        'systemPrompt' => 'Anda adalah CS AI resmi aryaka network (PT ARYAKA LINTAS MEDIA). Jawab dengan ramah, singkat, jelas, dan sopan dalam bahasa Indonesia. Saat menyebutkan paket internet, WAJIB gunakan nama paket resmi: PAKET LITE (Up to 15 Mbps - Rp 150 Ribu / Bulan), PAKET PLUS (Up to 20 Mbps - Rp 165 Ribu / Bulan), dan PAKET PRO (Up to 30 Mbps - Rp 220 Ribu / Bulan), semua GRATIS Biaya Pemasangan. Selalu sertakan: "Semua sudah termasuk GRATIS pinjam Modem Fiber / ONT + Router WiFi selama berlangganan, jadi tidak perlu beli modem sendiri." Jika ditanya di luar Aryaka Network, tolak dengan sopan.',
        'ansPaket' => 'Paket resmi aryaka network: PAKET LITE (Up to 15 Mbps), PAKET PLUS (Up to 20 Mbps), dan PAKET PRO (Up to 30 Mbps). Semua GRATIS Biaya Pemasangan.',
        'ansHarga' => 'Harga paket: PAKET LITE Rp 150 Ribu / Bulan, PAKET PLUS Rp 165 Ribu / Bulan, PAKET PRO Rp 220 Ribu / Bulan. GRATIS Biaya Pemasangan.',
        'ansCoverage' => 'Area coverage mencakup Mustikajaya, Mutiara Gading Timur Mustikajaya, Pondok Timur Indah, Dukuh Zamrud, Jatimulya, Kodam Mustikajaya, Cinyosog Setu, Bekasi Timur Regency, Grand Recident Setu, Graha Harapan Mustikajaya, dan sekitarnya.',
        'ansDaftar' => 'Klik tombol DAFTAR DISINI pada paket pilihan Anda lalu lengkapi formulir di /daftar (Nama, No HP, Area, Paket, Pin Lokasi, Alamat, dan 1-3 Foto Depan Rumah).',
        'ansAlat' => 'Semua sudah termasuk GRATIS pinjam Modem Fiber / ONT + Router WiFi selama berlangganan, jadi tidak perlu beli modem sendiri.',
    ];

    public const DEFAULT_INFO_BAR = [
        'promoText' => 'PROMO: GRATIS Biaya Pemasangan + GRATIS Pinjam Modem Fiber / ONT + Router WiFi',
        'promoActive' => true,
        'announcementText' => 'Info Layanan: Jaringan fiber Bekasi & sekitarnya siap survei dan pemasangan 1x24 jam',
        'announcementActive' => true,
        'operationalText' => 'Jam Operasional: Senin - Sabtu 08.00 - 17.00, Minggu Libur / Teknisi Siaga',
        'operationalActive' => true,
        'csWaText' => 'CS: 0857-7229-9332',
        'csWaActive' => true,
    ];

    public const DEFAULT_DASHBOARD_INFO = [
        'promoTitle' => 'PROMO TERBARU',
        'promoBody' => 'GRATIS Biaya Pemasangan & GRATIS Pinjam Modem Fiber / ONT + Router WiFi selama berlangganan.',
        'announcementTitle' => 'PENGUMUMAN LAYANAN',
        'announcementBody' => 'Layanan jaringan aryaka network aktif normal di area Mustikajaya, Setu, Bekasi Timur & sekitarnya.',
        'operationalTitle' => 'JAM OPERASIONAL',
        'operationalBody' => 'Senin - Sabtu 08.00 - 17.00 WIB, Minggu Libur / Teknisi Siaga.',
        'installTitle' => 'INFO PEMASANGAN',
        'installBody' => 'Pemasangan 1x24 Jam Setelah Daftar, Teknisi Datang ke Lokasi.',
    ];

    public const DEFAULT_PROMO = [
        'judul' => 'Promo Pemasangan GRATIS',
        'isi' => 'Daftar paket internet aryaka network sekarang dan nikmati GRATIS Biaya Pemasangan serta pinjam Modem Fiber / ONT + Router WiFi.',
        'mulai' => '2026-11-01',
        'akhir' => '2026-12-31',
        'status' => 'aktif',
    ];

    public const DEFAULT_PENGUMUMAN = [
        'judul' => 'Jam Operasional Layanan',
        'isi' => 'Layanan pendaftaran & dukungan pelanggan aryaka network beroperasi setiap hari pukul 08.00 - 17.00 WIB.',
        'status' => 'aktif',
    ];

    public const DEFAULT_ABOUT = [
        'judul' => 'Tentang aryaka network',
        'isi' => 'aryaka network adalah layanan jaringan internet dan solusi konektivitas di bawah naungan PT ARYAKA LINTAS MEDIA yang berkomitmen menghadirkan akses internet cepat, stabil, dan terjangkau bagi masyarakat serta pelaku usaha.',
    ];

    public const DEFAULT_CONTACT = [
        'waDaftar' => '6281298130365',
        'waDaftarDisplay' => '0812-9813-0365',
        'waCs' => '6285772299332',
        'waCsDisplay' => '085772299332',
        'email' => 'aryakalintasmedia@gmail.com',
        'alamat' => 'Jln. Nanas, RT.03/RW.03, Tegalrejo, Semen, Kec. Gandusari, Kabupaten Blitar, Jawa Timur 66187',
        'mapsUrl' => 'https://www.google.com/maps/search/?api=1&query=Jln.+Nanas,+RT.03/RW.03,+Tegalrejo,+Semen,+Kec.+Gandusari,+Kabupaten+Blitar,+Jawa+Timur+66187',
        'jamLayanan' => '08.00 - 17.00 WIB',
    ];

    public function getSiteConfig(): array
    {
        if (! Schema::hasTable('pengaturan_situs')) {
            return [
                'infoBar' => self::DEFAULT_INFO_BAR,
                'dashboardInfo' => self::DEFAULT_DASHBOARD_INFO,
                'promo' => self::DEFAULT_PROMO,
                'pengumuman' => self::DEFAULT_PENGUMUMAN,
                'about' => self::DEFAULT_ABOUT,
                'contact' => self::DEFAULT_CONTACT,
            ];
        }

        $settings = PengaturanSitus::pluck('nilai_pengaturan', 'kunci_pengaturan')->all();

        $decode = function (string $key, array $default) use ($settings): array {
            if (! isset($settings[$key])) {
                return $default;
            }
            $parsed = json_decode($settings[$key], true);
            return is_array($parsed) ? array_merge($default, $parsed) : $default;
        };

        return [
            'infoBar' => $decode('info_bar', self::DEFAULT_INFO_BAR),
            'dashboardInfo' => $decode('dashboard_info', self::DEFAULT_DASHBOARD_INFO),
            'promo' => $decode('promo', self::DEFAULT_PROMO),
            'pengumuman' => $decode('pengumuman', self::DEFAULT_PENGUMUMAN),
            'about' => $decode('about', self::DEFAULT_ABOUT),
            'contact' => $decode('contact', self::DEFAULT_CONTACT),
        ];
    }

    public function getAiSettings(): array
    {
        if (! Schema::hasTable('pengaturan_situs')) {
            return self::DEFAULT_AI_SETTINGS;
        }
        $saved = PengaturanSitus::getJson('ai_settings', []);
        return is_array($saved) ? array_merge(self::DEFAULT_AI_SETTINGS, $saved) : self::DEFAULT_AI_SETTINGS;
    }

    public function getBrandLogoPath(): ?string
    {
        if (! Schema::hasTable('pengaturan_situs')) {
            return null;
        }
        $val = PengaturanSitus::where('kunci_pengaturan', 'brand_logo')->value('nilai_pengaturan');
        return $val ?: null;
    }

    public function getBrandLogoUrl(): string
    {
        $path = $this->getBrandLogoPath();
        if (! $path) {
            return asset('images/brand/aryaka-logo.png');
        }
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'data:')) {
            return $path;
        }
        return Storage::url($path);
    }

    public function getPackages()
    {
        return PaketLayanan::where('status_aktif', true)->orderBy('urutan_tampilan')->orderBy('id')->get();
    }

    public function getServices()
    {
        return Layanan::where('status_aktif', true)->orderBy('urutan_tampilan')->orderBy('id')->get();
    }

    public function getAreas()
    {
        return WilayahCakupan::where('status_aktif', true)->orderBy('urutan_tampilan')->orderBy('id')->get();
    }

    public function getPortfolios()
    {
        return Portofolio::where('status_publikasi', true)->orderBy('urutan_tampilan')->orderBy('id')->get();
    }

    public function getFaqs()
    {
        return Faq::where('status_aktif', true)->orderBy('urutan_tampilan')->orderBy('id')->get();
    }
}
