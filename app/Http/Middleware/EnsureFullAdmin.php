<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureFullAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! $user || ! $user->isFullAdmin()) {
            abort(403, 'Akses ditolak. Fitur ini hanya tersedia untuk Admin Penuh.');
        }

        return $next($request);
    }
}
