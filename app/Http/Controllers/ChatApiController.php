<?php

namespace App\Http\Controllers;

use App\Models\ChatLog;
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

        $chat = ChatLog::create([
            'chat_code' => 'CHAT-' . now()->timestamp . random_int(10, 99),
            'channel' => 'CS AI',
            'sender' => 'Pengunjung Web',
            'question' => $question,
            'answer' => $answer,
            'replied' => false,
            'admin_reply' => null,
            'waktu' => ActivityLogger::formatNowWib(),
        ]);

        return response()->json([
            'ok' => true,
            'id' => $chat->chat_code,
            'answer' => $answer,
        ]);
    }
}
