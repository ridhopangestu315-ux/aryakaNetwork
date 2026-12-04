<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $table = 'faq';

    protected $fillable = [
        'pertanyaan',
        'jawaban',
        'kategori',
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
