<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Pendaftaran extends Model
{
    protected $table = 'pendaftaran';

    protected $fillable = [
        'nomor_pendaftaran',
        'nama_pelanggan',
        'email',
        'nomor_telepon',
        'nomor_identitas',
        'paket_layanan_id',
        'wilayah',
        'paket_label',
        'harga_paket_snapshot',
        'alamat_pemasangan',
        'provinsi',
        'kota',
        'kecamatan',
        'kelurahan',
        'koordinat',
        'latitude',
        'longitude',
        'tautan_peta',
        'kode_voucher',
        'foto_rumah',
        'nama_foto',
        'catatan_pemasangan',
        'status_pendaftaran',
        'waktu_label',
        'terdaftar_pada',
        'ditinjau_oleh',
        'ditinjau_pada',
    ];

    protected function casts(): array
    {
        return [
            'harga_paket_snapshot' => 'decimal:2',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'foto_rumah' => 'array',
            'nama_foto' => 'array',
            'terdaftar_pada' => 'datetime',
            'ditinjau_pada' => 'datetime',
        ];
    }

    public function paketLayanan(): BelongsTo
    {
        return $this->belongsTo(PaketLayanan::class, 'paket_layanan_id');
    }

    public function peninjau(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'ditinjau_oleh');
    }

    public function getFotoUrlAttribute(): array
    {
        $photos = $this->foto_rumah ?? [];
        return array_map(function ($p) {
            if (str_starts_with($p, 'http://') || str_starts_with($p, 'https://') || str_starts_with($p, 'data:')) {
                return $p;
            }
            return Storage::url($p);
        }, $photos);
    }
}
