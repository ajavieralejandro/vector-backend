<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        // Si el request espera JSON (API), devolver null para que Laravel devuelva 401 JSON
        if ($request->expectsJson()) {
            return null;
        }

        // Para requests no-JSON (navegador), redirigir a "/" en lugar de route('login')
        return url('/');
    }
}
