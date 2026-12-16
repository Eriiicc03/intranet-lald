<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Inicio y cierre de sesión de la intranet.
 *
 * Hay dos tipos de cuentas:
 *  - Administradores: tabla administrator, guard 'admin', entran con su usuario.
 *  - Médicos y familias: tabla users, guard 'web', entran con su correo.
 * El formulario tiene un solo campo "Usuario o correo" y probamos los dos.
 */
class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $login = $request->input('login');
        $password = $request->input('password');

        // 1. ¿Es un administrador? (columna "user" de la tabla administrator)
        if (Auth::guard('admin')->attempt(['user' => $login, 'password' => $password])) {
            // Nueva id de sesión para evitar que alguien reutilice la anterior
            $request->session()->regenerate();
            return redirect()->route('administrators.index');
        }

        // 2. ¿Es un médico o una familia? (columna "email" de la tabla users)
        if (Auth::attempt(['email' => $login, 'password' => $password])) {
            // Si el administrador lo ha desactivado, no le dejamos entrar.
            // Comparamos con === false: si la columna active aún no existe
            // (no se ha hecho php artisan migrate) vale null y no bloqueamos a nadie.
            if (Auth::user()->active === false) {
                Auth::logout();
                return back()
                    ->withInput($request->only('login'))
                    ->withErrors(['login' => 'Tu cuenta está desactivada. Ponte en contacto con la asociación.']);
            }

            $request->session()->regenerate();
            return redirect()->route('app');
        }

        // 3. No coincide con nada. No decimos qué ha fallado (usuario o contraseña) por seguridad.
        return back()
            ->withInput($request->only('login'))
            ->withErrors(['login' => 'El usuario o la contraseña no son correctos.']);
    }

    public function logout(Request $request)
    {
        // Cerramos los dos guards por si acaso
        Auth::guard('admin')->logout();
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
