<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturan_situs', function (Blueprint $table) {
            $table->id();
            $table->string('kunci_pengaturan')->unique();
            $table->longText('nilai_pengaturan')->nullable();
            $table->string('kelompok_pengaturan', 60)->default('umum')->index();
            $table->string('jenis_nilai', 30)->default('json');
            $table->string('deskripsi', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('paket_layanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_paket')->unique();
            $table->string('nama_paket');
            $table->string('slug')->nullable()->unique();
            $table->text('deskripsi')->nullable();
            $table->string('label_kecepatan');
            $table->unsignedInteger('kecepatan_unduh')->default(0);
            $table->unsignedInteger('kecepatan_unggah')->default(0);
            $table->string('label_harga');
            $table->decimal('harga_bulanan', 12, 2)->default(0);
            $table->decimal('biaya_pemasangan', 12, 2)->default(0);
            $table->string('nilai_formulir');
            $table->text('perangkat')->nullable();
            $table->boolean('unggulan')->default(false);
            $table->boolean('status_aktif')->default(true)->index();
            $table->unsignedInteger('urutan_tampilan')->default(0);
            $table->timestamps();
        });

        Schema::create('layanan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_layanan');
            $table->string('slug')->nullable()->unique();
            $table->text('deskripsi');
            $table->string('ikon', 80)->nullable();
            $table->string('gambar')->nullable();
            $table->boolean('status_aktif')->default(true)->index();
            $table->unsignedInteger('urutan_tampilan')->default(0);
            $table->timestamps();
        });

        Schema::create('wilayah_cakupan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_wilayah')->unique();
            $table->string('provinsi', 100)->nullable();
            $table->string('kota', 100)->nullable();
            $table->string('kecamatan', 100)->nullable();
            $table->string('kelurahan', 100)->nullable();
            $table->text('alamat')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('status_cakupan', 30)->default('tercover')->index();
            $table->text('catatan')->nullable();
            $table->boolean('status_aktif')->default(true)->index();
            $table->unsignedInteger('urutan_tampilan')->default(0);
            $table->timestamps();
        });

        Schema::create('portofolio', function (Blueprint $table) {
            $table->id();
            $table->string('kategori_tag');
            $table->string('judul');
            $table->string('slug')->nullable()->unique();
            $table->text('deskripsi');
            $table->string('gambar')->nullable();
            $table->string('lokasi', 150)->nullable();
            $table->date('tanggal_proyek')->nullable();
            $table->boolean('status_publikasi')->default(true)->index();
            $table->unsignedInteger('urutan_tampilan')->default(0);
            $table->timestamps();
        });

        Schema::create('faq', function (Blueprint $table) {
            $table->id();
            $table->string('pertanyaan');
            $table->text('jawaban');
            $table->string('kategori', 80)->default('Umum')->index();
            $table->boolean('status_aktif')->default(true)->index();
            $table->unsignedInteger('urutan_tampilan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faq');
        Schema::dropIfExists('portofolio');
        Schema::dropIfExists('wilayah_cakupan');
        Schema::dropIfExists('layanan');
        Schema::dropIfExists('paket_layanan');
        Schema::dropIfExists('pengaturan_situs');
    }
};
