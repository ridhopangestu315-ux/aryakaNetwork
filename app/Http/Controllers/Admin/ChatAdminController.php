<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatLog;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class ChatAdminController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'channel' => ['required', 'in:WhatsApp,CS AI'],
            'sender' => ['required', 'string', 'max:150'],
            'question' => ['required', 'string', 'max:1500'],
        ]);

        ChatLog::create([
            'chat_code' => 'CHAT-' . now()->timestamp . random_int(10, 99),
            'channel' => $validated['channel'],
            'sender' => trim($validated['sender']),
            'question' => trim($validated['question']),
            'answer' => '',
            'replied' => false,
            'admin_reply' => null,
            'waktu' => ActivityLogger::formatNowWib(),
        ]);

        ActivityLogger::record("Mencatat pesan masuk dari {$validated['sender']}");

        return redirect()
            ->route('admin.index', ['tab' => 'chat'])
            ->with('admin_alert', "Chat baru masuk via {$validated['channel']}: \"{$validated['question']}\"");
    }

    public function reply(Request $request, ChatLog $chatLog)
    {
        $validated = $request->validate([
            'admin_reply' => ['required', 'string', 'max:1500'],
        ]);

        $chatLog->update([
            'admin_reply' => trim($validated['admin_reply']),
            'replied' => true,
        ]);

        ActivityLogger::record("Membalas chat dari {$chatLog->sender}");

        return redirect()
            ->route('admin.index', ['tab' => 'chat'])
            ->with('admin_alert', "Balasan untuk {$chatLog->sender} berhasil disimpan.");
    }

    public function toggleReplied(ChatLog $chatLog)
    {
        $chatLog->update(['replied' => ! $chatLog->replied]);

        return redirect()->route('admin.index', ['tab' => 'chat']);
    }

    public function clear()
    {
        ChatLog::truncate();
        ActivityLogger::record('Menghapus seluruh riwayat chat pelanggan');

        return redirect()
            ->route('admin.index', ['tab' => 'chat'])
            ->with('admin_alert', 'Seluruh riwayat chat berhasil dihapus.');
    }
}
