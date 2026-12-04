<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Registration extends Model
{
    protected $fillable = [
        'reg_code', 'nama', 'hp', 'area', 'paket', 'voucher',
        'coords', 'map_link', 'alamat', 'photos', 'photo_names',
        'status', 'waktu', 'registered_at',
    ];

    protected function casts(): array
    {
        return [
            'photos' => 'array',
            'photo_names' => 'array',
            'registered_at' => 'datetime',
        ];
    }

    public function getPhotoUrlsAttribute(): array
    {
        $photos = $this->photos ?? [];
        return array_map(function ($p) {
            if (str_starts_with($p, 'http://') || str_starts_with($p, 'https://') || str_starts_with($p, 'data:')) {
                return $p;
            }
            return Storage::url($p);
        }, $photos);
    }
}
