<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

/**
 * Recuperar la contraseña por correo (médicos y familias).
 *
 * Cómo funciona:
 *  1. El usuario escribe su correo y Laravel le envía un enlace con un token secreto
 *     (el token se guarda cifrado en la tabla password_reset_tokens y caduca en 60 minutos).
 *  2. Al abrir el enlace escribe una contraseña nueva.
 *  3. Laravel comprueba el token y guarda la nueva contraseña cifrada.
 * La contraseña antigua nunca se ve ni se envía.
 */
class PasswordResetController extends Controller
{
    // Paso 1: formulario para escribir el correo
    public function showForgot()
    {
        return view('auth.forgotPassword');
    }

    // Paso 1: enviar el correo con el enlace
    public function sendLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        Password::sendResetLink($request->only('email'));

        // Siempre el mismo mensaje, exista o no el correo,
        // para que nadie pueda averiguar qué correos están dados de alta.
        return back()->with('success', 'Si el correo está registrado, recibirás un enlace para cambiar la contraseña.');
    }

    // Paso 2: formulario para escribir la contraseña nueva (se llega desde el enlace del correo)
    public function showReset(Request $request, string $token)
    {
        return view('auth.resetPassword', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    // Paso 3: guardar la contraseña nueva
    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            // confirmed = tiene que coincidir con el campo password_confirmation
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                // El cast 'hashed' del modelo cifra la contraseña al guardarla
                $user->password = $password;
                // Cambiamos el token de "recordarme" para cerrar sesiones antiguas
                $user->setRememberToken(Str::random(60));
                $user->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('success', 'Contraseña cambiada. Ya puedes iniciar sesión.');
        }

        // Token caducado o correo que no coincide
        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => __($status)]);
    }
}
