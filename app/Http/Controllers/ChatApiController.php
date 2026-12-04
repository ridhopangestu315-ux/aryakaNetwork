<?php

namespace App\Http\Controllers;

use App\Models\RiwayatChat;
use App\Services\ActivityLogger;
use App\Services\CsAiService;
use Illuminate\Http\Request;

class ChatApiController extends Controller
{
    public function __construct(private readonly CsAiService $csAi)
    {
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:1000'],
        ]);

        $question = trim($validated['question']);
        $answer = $this->csAi->buildReply($question);

        $chat = RiwayatChat::create([
            'id_sesi' => 'CHAT-' . now()->timestamp . random_int(10, 99),
            'kanal' => 'CS AI',
            'jenis_pengirim' => 'Pengunjung Web',
            'pesan' => $question,
            'jawaban_otomatis' => $answer,
            'sudah_dibalas' => false,
            'balasan_admin' => null,
            'waktu_label' => ActivityLogger::formatNowWib(),
        ]);

        return response()->json([
            'ok' => true,
            'id' => $chat->id_sesi,
            'answer' => $answer,
        ]);
    }
}
