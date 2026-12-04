<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RiwayatChat;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatAdminController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'channel' => ['required', 'in:WhatsApp,CS AI'],
            'sender' => ['required', 'string', 'max:150'],
            'question' => ['required', 'string', 'max:1500'],
        ]);

        RiwayatChat::create([
            'id_sesi' => 'CHAT-' . now()->timestamp . random_int(10, 99),
            'pengguna_id' => Auth::id(),
            'kanal' => $validated['channel'],
            'jenis_pengirim' => trim($validated['sender']),
            'pesan' => trim($validated['question']),
            'jawaban_otomatis' => '',
            'sudah_dibalas' => false,
            'balasan_admin' => null,
            'waktu_label' => ActivityLogger::formatNowWib(),
        ]);

        ActivityLogger::record("Mencatat pesan masuk dari {$validated['sender']}", null, 'chat');

        return redirect()
            ->route('admin.index', ['tab' => 'chat'])
            ->with('admin_alert', "Chat baru masuk via {$validated['channel']}: \"{$validated['question']}\"");
    }

    public function reply(Request $request, RiwayatChat $riwayatChat)
    {
        $validated = $request->validate([
            'admin_reply' => ['required', 'string', 'max:1500'],
        ]);

        $riwayatChat->update([
            'pengguna_id' => Auth::id(),
            'balasan_admin' => trim($validated['admin_reply']),
            'sudah_dibalas' => true,
        ]);

        ActivityLogger::record("Membalas chat dari {$riwayatChat->jenis_pengirim}", null, 'chat');

        return redirect()
            ->route('admin.index', ['tab' => 'chat'])
            ->with('admin_alert', "Balasan untuk {$riwayatChat->jenis_pengirim} berhasil disimpan.");
    }

    public function toggleReplied(RiwayatChat $riwayatChat)
    {
        $riwayatChat->update(['sudah_dibalas' => ! $riwayatChat->sudah_dibalas]);

        return redirect()->route('admin.index', ['tab' => 'chat']);
    }

    public function clear()
    {
        RiwayatChat::truncate();
        ActivityLogger::record('Menghapus seluruh riwayat chat pelanggan', null, 'chat');

        return redirect()
            ->route('admin.index', ['tab' => 'chat'])
            ->with('admin_alert', 'Seluruh riwayat chat berhasil dihapus.');
    }
}
