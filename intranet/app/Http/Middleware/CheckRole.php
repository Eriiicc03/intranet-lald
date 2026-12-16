<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Deja pasar solo a los usuarios con el rol indicado y que estén activos.
 * Se usa en las rutas así: ->middleware('role:medic') o ->middleware('role:family')
 * (el alias 'role' está en bootstrap/app.php).
 *
 * Los administradores pueden entrar en todas las zonas.
 */
class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // 1. El administrador entra siempre
        if (Auth::guard('admin')->check()) {
            return $next($request);
        }

        $user = Auth::guard('web')->user();

        // 2. Sin sesión: al login
        if (!$user) {
            return redirect()->route('login');
        }

        // 3. Si el administrador lo ha desactivado mientras estaba dentro, lo sacamos
        // (=== false por lo mismo que en AuthController: null = columna sin migrar)
        if ($user->active === false) {
            Auth::logout();
            return redirect()->route('login')
                ->withErrors(['login' => 'Tu cuenta está desactivada. Ponte en contacto con la asociación.']);
        }

        // 4. Un médico no puede entrar en las páginas de familia y al revés
        if ($user->role !== $role) {
            abort(403, 'No tienes permiso para ver esta página.');
        }

        return $next($request);
    }
}
