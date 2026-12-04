<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    protected $fillable = ['log_code', 'user_id', 'actor', 'action', 'time_label'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
