<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * MIDDLEWARE: el "guardia" que se ejecuta antes del controlador.
 * Uso en routes/web.php:
 *   ->middleware(VerificarRol::class)                          solo exige sesión
 *   ->middleware(VerificarRol::class . ':Administrador')       exige ese rol
 */
class VerificarRol
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $usuario = Auth::user();   // Laravel lo lee de la base en cada petición

        // 1. ¿Tiene sesión?
        if (!$usuario) {
            return redirect()->route('login');
        }

        // 2. ¿Sigue activo? (si el Administrador lo suspendió, sale de inmediato)
        if ($usuario->Estado !== 'Activo') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->with('error', 'Tu cuenta no está activa.');
        }

        // 3. ¿Tiene el rol que pide la ruta?
        if ($roles && !$usuario->tieneRol(...$roles)) {
            abort(403, 'No tienes permiso para entrar aquí.');
        }

        return $next($request);
    }
}
