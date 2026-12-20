<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PemilikMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user()) {
            return response()->json([
                'message' => 'Unauthenticated.'
            ], 401);
        }

        if ($request->user()->role !== 'pemilik') {
            return response()->json([
                'message' => 'Akses hanya untuk pemilik.'
            ], 403);
        }

        return $next($request);
    }
}
