<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * "Mi perfil" de médicos y familias.
 * Cada uno ve sus datos y puede cambiar su teléfono, su contraseña y algunas cosas más.
 * El nombre y el correo los cambia el administrador (son los datos de la cuenta).
 * El médico NO puede cambiar si es del Comité de Expertos.
 */
class ProfileController extends Controller
{
    public function show()
    {
        // El administrador no tiene perfil de médico ni de familia
        if (Auth::guard('admin')->check()) {
            return redirect()
                ->route('administrators.index')
                ->with('error', 'Los administradores no tienen perfil de médico ni de familia.');
        }

        $user = Auth::user();

        if ($user->role === 'medic') {
            return view('profile.showMedic', [
                'user' => $user,
                'medic' => $user->medic,
            ]);
        }

        return view('profile.showFamily', [
            'user' => $user,
            'family' => $user->family->load('patients'),
        ]);
    }

    public function update(Request $request)
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('administrators.index');
        }

        $user = Auth::user();

        // Reglas comunes a los dos roles
        $reglas = [
            'phone' => 'required|string|max:20',
            // Opcional: solo si quiere cambiarla. confirmed = igual que password_confirmation
            'password' => 'nullable|min:8|confirmed',
        ];

        // Reglas de cada rol
        if ($user->role === 'medic') {
            $reglas['hospital'] = 'required|string|max:255';
        } else {
            $reglas['address'] = 'required|string|max:255';
        }

        $request->validate($reglas);

        // 1. Datos de la tabla users
        $user->phone = $request->input('phone');
        if ($request->filled('password')) {
            $user->password = $request->input('password');
        }
        $user->save();

        // 2. Datos de su tabla (medic o family)
        if ($user->role === 'medic') {
            // Solo el hospital: is_member no se toca aquí
            $user->medic->update([
                'hospital' => $request->input('hospital'),
            ]);
        } else {
            // La familia decide sus consentimientos
            $user->family->update([
                'address' => $request->input('address'),
                'photo_consent' => $request->boolean('photo_consent'),
                'whatsapp_consent' => $request->boolean('whatsapp_consent'),
                'data_consent' => $request->boolean('data_consent'),
            ]);
        }

        return back()->with('success', 'Perfil actualizado correctamente');
    }
}
