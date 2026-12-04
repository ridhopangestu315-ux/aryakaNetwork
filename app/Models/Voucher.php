<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $table = 'voucher';

    protected $fillable = [
        'kode_voucher',
        'deskripsi',
        'jenis_diskon',
        'nilai_diskon',
        'minimal_transaksi',
        'maksimal_diskon',
        'batas_penggunaan',
        'jumlah_penggunaan',
        'berlaku_label',
        'mulai_berlaku_pada',
        'berakhir_pada',
        'status_label',
        'status_aktif',
    ];

    protected function casts(): array
    {
        return [
            'nilai_diskon' => 'decimal:2',
            'minimal_transaksi' => 'decimal:2',
            'maksimal_diskon' => 'decimal:2',
            'batas_penggunaan' => 'integer',
            'jumlah_penggunaan' => 'integer',
            'mulai_berlaku_pada' => 'datetime',
            'berakhir_pada' => 'datetime',
            'status_aktif' => 'boolean',
        ];
    }

    public function isCurrentlyValid(): bool
    {
        if (! $this->status_aktif || $this->status_label !== 'aktif') {
            return false;
        }
        if ($this->batas_penggunaan !== null && $this->jumlah_penggunaan >= $this->batas_penggunaan) {
            return false;
        }
        if ($this->berakhir_pada && $this->berakhir_pada->lt(now())) {
            return false;
        }
        if (! $this->berlaku_label) {
            return true;
        }
        $raw = trim($this->berlaku_label);
        try {
            if (preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $raw, $m)) {
                $exp = Carbon::createFromDate((int) $m[3], (int) $m[2], (int) $m[1])->endOfDay();
            } else {
                $exp = Carbon::parse($raw)->endOfDay();
            }
            return $exp->gte(now());
        } catch (\Throwable) {
            return true;
        }
    }
}
