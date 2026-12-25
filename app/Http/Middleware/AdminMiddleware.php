<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;


class AdminMiddleware
{
    public function handle($request, Closure $next)
    {
        // Jika belum login, tolak akses
        if (!$request->user()) {
            return response()->json([
                'message' => 'Silakan login terlebih dahulu'
            ], 401);
        }

        // Jika bukan admin, tolak akses
        if ($request->user()->role !== 'admin') {
            return response()->json([
                'message' => 'Akses hanya untuk admin'
            ], 403);
        }

        return $next($request);
    }
}
