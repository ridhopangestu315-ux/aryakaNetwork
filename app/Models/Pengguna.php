<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'pengguna';

    protected $fillable = [
        'nama',
        'nama_pengguna',
        'email',
        'kata_sandi',
        'peran',
        'admin_utama',
        'email_terverifikasi_pada',
        'token_pengguna',
    ];

    protected $hidden = [
        'kata_sandi',
        'token_pengguna',
    ];

    protected function casts(): array
    {
        return [
            'email_terverifikasi_pada' => 'datetime',
            'kata_sandi' => 'hashed',
            'admin_utama' => 'boolean',
        ];
    }

    public function getAuthPasswordName(): string
    {
        return 'kata_sandi';
    }

    public function getAuthPassword(): string
    {
        return (string) $this->kata_sandi;
    }

    public function getRememberTokenName(): string
    {
        return 'token_pengguna';
    }

    public function isFullAdmin(): bool
    {
        return $this->peran === 'Admin Penuh' || (bool) $this->admin_utama;
    }

    public function logAktivitas(): HasMany
    {
        return $this->hasMany(LogAktivitas::class, 'pengguna_id');
    }

    public function pendaftaranDitinjau(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'ditinjau_oleh');
    }

    public function riwayatChat(): HasMany
    {
        return $this->hasMany(RiwayatChat::class, 'pengguna_id');
    }
}
