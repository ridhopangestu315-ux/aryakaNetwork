<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $fillable = ['code', 'discount', 'expiry', 'status'];

    public function isCurrentlyValid(): bool
    {
        if ($this->status !== 'aktif') {
            return false;
        }
        if (! $this->expiry) {
            return true;
        }
        $raw = trim($this->expiry);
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
