<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengguna', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nama_pengguna')->nullable()->unique();
            $table->string('email')->unique();
            $table->string('kata_sandi');
            $table->string('peran')->default('Admin Penuh')->index();
            $table->boolean('admin_utama')->default(false);
            $table->timestamp('email_terverifikasi_pada')->nullable();
            $table->string('token_pengguna', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengguna');
    }
};
