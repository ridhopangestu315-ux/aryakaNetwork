<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $table = 'layanan';

    protected $fillable = [
        'nama_layanan',
        'slug',
        'deskripsi',
        'ikon',
        'gambar',
        'status_aktif',
        'urutan_tampilan',
    ];

    protected function casts(): array
    {
        return [
            'status_aktif' => 'boolean',
            'urutan_tampilan' => 'integer',
        ];
    }
}
