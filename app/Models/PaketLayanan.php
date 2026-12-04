<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaketLayanan extends Model
{
    protected $table = 'paket_layanan';

    protected $fillable = [
        'kode_paket',
        'nama_paket',
        'slug',
        'deskripsi',
        'label_kecepatan',
        'kecepatan_unduh',
        'kecepatan_unggah',
        'label_harga',
        'harga_bulanan',
        'biaya_pemasangan',
        'nilai_formulir',
        'perangkat',
        'unggulan',
        'status_aktif',
        'urutan_tampilan',
    ];

    protected function casts(): array
    {
        return [
            'kecepatan_unduh' => 'integer',
            'kecepatan_unggah' => 'integer',
            'harga_bulanan' => 'decimal:2',
            'biaya_pemasangan' => 'decimal:2',
            'unggulan' => 'boolean',
            'status_aktif' => 'boolean',
            'urutan_tampilan' => 'integer',
        ];
    }

    public function pendaftaran(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'paket_layanan_id');
    }
}
