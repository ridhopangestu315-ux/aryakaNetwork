# MIGRATION AUDIT — Aryaka Network (React + Vite -> Laravel + Blade)

Tanggal Audit: 2026-12-04
Repository: `D:\INFORMATIKA\Project\aryakaNetwork`
Branch Aktif: `laravel`
Environment Terdeteksi:
- PHP: `8.3.30` (Laragon, extensions: `pdo_mysql`, `pdo_sqlite`, `gd`, `fileinfo`, `mbstring`, `openssl`, `curl`, `intl`, `bcmath`, `exif`)
- Composer: `2.11.3`
- Node.js: `v24.22.1` / npm: `11.19.1`
- MySQL: `C:\laragon\bin\mysql\mysql-8.4.3-winx64`

---

## 1. Inventaris Halaman (`src/pages`)

| No | Route React | Komponen React | Target Route Laravel | Controller / Method | Deskripsi & Fitur Utama |
|----|-------------|----------------|----------------------|---------------------|-------------------------|
| 1 | `/` | `HomePage.tsx` | `/` (`home`) | `HomeController@index` | Hero wave, 3 keunggulan, kartu Mengenal Kami, daftar Paket Internet (`#paket`, preselect ke `/daftar`), CTA Cek Area |
| 2 | `/tentang-kami` | `AboutPage.tsx` | `/tentang-kami` (`about`) | `PageController@about` | Hero, profil perusahaan (PT Aryaka Lintas Media), grid 6 layanan (`services`) |
| 3 | `/layanan` | `ServicesPage.tsx` | `/layanan` (`services`) | `PageController@services` | Hero, grid portfolio layanan dengan foto opsional & tombol konsultasi WhatsApp |
| 4 | `/cek-area` | `CekAreaPage.tsx` | `/cek-area` (`cek-area`) | `CekAreaController@index` & `check` | Dropdown area dari database, pengecekan coverage (tercover / belum tercover / kosong), CTA daftar & WA manual |
| 5 | `/cek-perangkat` | `CekPerangkatPage.tsx` | `/cek-perangkat` (`cek-perangkat`) | `PageController@cekPerangkat` | 3 kategori perangkat (`1-3`, `4-6`, `7+`), dropdown & input angka sinkron, kalkulator rekomendasi paket (`LITE`/`PLUS`/`PRO`), preselect ke `/daftar` |
| 6 | `/speedtest` | `SpeedtestPage.tsx` | `/speedtest` (`speedtest`) | `SpeedtestController@index`, `ping`, `download`, `upload` | Uji kecepatan Download, Upload, dan Ping nyata berbasis endpoint Laravel + progress bar |
| 7 | `/info` | `InfoLengkapPage.tsx` | `/info` (`info`) | `PageController@info` | 4 kartu informasi: Promo Layanan, Pengumuman & Gangguan, Jam Operasional & Pemasangan, Voucher & Update Layanan |
| 8 | `/faq` | `FaqPage.tsx` | `/faq` (`faq`) | `PageController@faq` | Daftar FAQ dinamis dalam format accordion interaktif |
| 9 | `/daftar` | `DaftarPage.tsx` | `/daftar` (`daftar`, `daftar.store`, `api.voucher.check`) | `RegistrationController@create`, `store`, `checkVoucher` | Formulir pendaftaran lengkap, validasi voucher real-time, pin lokasi Google Maps + Geolocation + Nominatim search, upload 1-3 foto depan rumah, simpan ke DB & Storage, generate link WhatsApp |
| 10 | `/admin` | `AdminPage.tsx` | `/admin/login`, `/admin/*` | `Admin\AuthController`, `Admin\DashboardController`, `Admin\RegistrationController`, `Admin\ChatController`, `Admin\WebsiteController`, `Admin\PromoController`, `Admin\VoucherController`, `Admin\ActivityLogController`, `Admin\AccountController`, `Admin\LogoController` | Login/logout terproteksi Auth & Role Middleware, 10 tab pengelolaan lengkap |

---

## 2. Inventaris Komponen (`src/components`)

| Komponen React | Target Blade Component | Keterangan |
|----------------|------------------------|------------|
| `Header.tsx` | `resources/views/components/navbar.blade.php` | Sticky header, brand logo dinamis, menu desktop & mobile, dropdown `Info Kami`, tombol `Daftar`, `Admin`, dan `Theme Switcher` (Dark/Light Mode) |
| `Footer.tsx` | `resources/views/components/footer.blade.php` | 3 kolom footer (`aryaka-logo-white.png`, Alamat Kantor Pusat + Maps, Kontak & Operasional), copyright dinamis, memuat `floating-widgets` |
| `FloatingWidgets.tsx` | `resources/views/components/floating-widgets.blade.php` | Widget `Tanya CS` + WhatsApp FAB, auto-dock di footer pada mobile, dialog chat CS AI terhubung ke endpoint Laravel `/api/chat` |
| `InfoSubNav.tsx` | `resources/views/components/info-sub-nav.blade.php` | Tombol kembali ke beranda, breadcrumb path, 5 pill navigasi halaman Info Kami |

---

## 3. Audit State, Context, & LocalStorage (`src/context/AppContext.tsx`, `src/lib/storage.ts`)

Seluruh 10 key `localStorage` pada versi React akan dimigrasikan ke arsitektur backend Laravel + MySQL + Session:

| Key Lama (`localStorage`) | Target Penyimpanan Laravel |
|---------------------------|----------------------------|
| `aryaka_registrations_v2` | Tabel `registrations` + file foto di `storage/app/public/registrations/` |
| `aryaka_chat_logs_v2` | Tabel `chat_logs` |
| `aryaka_admin_creds_v2` & `aryaka_staff_accounts_v2` | Tabel `users` (dengan kolom `username`, `email`, `password` ter-hash Bcrypt, `role`: `Admin Penuh` / `Hanya Lihat Pendaftar`, `is_primary_admin`) |
| `aryaka_admin_logged_in_v2` | Laravel Session Authentication (`auth` middleware) |
| `aryaka_ai_settings_v2` | Tabel `site_settings` (key `ai_settings`) |
| `aryaka_site_config_v2` (infoBar, dashboardInfo, promo, pengumuman, about, contact) | Tabel `site_settings` |
| `aryaka_site_config_v2` (pakets) | Tabel `packages` |
| `aryaka_site_config_v2` (services) | Tabel `services` |
| `aryaka_site_config_v2` (areas) | Tabel `coverage_areas` |
| `aryaka_site_config_v2` (portfolio) | Tabel `portfolios` (+ foto di `storage/app/public/portfolio/`) |
| `aryaka_site_config_v2` (faq) | Tabel `faqs` |
| `aryaka_vouchers_v2` | Tabel `vouchers` |
| `aryaka_activity_logs_v2` | Tabel `activity_logs` |
| `aryaka_brand_logo_v2` | Tabel `site_settings` (key `brand_logo`) + file di `storage/app/public/brand/` |

---

## 4. Audit Aset (`public/`, `src/assets/`, `uploads/`)

- `public/favicon.ico`, `favicon-16x16.png`, `favicon-32x32.png`, `favicon.svg`, `apple-touch-icon.png`: Dipertahankan di folder `public/` Laravel.
- `src/assets/images/brand/aryaka-logo.png` -> Disalin ke `public/images/brand/aryaka-logo.png`.
- `src/assets/images/brand/aryaka-logo-white.png` -> Disalin ke `public/images/brand/aryaka-logo-white.png`.
- `uploads/` (7 file PNG): Dipertahankan utuh tanpa dihapus.

---

## 5. Audit Design System (`src/index.css`)

- Font: `Plus Jakarta Sans` (weights 400, 500, 600, 700, 800) via Google Fonts.
- Warna kustom Tailwind v4 `@theme`:
  - `--color-navy: #0B192C`
  - `--color-navy-dark: #071220`
  - `--color-navy-soft: #13294B`
  - `--color-brand-blue: #2563EB`
  - `--color-brand-blue-dark: #1D4ED8`
- Utilitas khusus: `.hero-grid-pattern`, `.hero-wave`, `.surface-glow`, `.support-widgets`, `.support-chat`, `.thin-scrollbar`, `@keyframes fadeSlideUp`.
- Penambahan Dark Mode: Tailwind v4 `@custom-variant dark (&:where(.dark, .dark *));` dengan inline anti-FOUC script di `<head>` dan persistensi di `localStorage` (`aryaka_theme`).

---

## 6. Strategi Migrasi

1. **Setup Laravel 12** ke direktori temporary lalu menyalin struktur inti Laravel ke root `D:\INFORMATIKA\Project\aryakaNetwork` tanpa menimpa aset `public/` yang ada dan tanpa menghapus folder `src/` maupun `uploads/` hingga verifikasi selesai.
2. **Konfigurasi Database MySQL** (`.env` mengarah ke Laragon MySQL `aryaka_network`) beserta seluruh migration, Eloquent model, dan seeder yang memuat 100% data asli dari `src/lib/storage.ts`.
3. **Migrasi Design System** ke `resources/css/app.css` + `resources/js/app.js` + `vite.config.js` menggunakan Tailwind CSS v4 & `@tailwindcss/vite` + `laravel-vite-plugin`.
4. **Migrasi Seluruh Halaman Publik** ke Blade dengan konsistensi visual pixel-level, fitur Cek Area, Cek Perangkat, Speedtest real-throughput, Formulir Pendaftaran dengan upload file & peta, serta CS AI Floating Widget.
5. **Migrasi Dashboard Admin** dengan autentikasi Laravel Auth, Role Authorization (`Admin Penuh` vs `Hanya Lihat Pendaftar`), CSRF protection, semua 10 tab pengelolaan, Export CSV, dan Backup JSON.
6. **Pengujian Menyeluruh** (PHPUnit Feature tests untuk semua route, form, validasi, auth, CRUD admin, dan build aset Vite) serta dokumentasi akhir di `MIGRATION_REPORT.md`.
