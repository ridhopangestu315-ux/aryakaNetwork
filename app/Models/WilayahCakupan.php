<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WilayahCakupan extends Model
{
    protected $table = 'wilayah_cakupan';

    protected $fillable = [
        'nama_wilayah',
        'provinsi',
        'kota',
        'kecamatan',
        'kelurahan',
        'alamat',
        'latitude',
        'longitude',
        'status_cakupan',
        'catatan',
        'status_aktif',
        'urutan_tampilan',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'status_aktif' => 'boolean',
            'urutan_tampilan' => 'integer',
        ];
    }
}
