<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ActivityLogger
{
    public static function formatNowWib(): string
    {
        return now('Asia/Jakarta')->locale('id')->translatedFormat('d M Y, H:i') . ' WIB';
    }

    public static function record(string $actionText, ?string $actor = null): ActivityLog
    {
        $user = Auth::user();
        $timeStr = self::formatNowWib();
        $actorName = $actor ?: ($user?->email ?? $user?->username ?? 'Admin');

        return ActivityLog::create([
            'log_code' => 'LOG-' . now()->timestamp . '-' . Str::lower(Str::random(4)),
            'user_id' => $user?->id,
            'actor' => $actorName,
            'action' => "{$actionText} - {$timeStr}",
            'time_label' => $timeStr,
        ]);
    }
}
