<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !$user->is_admin) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Acesso negado.'
                ], 403);
            }

            abort(403, 'Acesso restrito a administradores.');
        }

        return $next($request);
    }
}