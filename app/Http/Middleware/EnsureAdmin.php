<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Ensure user is authenticated
        if (!$request->user()) {
            return response()->json([
                'success' => false,
                'message' => 'No autenticado.',
                'errors' => ['auth' => ['Se requiere autenticación']],
            ], 401);
        }

        // Load role if not already loaded
        if (!$request->user()->relationLoaded('role')) {
            $request->user()->load('role');
        }

        // Check if user is equipo_directivo (admin)
        if ($request->user()->role->slug !== 'equipo_directivo') {
            return response()->json([
                'success' => false,
                'message' => 'Acceso denegado. Se requieren permisos de administrador.',
                'errors' => ['authorization' => ['No tienes permisos para realizar esta acción']],
            ], 403);
        }

        return $next($request);
    }
}
