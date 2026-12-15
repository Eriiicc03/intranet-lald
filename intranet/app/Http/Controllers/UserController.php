<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

/**
 * Acciones comunes a todos los usuarios (médicos y familias).
 * El alta y la edición se hacen desde MedicController y FamilyController.
 */
class UserController extends Controller
{
    /**
     * Activa o desactiva un usuario (si estaba activo lo desactiva y al revés).
     * Si la petición viene de JavaScript (fetch) devolvemos JSON.
     */
    public function toggleActive(Request $request, User $user)
    {
        $user->active = !$user->active;
        $user->save();

        $mensaje = $user->active
            ? $user->name . ' está activado'
            : $user->name . ' está desactivado y ya no puede entrar';

        if ($request->expectsJson()) {
            return response()->json([
                'active' => $user->active,
                'message' => $mensaje,
            ]);
        }

        return back()->with('success', $mensaje);
    }
}
