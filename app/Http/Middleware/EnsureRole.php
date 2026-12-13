<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Asumsi: tabel users punya kolom `role` berisi 'owner' / 'helper'.
 * Kalau proyekmu sudah punya middleware role sendiri, pakai itu saja.
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string $role)
    {
        abort_unless($request->user() && $request->user()->role === $role, 403);

        return $next($request);
    }
}