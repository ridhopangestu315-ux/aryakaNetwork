<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\ChatLog;
use App\Models\CoverageArea;
use App\Models\Faq;
use App\Models\Package;
use App\Models\Portfolio;
use App\Models\Registration;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\User;
use App\Models\Voucher;
use App\Services\SiteConfigService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Primary Admin (hashed password, matching original default creds)
        User::updateOrCreate(
            ['email' => 'admin@aryakanetwork.id'],
            [
                'name' => 'Admin Aryaka Network',
                'username' => 'admin',
                'password' => Hash::make('aryaka123'),
                'role' => 'Admin Penuh',
                'is_primary_admin' => true,
            ]
        );

        // 2. Site Settings
        SiteSetting::setJson('info_bar', SiteConfigService::DEFAULT_INFO_BAR);
        SiteSetting::setJson('dashboard_info', SiteConfigService::DEFAULT_DASHBOARD_INFO);
        SiteSetting::setJson('promo', SiteConfigService::DEFAULT_PROMO);
        SiteSetting::setJson('pengumuman', SiteConfigService::DEFAULT_PENGUMUMAN);
        SiteSetting::setJson('about', SiteConfigService::DEFAULT_ABOUT);
        SiteSetting::setJson('contact', SiteConfigService::DEFAULT_CONTACT);
        SiteSetting::setJson('ai_settings', SiteConfigService::DEFAULT_AI_SETTINGS);

        // 3. Packages
        $packages = [
            [
                'code' => 'LITE',
                'name' => 'PAKET LITE',
                'speed' => 'Up to 15 Mbps',
                'price' => 'Rp 150 Ribu / Bulan',
                'form_value' => 'PAKET LITE - 15 Mbps - Rp 150 Ribu / Bulan',
                'desc' => 'Pas untuk 1-3 orang, sosmed & streaming lancar.',
                'alat' => 'GRATIS Pinjam Modem Fiber / ONT + Router WiFi selama berlangganan.',
                'featured' => false,
                'sort_order' => 1,
            ],
            [
                'code' => 'PLUS',
                'name' => 'PAKET PLUS',
                'speed' => 'Up to 20 Mbps',
                'price' => 'Rp 165 Ribu / Bulan',
                'form_value' => 'PAKET PLUS - 20 Mbps - Rp 165 Ribu / Bulan',
                'desc' => 'Pas untuk keluarga, belajar online & streaming bareng.',
                'alat' => 'GRATIS Pinjam Modem Fiber / ONT + Router WiFi selama berlangganan.',
                'featured' => true,
                'sort_order' => 2,
            ],
            [
                'code' => 'PRO',
                'name' => 'PAKET PRO',
                'speed' => 'Up to 30 Mbps',
                'price' => 'Rp 220 Ribu / Bulan',
                'form_value' => 'PAKET PRO - 30 Mbps - Rp 220 Ribu / Bulan',
                'desc' => 'Pas untuk banyak perangkat, game & streaming 4K.',
                'alat' => 'GRATIS Pinjam Modem Fiber / ONT + Router WiFi selama berlangganan.',
                'featured' => false,
                'sort_order' => 3,
            ],
        ];
        foreach ($packages as $pk) {
            Package::updateOrCreate(['code' => $pk['code']], $pk);
        }

        // 4. Services
        if (Service::count() === 0) {
            $services = [
                [
                    'title' => 'Layanan Internet Berkecepatan Tinggi',
                    'desc' => 'Nikmati koneksi internet tanpa hambatan dengan kecepatan tinggi yang mendukung aktivitas online Anda, seperti streaming, gaming, atau bekerja dari rumah dengan lancar.',
                ],
                [
                    'title' => 'Cakupan Jaringan Luas dan Stabil',
                    'desc' => 'Kami menyediakan jaringan internet yang luas dan stabil, mencakup berbagai daerah untuk memastikan semua pelanggan mendapatkan koneksi terbaik kapan saja dan di mana saja.',
                ],
                [
                    'title' => 'Paket Internet yang Fleksibel',
                    'desc' => 'Pilih paket internet sesuai kebutuhan Anda, baik untuk rumah tangga, bisnis, maupun kebutuhan khusus. Semua tersedia dengan harga terjangkau tanpa kompromi kualitas.',
                ],
                [
                    'title' => 'Dukungan Pelanggan 24/7',
                    'desc' => 'Kami hadir untuk mendukung Anda kapan saja dengan layanan pelanggan yang siap membantu, mulai dari instalasi, troubleshooting, hingga kebutuhan teknis lainnya.',
                ],
                [
                    'title' => 'Teknologi Terkini untuk Masa Depan',
                    'desc' => 'Kami menggunakan teknologi internet terbaru yang memastikan pengalaman online Anda selalu optimal, menghadirkan solusi inovatif untuk kebutuhan digital masa depan.',
                ],
                [
                    'title' => 'Layanan Tambahan untuk Kemudahan Anda',
                    'desc' => 'Selain internet, kami juga menyediakan layanan tambahan seperti hosting, IP publik, dan solusi bisnis lainnya untuk mendukung perkembangan usaha Anda.',
                ],
            ];
            foreach ($services as $idx => $s) {
                Service::create([
                    'title' => $s['title'],
                    'desc' => $s['desc'],
                    'sort_order' => $idx + 1,
                ]);
            }
        }

        // 5. Coverage Areas
        $areas = [
            'Mustikajaya',
            'Mutiara Gading Timur Mustikajaya',
            'Pondok Timur Indah',
            'Dukuh Zamrud',
            'Jatimulya',
            'Kodam Mustikajaya',
            'Cinyosog Setu',
            'Bekasi Timur Regency',
            'Grand Recident Setu',
            'Graha Harapan Mustikajaya',
            'Dan Sekitarnya',
        ];
        foreach ($areas as $idx => $area) {
            CoverageArea::updateOrCreate(
                ['name' => $area],
                ['sort_order' => $idx + 1]
            );
        }

        // 6. Portfolio
        if (Portfolio::count() === 0) {
            $portfolios = [
                [
                    'tag' => 'Enterprise',
                    'title' => 'Dedicated Server Indonesia',
                    'desc' => 'Server uptime tinggi di data center lokal Indonesia untuk kebutuhan skala enterprise, website korporat, dan database aplikasi mission-critical.',
                ],
                [
                    'tag' => 'Home & Small Office',
                    'title' => 'Individual Solutions',
                    'desc' => 'Dukungan IT Solution komprehensif didukung tenaga ahli lapangan berdedikasi untuk instalasi LAN, WiFi extender, dan penataan jaringan rumah.',
                ],
                [
                    'tag' => 'Corporate & SME',
                    'title' => 'Internet Solutions',
                    'desc' => 'Koneksi dedicated 1:1 simetris berkecepatan tinggi dengan SLA resmi dan jaminan bandwidth prima untuk sektor korporasi dan industri.',
                ],
                [
                    'tag' => 'IoT & Smart System',
                    'title' => 'Installation Solutions',
                    'desc' => 'Solusi instalasi IoT, Smart Home, kamera CCTV berbasis IP, dan sistem otomasi jaringan pintar untuk rumah tinggal maupun lingkungan perusahaan.',
                ],
            ];
            foreach ($portfolios as $idx => $p) {
                Portfolio::create([
                    'tag' => $p['tag'],
                    'title' => $p['title'],
                    'desc' => $p['desc'],
                    'photo' => null,
                    'sort_order' => $idx + 1,
                ]);
            }
        }

        // 7. FAQs
        if (Faq::count() === 0) {
            $faqs = [
                ['q' => 'Berapa biaya pemasangan?', 'a' => 'GRATIS, sudah termasuk instalasi dan kabel fiber standar pemasangan.'],
                ['q' => 'Alat apa saja yang didapat?', 'a' => 'GRATIS Pinjam Modem Fiber / ONT + Router WiFi selama berlangganan.'],
                ['q' => 'Apakah harus beli modem sendiri?', 'a' => 'Tidak, semua dipinjamkan GRATIS selama berlangganan sehingga pelanggan tidak perlu beli modem sendiri.'],
                ['q' => 'Berapa lama pemasangan?', 'a' => 'Pemasangan 1x24 Jam setelah daftar dan area tercover oleh jaringan aryaka network.'],
                ['q' => 'Area mana saja yang tercover?', 'a' => 'Cek di Cek Coverage / Cek Area pada halaman Beranda untuk area Mustikajaya, Setu, Bekasi Timur, dan sekitarnya.'],
                ['q' => 'Bagaimana cara daftar?', 'a' => 'Klik tombol DAFTAR DISINI pada paket pilihan Anda, isi formulir di /daftar, lalu Admin akan hubungi via WA.'],
                ['q' => 'Apakah ada kontrak / minimal berlangganan?', 'a' => 'Layanan berlangganan bulanan dengan ketentuan peminjaman perangkat yang berlaku di aryaka network.'],
                ['q' => 'Kalau berhenti berlangganan, alat bagaimana?', 'a' => 'Alat wajib dikembalikan ke Aryaka Network dalam kondisi baik apabila pelanggan berhenti berlangganan.'],
                ['q' => 'Bagaimana cara bayar?', 'a' => 'Pembayaran dilakukan melalui transfer bank / metode resmi sesuai informasi tagihan dari Admin.'],
                ['q' => 'Kalau internet gangguan, lapor kemana?', 'a' => 'Hubungi CS via WA di 0857-7229-9332 atau WA Pendaftaran 0812-9813-0365.'],
            ];
            foreach ($faqs as $idx => $f) {
                Faq::create([
                    'question' => $f['q'],
                    'answer' => $f['a'],
                    'sort_order' => $idx + 1,
                ]);
            }
        }

        // 8. Vouchers
        Voucher::updateOrCreate(
            ['code' => 'MERDEKA50'],
            [
                'discount' => 'Diskon Biaya Layanan Rp 50 Ribu',
                'expiry' => '31/12/2026',
                'status' => 'aktif',
            ]
        );

        // 9. Sample Registration (from original storage.ts)
        Registration::updateOrCreate(
            ['reg_code' => 'REG-201'],
            [
                'nama' => 'Budi Santoso',
                'hp' => '081290001122',
                'area' => 'Kodam Mustikajaya',
                'paket' => 'PAKET PLUS - 20 Mbps - Rp 165 Ribu / Bulan',
                'voucher' => null,
                'coords' => '-6.314500, 107.018500',
                'map_link' => 'https://www.google.com/maps?q=-6.314500,107.018500&hl=id',
                'alamat' => 'Jl. Kodam Raya No. 12, Mustikajaya, Bekasi',
                'photos' => [],
                'photo_names' => [],
                'status' => 'Baru',
                'waktu' => '30 Nov 2026, 09:15 WIB',
                'registered_at' => now(),
            ]
        );

        // 10. Sample Chat Log
        ChatLog::updateOrCreate(
            ['chat_code' => 'CHAT-101'],
            [
                'channel' => 'CS AI',
                'sender' => 'Pengunjung Web',
                'question' => 'Paket internetnya apa saja dan apakah ada biaya pasang?',
                'answer' => 'Kami punya PAKET LITE (15 Mbps - Rp 150 Ribu/Bulan), PAKET PLUS (20 Mbps - Rp 165 Ribu/Bulan), dan PAKET PRO (30 Mbps - Rp 220 Ribu/Bulan). Semua GRATIS Biaya Pemasangan kak.',
                'replied' => false,
                'admin_reply' => null,
                'waktu' => '30 Nov 2026, 10:02 WIB',
            ]
        );

        // 11. Sample Activity Log
        ActivityLog::updateOrCreate(
            ['log_code' => 'LOG-001'],
            [
                'actor' => 'Admin',
                'action' => 'Inisialisasi sistem aryaka network',
                'time_label' => '30 Nov 2026, 08:00 WIB',
            ]
        );
    }
}
