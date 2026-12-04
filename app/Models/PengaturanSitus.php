<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaturanSitus extends Model
{
    protected $table = 'pengaturan_situs';

    protected $fillable = [
        'kunci_pengaturan',
        'nilai_pengaturan',
        'kelompok_pengaturan',
        'jenis_nilai',
        'deskripsi',
    ];

    public static function getJson(string $kunci, mixed $default = null): mixed
    {
        $row = static::where('kunci_pengaturan', $kunci)->first();
        if (! $row || $row->nilai_pengaturan === null) {
            return $default;
        }
        $decoded = json_decode($row->nilai_pengaturan, true);
        return json_last_error() === JSON_ERROR_NONE ? $decoded : $row->nilai_pengaturan;
    }

    public static function setJson(string $kunci, mixed $nilai, string $kelompok = 'umum', ?string $deskripsi = null): void
    {
        static::updateOrCreate(
            ['kunci_pengaturan' => $kunci],
            [
                'nilai_pengaturan' => is_string($nilai) ? $nilai : json_encode($nilai, JSON_UNESCAPED_UNICODE),
                'kelompok_pengaturan' => $kelompok,
                'jenis_nilai' => is_string($nilai) ? 'string' : 'json',
                'deskripsi' => $deskripsi,
            ]
        );
    }
}
