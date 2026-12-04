<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Portofolio extends Model
{
    protected $table = 'portofolio';

    protected $fillable = [
        'kategori_tag',
        'judul',
        'slug',
        'deskripsi',
        'gambar',
        'lokasi',
        'tanggal_proyek',
        'status_publikasi',
        'urutan_tampilan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_proyek' => 'date',
            'status_publikasi' => 'boolean',
            'urutan_tampilan' => 'integer',
        ];
    }

    public function getGambarUrlAttribute(): ?string
    {
        if (! $this->gambar) {
            return null;
        }
        if (str_starts_with($this->gambar, 'http://') || str_starts_with($this->gambar, 'https://') || str_starts_with($this->gambar, 'data:')) {
            return $this->gambar;
        }
        return Storage::url($this->gambar);
    }
}
