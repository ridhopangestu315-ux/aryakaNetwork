<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatChat extends Model
{
    protected $table = 'riwayat_chat';

    protected $fillable = [
        'id_sesi',
        'pengguna_id',
        'kanal',
        'jenis_pengirim',
        'pesan',
        'jawaban_otomatis',
        'sudah_dibalas',
        'balasan_admin',
        'waktu_label',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'sudah_dibalas' => 'boolean',
            'metadata' => 'array',
        ];
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }
}
