<?php

namespace App\Services;

use App\Models\LogAktivitas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ActivityLogger
{
    public static function formatNowWib(): string
    {
        return now('Asia/Jakarta')->locale('id')->translatedFormat('d M Y, H:i') . ' WIB';
    }

    public static function record(string $actionText, ?string $actor = null, string $jenis = 'umum', array $metadata = []): LogAktivitas
    {
        $user = Auth::user();
        $timeStr = self::formatNowWib();
        $actorName = $actor ?: ($user?->email ?? $user?->nama_pengguna ?? 'Admin');

        return LogAktivitas::create([
            'kode_log' => 'LOG-' . now()->timestamp . '-' . Str::lower(Str::random(4)),
            'pengguna_id' => $user?->id,
            'pelaku' => $actorName,
            'jenis_aktivitas' => $jenis,
            'deskripsi_aktivitas' => "{$actionText} - {$timeStr}",
            'waktu_label' => $timeStr,
            'alamat_ip' => request()?->ip(),
            'user_agent' => request()?->userAgent(),
            'metadata' => empty($metadata) ? null : $metadata,
        ]);
    }
}
