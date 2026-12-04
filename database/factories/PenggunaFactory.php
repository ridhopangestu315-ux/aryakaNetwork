<?php

namespace Database\Factories;

use App\Models\Pengguna;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<Pengguna>
 */
class PenggunaFactory extends Factory
{
    protected $model = Pengguna::class;

    protected static ?string $password;

    public function definition(): array
    {
        return [
            'nama' => fake()->name(),
            'nama_pengguna' => fake()->unique()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'email_terverifikasi_pada' => now(),
            'kata_sandi' => static::$password ??= Hash::make('password'),
            'peran' => 'Admin Penuh',
            'admin_utama' => false,
            'token_pengguna' => Str::random(10),
        ];
    }
}
