<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('voucher', function (Blueprint $table) {
            $table->id();
            $table->string('kode_voucher')->unique();
            $table->string('deskripsi');
            $table->string('jenis_diskon', 30)->default('nominal');
            $table->decimal('nilai_diskon', 12, 2)->default(0);
            $table->decimal('minimal_transaksi', 12, 2)->default(0);
            $table->decimal('maksimal_diskon', 12, 2)->nullable();
            $table->unsignedInteger('batas_penggunaan')->nullable();
            $table->unsignedInteger('jumlah_penggunaan')->default(0);
            $table->string('berlaku_label')->nullable();
            $table->timestamp('mulai_berlaku_pada')->nullable();
            $table->timestamp('berakhir_pada')->nullable();
            $table->string('status_label', 20)->default('aktif')->index();
            $table->boolean('status_aktif')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('pendaftaran', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_pendaftaran')->unique();
            $table->string('nama_pelanggan')->index();
            $table->string('email', 150)->nullable();
            $table->string('nomor_telepon', 50)->index();
            $table->string('nomor_identitas', 50)->nullable();
            $table->foreignId('paket_layanan_id')->nullable()->constrained('paket_layanan')->nullOnDelete();
            $table->string('wilayah')->index();
            $table->string('paket_label');
            $table->decimal('harga_paket_snapshot', 12, 2)->default(0);
            $table->text('alamat_pemasangan');
            $table->string('provinsi', 100)->nullable();
            $table->string('kota', 100)->nullable();
            $table->string('kecamatan', 100)->nullable();
            $table->string('kelurahan', 100)->nullable();
            $table->string('koordinat')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->text('tautan_peta')->nullable();
            $table->string('kode_voucher')->nullable();
            $table->json('foto_rumah')->nullable();
            $table->json('nama_foto')->nullable();
            $table->text('catatan_pemasangan')->nullable();
            $table->string('status_pendaftaran', 50)->default('Baru')->index();
            $table->string('waktu_label')->nullable();
            $table->timestamp('terdaftar_pada')->nullable()->index();
            $table->foreignId('ditinjau_oleh')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamp('ditinjau_pada')->nullable();
            $table->timestamps();
        });

        Schema::create('riwayat_chat', function (Blueprint $table) {
            $table->id();
            $table->string('id_sesi')->unique();
            $table->foreignId('pengguna_id')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->string('kanal', 40)->default('CS AI');
            $table->string('jenis_pengirim');
            $table->text('pesan');
            $table->text('jawaban_otomatis')->nullable();
            $table->boolean('sudah_dibalas')->default(false)->index();
            $table->text('balasan_admin')->nullable();
            $table->string('waktu_label')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });

        Schema::create('log_aktivitas', function (Blueprint $table) {
            $table->id();
            $table->string('kode_log')->unique();
            $table->foreignId('pengguna_id')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->string('pelaku');
            $table->string('jenis_aktivitas', 80)->default('umum')->index();
            $table->text('deskripsi_aktivitas');
            $table->string('waktu_label')->nullable();
            $table->string('alamat_ip', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_aktivitas');
        Schema::dropIfExists('riwayat_chat');
        Schema::dropIfExists('pendaftaran');
        Schema::dropIfExists('voucher');
    }
};
