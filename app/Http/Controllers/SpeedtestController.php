<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SpeedtestController extends Controller
{
    public function index()
    {
        return view('pages.speedtest');
    }

    public function ping()
    {
        return response()->json([
            'ok' => true,
            'ts' => microtime(true),
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }

    public function download(Request $request): Response
    {
        // Generate real binary payload (default 1 MB, max 4 MB) to measure genuine download throughput
        $kb = max(128, min(4096, (int) $request->query('size_kb', 1024)));
        $chunk = str_repeat('ARYAKA_SPEEDTEST_DATA_0123456789', 32); // 1024 bytes
        $payload = str_repeat($chunk, $kb);

        return response($payload, 200, [
            'Content-Type' => 'application/octet-stream',
            'Content-Length' => (string) strlen($payload),
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }

    public function upload(Request $request)
    {
        $bytes = strlen($request->getContent());

        return response()->json([
            'ok' => true,
            'received_bytes' => $bytes,
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }
}
