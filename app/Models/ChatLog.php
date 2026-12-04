<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatLog extends Model
{
    protected $fillable = [
        'chat_code', 'channel', 'sender', 'question', 'answer', 'replied', 'admin_reply', 'waktu',
    ];

    protected function casts(): array
    {
        return [
            'replied' => 'boolean',
        ];
    }
}
