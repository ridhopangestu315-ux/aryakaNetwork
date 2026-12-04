<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Layanan;
use App\Models\PaketLayanan;
use App\Models\PengaturanSitus;
use App\Models\Portofolio;
use App\Models\Voucher;
use App\Models\WilayahCakupan;
use App\Services\SiteConfigService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Pengaturan Situs (idempotent via kunci_pengaturan)
        PengaturanSitus::setJson('info_bar', SiteConfigService::DEFAULT_INFO_BAR, 'tampilan', 'Pengaturan info bar');
        PengaturanSitus::setJson('dashboard_info', SiteConfigService::DEFAULT_DASHBOARD_INFO, 'tampilan', 'Pengaturan info dashboard');
        PengaturanSitus::setJson('promo', SiteConfigService::DEFAULT_PROMO, 'konten', 'Promo beranda');
        PengaturanSitus::setJson('pengumuman', SiteConfigService::DEFAULT_PENGUMUMAN, 'konten', 'Pengumuman layanan');
        PengaturanSitus::setJson('about', SiteConfigService::DEFAULT_ABOUT, 'konten', 'Tentang perusahaan');
        PengaturanSitus::setJson('contact', SiteConfigService::DEFAULT_CONTACT, 'kontak', 'Kontak & footer');
        PengaturanSitus::setJson('ai_settings', SiteConfigService::DEFAULT_AI_SETTINGS, 'ai', 'Pengaturan CS AI');

        // 2. Paket Layanan (LITE, PLUS, PRO — idempotent via kode_paket)
        $packages = [
            [
                'kode_paket' => 'LITE',
                'nama_paket' => 'PAKET LITE',
                'slug' => 'paket-lite',
                'label_kecepatan' => 'Up to 15 Mbps',
                'kecepatan_unduh' => 15,
                'kecepatan_unggah' => 15,
                'label_harga' => 'Rp 150 Ribu / Bulan',
                'harga_bulanan' => 150000,
                'biaya_pemasangan' => 0,
                'nilai_formulir' => 'PAKET LITE - 15 Mbps - Rp 150 Ribu / Bulan',
                'deskripsi' => 'Pas untuk 1-3 orang, sosmed & streaming lancar.',
                'perangkat' => 'GRATIS Pinjam Modem Fiber / ONT + Router WiFi selama berlangganan.',
                'unggulan' => false,
                'status_aktif' => true,
                'urutan_tampilan' => 1,
            ],
            [
                'kode_paket' => 'PLUS',
                'nama_paket' => 'PAKET PLUS',
                'slug' => 'paket-plus',
                'label_kecepatan' => 'Up to 20 Mbps',
                'kecepatan_unduh' => 20,
                'kecepatan_unggah' => 20,
                'label_harga' => 'Rp 165 Ribu / Bulan',
                'harga_bulanan' => 165000,
                'biaya_pemasangan' => 0,
                'nilai_formulir' => 'PAKET PLUS - 20 Mbps - Rp 165 Ribu / Bulan',
                'deskripsi' => 'Pas untuk keluarga, belajar online & streaming bareng.',
                'perangkat' => 'GRATIS Pinjam Modem Fiber / ONT + Router WiFi selama berlangganan.',
                'unggulan' => true,
                'status_aktif' => true,
                'urutan_tampilan' => 2,
            ],
            [
                'kode_paket' => 'PRO',
                'nama_paket' => 'PAKET PRO',
                'slug' => 'paket-pro',
                'label_kecepatan' => 'Up to 30 Mbps',
                'kecepatan_unduh' => 30,
                'kecepatan_unggah' => 30,
                'label_harga' => 'Rp 220 Ribu / Bulan',
                'harga_bulanan' => 220000,
                'biaya_pemasangan' => 0,
                'nilai_formulir' => 'PAKET PRO - 30 Mbps - Rp 220 Ribu / Bulan',
                'deskripsi' => 'Pas untuk banyak perangkat, game & streaming 4K.',
                'perangkat' => 'GRATIS Pinjam Modem Fiber / ONT + Router WiFi selama berlangganan.',
                'unggulan' => false,
                'status_aktif' => true,
                'urutan_tampilan' => 3,
            ],
        ];
        foreach ($packages as $pk) {
            PaketLayanan::updateOrCreate(['kode_paket' => $pk['kode_paket']], $pk);
        }

        // 3. Layanan Perusahaan (idempotent via slug)
        $services = [
            [
                'nama_layanan' => 'Layanan Internet Berkecepatan Tinggi',
                'deskripsi' => 'Nikmati koneksi internet tanpa hambatan dengan kecepatan tinggi yang mendukung aktivitas online Anda, seperti streaming, gaming, atau bekerja dari rumah dengan lancar.',
            ],
            [
                'nama_layanan' => 'Cakupan Jaringan Luas dan Stabil',
                'deskripsi' => 'Kami menyediakan jaringan internet yang luas dan stabil, mencakup berbagai daerah untuk memastikan semua pelanggan mendapatkan koneksi terbaik kapan saja dan di mana saja.',
            ],
            [
                'nama_layanan' => 'Paket Internet yang Fleksibel',
                'deskripsi' => 'Pilih paket internet sesuai kebutuhan Anda, baik untuk rumah tangga, bisnis, maupun kebutuhan khusus. Semua tersedia dengan harga terjangkau tanpa kompromi kualitas.',
            ],
            [
                'nama_layanan' => 'Dukungan Pelanggan 24/7',
                'deskripsi' => 'Kami hadir untuk mendukung Anda kapan saja dengan layanan pelanggan yang siap membantu, mulai dari instalasi, troubleshooting, hingga kebutuhan teknis lainnya.',
            ],
            [
                'nama_layanan' => 'Teknologi Terkini untuk Masa Depan',
                'deskripsi' => 'Kami menggunakan teknologi internet terbaru yang memastikan pengalaman online Anda selalu optimal, menghadirkan solusi inovatif untuk kebutuhan digital masa depan.',
            ],
            [
                'nama_layanan' => 'Layanan Tambahan untuk Kemudahan Anda',
                'deskripsi' => 'Selain internet, kami juga menyediakan layanan tambahan seperti hosting, IP publik, dan solusi bisnis lainnya untuk mendukung perkembangan usaha Anda.',
            ],
        ];
        foreach ($services as $idx => $s) {
            $slug = Str::slug($s['nama_layanan']);
            Layanan::updateOrCreate(
                ['nama_layanan' => $s['nama_layanan']],
                [
                    'slug' => $slug,
                    'deskripsi' => $s['deskripsi'],
                    'status_aktif' => true,
                    'urutan_tampilan' => $idx + 1,
                ]
            );
        }

        // 4. Wilayah Cakupan (idempotent via nama_wilayah)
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
            WilayahCakupan::updateOrCreate(
                ['nama_wilayah' => $area],
                [
                    'status_cakupan' => 'tercover',
                    'status_aktif' => true,
                    'urutan_tampilan' => $idx + 1,
                ]
            );
        }

        // 5. Portofolio (idempotent via slug)
        $portfolios = [
            [
                'kategori_tag' => 'Enterprise',
                'judul' => 'Dedicated Server Indonesia',
                'deskripsi' => 'Server uptime tinggi di data center lokal Indonesia untuk kebutuhan skala enterprise, website korporat, dan database aplikasi mission-critical.',
            ],
            [
                'kategori_tag' => 'Home & Small Office',
                'judul' => 'Individual Solutions',
                'deskripsi' => 'Dukungan IT Solution komprehensif didukung tenaga ahli lapangan berdedikasi untuk instalasi LAN, WiFi extender, dan penataan jaringan rumah.',
            ],
            [
                'kategori_tag' => 'Corporate & SME',
                'judul' => 'Internet Solutions',
                'deskripsi' => 'Koneksi dedicated 1:1 simetris berkecepatan tinggi dengan SLA resmi dan jaminan bandwidth prima untuk sektor korporasi dan industri.',
            ],
            [
                'kategori_tag' => 'IoT & Smart System',
                'judul' => 'Installation Solutions',
                'deskripsi' => 'Solusi instalasi IoT, Smart Home, kamera CCTV berbasis IP, dan sistem otomasi jaringan pintar untuk rumah tinggal maupun lingkungan perusahaan.',
            ],
        ];
        foreach ($portfolios as $idx => $p) {
            $slug = Str::slug($p['judul']);
            Portofolio::updateOrCreate(
                ['judul' => $p['judul']],
                [
                    'slug' => $slug,
                    'kategori_tag' => $p['kategori_tag'],
                    'deskripsi' => $p['deskripsi'],
                    'status_publikasi' => true,
                    'urutan_tampilan' => $idx + 1,
                ]
            );
        }

        // 6. FAQ (idempotent via pertanyaan)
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
            Faq::updateOrCreate(
                ['pertanyaan' => $f['q']],
                [
                    'jawaban' => $f['a'],
                    'kategori' => 'Umum',
                    'status_aktif' => true,
                    'urutan_tampilan' => $idx + 1,
                ]
            );
        }

        // 7. Voucher Contoh (idempotent via kode_voucher)
        Voucher::updateOrCreate(
            ['kode_voucher' => 'MERDEKA50'],
            [
                'deskripsi' => 'Diskon Biaya Layanan Rp 50 Ribu',
                'jenis_diskon' => 'nominal',
                'nilai_diskon' => 50000,
                'minimal_transaksi' => 0,
                'berlaku_label' => '31/12/2026',
                'status_label' => 'aktif',
                'status_aktif' => true,
            ]
        );
    }
}
