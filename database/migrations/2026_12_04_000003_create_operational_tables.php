<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('discount');
            $table->string('expiry')->nullable();
            $table->string('status', 20)->default('aktif')->index();
            $table->timestamps();
        });

        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->string('reg_code')->unique();
            $table->string('nama')->index();
            $table->string('hp', 50)->index();
            $table->string('area')->index();
            $table->string('paket');
            $table->string('voucher')->nullable();
            $table->string('coords')->nullable();
            $table->text('map_link')->nullable();
            $table->text('alamat');
            $table->json('photos')->nullable();
            $table->json('photo_names')->nullable();
            $table->string('status', 50)->default('Baru')->index();
            $table->string('waktu')->nullable();
            $table->timestamp('registered_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('chat_logs', function (Blueprint $table) {
            $table->id();
            $table->string('chat_code')->unique();
            $table->string('channel', 40)->default('CS AI');
            $table->string('sender');
            $table->text('question');
            $table->text('answer')->nullable();
            $table->boolean('replied')->default(false)->index();
            $table->text('admin_reply')->nullable();
            $table->string('waktu')->nullable();
            $table->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->string('log_code')->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('actor');
            $table->text('action');
            $table->string('time_label')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('chat_logs');
        Schema::dropIfExists('registrations');
        Schema::dropIfExists('vouchers');
    }
};
