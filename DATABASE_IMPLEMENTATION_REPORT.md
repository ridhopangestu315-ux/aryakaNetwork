# DATABASE IMPLEMENTATION REPORT — Aryaka Network

Tanggal Implementasi: 2026-12-04
Repository: `D:\INFORMATIKA\Project\aryakaNetwork`
Branch Git: `laravel`
Nama Database: `aryaka_network`
DBMS: MySQL 8.4.3 (Laragon, InnoDB, `utf8mb4_unicode_ci`)

---

## 1. Ringkasan Refactor Database

Seluruh 11 tabel domain aplikasi Aryaka Network beserta kolom, model Eloquent, autentikasi Laravel, controller, service, seeder, factory, view Blade, export CSV, backup JSON, dan feature test telah direfaktor menjadi **Bahasa Indonesia (`snake_case`)** melalui migrasi maju yang aman (`2026_12_04_100000_refactor_schema_to_indonesian`) tanpa `migrate:fresh` maupun `db:wipe`. Seluruh data lama dipertahankan 100%.

---

## 2. Daftar Tabel Bahasa Indonesia & Jumlah Data Terverifikasi

| No | Tabel Lama | Tabel Baru (Indonesia) | Model Eloquent | Jumlah Baris (MySQL) |
|----|------------|------------------------|----------------|----------------------|
| 1 | `users` | `pengguna` | `App\Models\Pengguna` | 1 |
| 2 | `site_settings` | `pengaturan_situs` | `App\Models\PengaturanSitus` | 7 |
| 3 | `packages` | `paket_layanan` | `App\Models\PaketLayanan` | 3 |
| 4 | `services` | `layanan` | `App\Models\Layanan` | 6 |
| 5 | `coverage_areas` | `wilayah_cakupan` | `App\Models\WilayahCakupan` | 11 |
| 6 | `portfolios` | `portofolio` | `App\Models\Portofolio` | 4 |
| 7 | `faqs` | `faq` | `App\Models\Faq` | 10 |
| 8 | `vouchers` | `voucher` | `App\Models\Voucher` | 1 |
| 9 | `registrations` | `pendaftaran` | `App\Models\Pendaftaran` | 1 |
| 10 | `chat_logs` | `riwayat_chat` | `App\Models\RiwayatChat` | 1 |
| 11 | `activity_logs` | `log_aktivitas` | `App\Models\LogAktivitas` | 1 |

*(Tabel infrastruktur bawaan Laravel: `migrations`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `password_reset_tokens` tetap dipertahankan sesuai standar framework.)*

---

## 3. Skema Kolom, Tipe Data, Primary Key, Foreign Key & Index

### 3.1 `pengguna`
- **PK**: `id` (`bigint unsigned`)
- **Kolom**:
  - `nama` (`varchar(255)`)
  - `nama_pengguna` (`varchar(255)`, nullable, **UNIQUE**)
  - `email` (`varchar(255)`, **UNIQUE**)
  - `kata_sandi` (`varchar(255)`, Bcrypt hash — dikonfigurasi via `getAuthPasswordName() => 'kata_sandi'`)
  - `peran` (`varchar(255)`, default `'Admin Penuh'`, **INDEX**)
  - `admin_utama` (`tinyint(1)` / boolean, default `0`)
  - `email_terverifikasi_pada` (`timestamp`, nullable)
  - `token_pengguna` (`varchar(100)`, nullable — dikonfigurasi via `getRememberTokenName() => 'token_pengguna'`)
  - `created_at`, `updated_at` (`timestamp`)

### 3.2 `pengaturan_situs`
- **PK**: `id`
- **Kolom**:
  - `kunci_pengaturan` (`varchar(255)`, **UNIQUE**)
  - `nilai_pengaturan` (`longtext`, nullable)
  - `kelompok_pengaturan` (`varchar(60)`, default `'umum'`, **INDEX**)
  - `jenis_nilai` (`varchar(30)`, default `'json'`)
  - `deskripsi` (`varchar(255)`, nullable)
  - `created_at`, `updated_at`

### 3.3 `paket_layanan`
- **PK**: `id`
- **Kolom**:
  - `kode_paket` (`varchar(255)`, **UNIQUE**)
  - `nama_paket` (`varchar(255)`)
  - `slug` (`varchar(255)`, nullable, **UNIQUE**)
  - `deskripsi` (`text`, nullable)
  - `label_kecepatan` (`varchar(255)`)
  - `kecepatan_unduh` (`int unsigned`, default `0`)
  - `kecepatan_unggah` (`int unsigned`, default `0`)
  - `label_harga` (`varchar(255)`)
  - `harga_bulanan` (`decimal(12,2)`, default `0.00`)
  - `biaya_pemasangan` (`decimal(12,2)`, default `0.00`)
  - `nilai_formulir` (`varchar(255)`)
  - `perangkat` (`text`, nullable)
  - `unggulan` (`tinyint(1)` / boolean, default `0`)
  - `status_aktif` (`tinyint(1)` / boolean, default `1`, **INDEX**)
  - `urutan_tampilan` (`int unsigned`, default `0`)
  - `created_at`, `updated_at`

### 3.4 `layanan`
- **PK**: `id`
- **Kolom**:
  - `nama_layanan` (`varchar(255)`)
  - `slug` (`varchar(255)`, nullable, **UNIQUE**)
  - `deskripsi` (`text`)
  - `ikon` (`varchar(80)`, nullable)
  - `gambar` (`varchar(255)`, nullable)
  - `status_aktif` (`tinyint(1)` / boolean, default `1`, **INDEX**)
  - `urutan_tampilan` (`int unsigned`, default `0`)
  - `created_at`, `updated_at`

### 3.5 `wilayah_cakupan`
- **PK**: `id`
- **Kolom**:
  - `nama_wilayah` (`varchar(255)`, **UNIQUE**)
  - `provinsi`, `kota`, `kecamatan`, `kelurahan` (`varchar(100)`, nullable)
  - `alamat` (`text`, nullable)
  - `latitude`, `longitude` (`decimal(10,7)`, nullable)
  - `status_cakupan` (`varchar(30)`, default `'tercover'`, **INDEX**)
  - `catatan` (`text`, nullable)
  - `status_aktif` (`tinyint(1)` / boolean, default `1`, **INDEX**)
  - `urutan_tampilan` (`int unsigned`, default `0`)
  - `created_at`, `updated_at`

### 3.6 `portofolio`
- **PK**: `id`
- **Kolom**:
  - `kategori_tag` (`varchar(255)`)
  - `judul` (`varchar(255)`)
  - `slug` (`varchar(255)`, nullable, **UNIQUE**)
  - `deskripsi` (`text`)
  - `gambar` (`varchar(255)`, nullable)
  - `lokasi` (`varchar(150)`, nullable)
  - `tanggal_proyek` (`date`, nullable)
  - `status_publikasi` (`tinyint(1)` / boolean, default `1`, **INDEX**)
  - `urutan_tampilan` (`int unsigned`, default `0`)
  - `created_at`, `updated_at`

### 3.7 `faq`
- **PK**: `id`
- **Kolom**:
  - `pertanyaan` (`varchar(255)`)
  - `jawaban` (`text`)
  - `kategori` (`varchar(80)`, default `'Umum'`, **INDEX**)
  - `status_aktif` (`tinyint(1)` / boolean, default `1`, **INDEX**)
  - `urutan_tampilan` (`int unsigned`, default `0`)
  - `created_at`, `updated_at`

### 3.8 `voucher`
- **PK**: `id`
- **Kolom**:
  - `kode_voucher` (`varchar(255)`, **UNIQUE**)
  - `deskripsi` (`varchar(255)`)
  - `jenis_diskon` (`varchar(30)`, default `'nominal'`)
  - `nilai_diskon` (`decimal(12,2)`, default `0.00`)
  - `minimal_transaksi` (`decimal(12,2)`, default `0.00`)
  - `maksimal_diskon` (`decimal(12,2)`, nullable)
  - `batas_penggunaan` (`int unsigned`, nullable)
  - `jumlah_penggunaan` (`int unsigned`, default `0`)
  - `berlaku_label` (`varchar(255)`, nullable)
  - `mulai_berlaku_pada`, `berakhir_pada` (`timestamp`, nullable)
  - `status_label` (`varchar(20)`, default `'aktif'`, **INDEX**)
  - `status_aktif` (`tinyint(1)` / boolean, default `1`, **INDEX**)
  - `created_at`, `updated_at`

### 3.9 `pendaftaran`
- **PK**: `id`
- **FK**:
  - `paket_layanan_id` -> `paket_layanan.id` (`ON DELETE SET NULL`)
  - `ditinjau_oleh` -> `pengguna.id` (`ON DELETE SET NULL`)
- **Kolom**:
  - `nomor_pendaftaran` (`varchar(255)`, **UNIQUE**)
  - `nama_pelanggan` (`varchar(255)`, **INDEX**)
  - `email` (`varchar(150)`, nullable)
  - `nomor_telepon` (`varchar(50)`, **INDEX**)
  - `nomor_identitas` (`varchar(50)`, nullable)
  - `paket_layanan_id` (`bigint unsigned`, nullable, **FK**)
  - `wilayah` (`varchar(255)`, **INDEX**)
  - `paket_label` (`varchar(255)`)
  - `alamat_pemasangan` (`text`)
  - `provinsi`, `kota`, `kecamatan`, `kelurahan` (`varchar(100)`, nullable)
  - `koordinat` (`varchar(255)`, nullable)
  - `latitude`, `longitude` (`decimal(10,7)`, nullable)
  - `tautan_peta` (`text`, nullable)
  - `kode_voucher` (`varchar(255)`, nullable)
  - `foto_rumah` (`json`, nullable)
  - `nama_foto` (`json`, nullable)
  - `catatan_pemasangan` (`text`, nullable)
  - `status_pendaftaran` (`varchar(50)`, default `'Baru'`, **INDEX**)
  - `waktu_label` (`varchar(255)`, nullable)
  - `terdaftar_pada` (`timestamp`, nullable, **INDEX**)
  - `ditinjau_oleh` (`bigint unsigned`, nullable, **FK**)
  - `ditinjau_pada` (`timestamp`, nullable)
  - `created_at`, `updated_at`

### 3.10 `riwayat_chat`
- **PK**: `id`
- **FK**: `pengguna_id` -> `pengguna.id` (`ON DELETE SET NULL`)
- **Kolom**:
  - `id_sesi` (`varchar(255)`, **UNIQUE**)
  - `pengguna_id` (`bigint unsigned`, nullable, **FK**)
  - `kanal` (`varchar(40)`, default `'CS AI'`)
  - `jenis_pengirim` (`varchar(255)`)
  - `pesan` (`text`)
  - `jawaban_otomatis` (`text`, nullable)
  - `sudah_dibalas` (`tinyint(1)` / boolean, default `0`, **INDEX**)
  - `balasan_admin` (`text`, nullable)
  - `waktu_label` (`varchar(255)`, nullable)
  - `metadata` (`json`, nullable)
  - `created_at`, `updated_at`

### 3.11 `log_aktivitas`
- **PK**: `id`
- **FK**: `pengguna_id` -> `pengguna.id` (`ON DELETE SET NULL`)
- **Kolom**:
  - `kode_log` (`varchar(255)`, **UNIQUE**)
  - `pengguna_id` (`bigint unsigned`, nullable, **FK**)
  - `pelaku` (`varchar(255)`)
  - `jenis_aktivitas` (`varchar(80)`, default `'umum'`, **INDEX**)
  - `deskripsi_aktivitas` (`text`)
  - `waktu_label` (`varchar(255)`, nullable)
  - `alamat_ip` (`varchar(45)`, nullable)
  - `user_agent` (`text`, nullable)
  - `metadata` (`json`, nullable)
  - `created_at`, `updated_at`

---

## 4. Relasi Eloquent

- `Pendaftaran::paketLayanan()` -> `belongsTo(PaketLayanan::class, 'paket_layanan_id')`
- `Pendaftaran::peninjau()` -> `belongsTo(Pengguna::class, 'ditinjau_oleh')`
- `PaketLayanan::pendaftaran()` -> `hasMany(Pendaftaran::class, 'paket_layanan_id')`
- `Pengguna::logAktivitas()` -> `hasMany(LogAktivitas::class, 'pengguna_id')`
- `Pengguna::pendaftaranDitinjau()` -> `hasMany(Pendaftaran::class, 'ditinjau_oleh')`
- `Pengguna::riwayatChat()` -> `hasMany(RiwayatChat::class, 'pengguna_id')`
- `RiwayatChat::pengguna()` -> `belongsTo(Pengguna::class, 'pengguna_id')`
- `LogAktivitas::pengguna()` -> `belongsTo(Pengguna::class, 'pengguna_id')`

---

## 5. Status Migration & Hasil Pengujian

| Pengujian | Status | Detail |
|-----------|--------|--------|
| `php artisan migrate --force` | **PASS** | `2026_12_04_100000_refactor_schema_to_indonesian` sukses pada batch `[2]` |
| `php artisan migrate:status` | **PASS** | Seluruh 7 migration berstatus `Ran` |
| `composer validate --no-check-publish` | **PASS** | `./composer.json is valid` |
| `php artisan optimize:clear` | **PASS** | Config, cache MySQL, compiled, events, routes, views bersih |
| `php artisan route:list --except-vendor` | **PASS** | 52 route publik, API, dan admin terdaftar normal |
| `php artisan test` | **PASS** | **11 passed (96 assertions)** termasuk relasi `paketLayanan`, autentikasi `pengguna`/`kata_sandi`, upload foto, voucher, wilayah cakupan, chat, status pendaftaran, export CSV, backup JSON, dan otorisasi staff |
| `npm run build` | **PASS** | Vite build sukses dalam 1.09s (`app-BcSOi7St.css` 49.90 kB, `app-Dp5cAQqk.js` 115.64 kB) |

---

## 6. Backup & Prosedur Pemulihan

- **Lokasi Backup Pra-Refactor**: `storage/app/private/backups/aryaka_network_pre_refactor_20261204.sql` (68.076 byte, diabaikan dari Git).
- **Prosedur Pemulihan (jika diperlukan)**:
  ```powershell
  & "C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe" -u root aryaka_network < "storage\app\private\backups\aryaka_network_pre_refactor_20261204.sql"
  ```
- **Prosedur Backup Harian**: Gunakan tombol **Download Backup Data Pendaftar & Pengaturan Website** di Dashboard Admin (`/admin?tab=pengaturan`) atau `mysqldump` terjadwal ke `storage/app/private/backups/`.
