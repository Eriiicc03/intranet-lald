<?php

namespace App\Http\Controllers;

use App\Models\Medic;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MedicController extends Controller
{
    /**
     * Listado de médicos con sus datos de usuario.
     */
    public function index()
    {
        $medics = Medic::with('user')->get();

        return view('administrator.medic.listMedic', [
            'medics' => $medics
        ]);
    }

    /**
     * Formulario para crear un médico.
     */
    public function create()
    {
        return view('administrator.medic.formMedic');
    }

    /**
     * Guarda el médico: primero el usuario (users) y después sus datos (medic).
     */
    public function store(Request $request)
    {
        // Si falla alguna regla, Laravel vuelve al formulario con los errores
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'phone' => 'required|string|max:20',
            'hospital' => 'required|string|max:255',
        ]);

        // La transacción hace que se guarden las dos tablas o ninguna
        DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'phone' => $request->input('phone'),
                'password' => $request->input('password'),
                'role' => 'medic',
            ]);

            Medic::create([
                'user_id' => $user->id,
                'hospital' => $request->input('hospital'),
                // Solo el administrador marca si es del Comité de Expertos
                'is_member' => $request->boolean('is_member'),
            ]);
        });

        return redirect()
            ->route('medics.index')
            ->with('success', 'Médico creado correctamente');
    }

    /**
     * Ficha del médico.
     */
    public function show(Medic $medic)
    {
        return view('administrator.medic.showMedic', [
            'medic' => $medic
        ]);
    }

    /**
     * Formulario para editar un médico.
     */
    public function edit(Medic $medic)
    {
        return view('administrator.medic.editMedic', [
            'medic' => $medic
        ]);
    }

    /**
     * Actualiza los datos del médico.
     */
    public function update(Request $request, Medic $medic)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            // El email tiene que ser único, menos el suyo propio
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($medic->user_id)],
            'password' => 'nullable|min:8',
            'phone' => 'required|string|max:20',
            'hospital' => 'required|string|max:255',
        ]);

        DB::transaction(function () use ($request, $medic) {
            $userData = [
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'phone' => $request->input('phone'),
            ];

            // Solo se cambia la contraseña si se ha escrito una nueva
            if ($request->filled('password')) {
                $userData['password'] = $request->input('password');
            }

            $medic->user->update($userData);

            $medic->update([
                'hospital' => $request->input('hospital'),
                'is_member' => $request->boolean('is_member'),
            ]);
        });

        return redirect()
            ->route('medics.index')
            ->with('success', 'Médico actualizado correctamente');
    }

    /**
     * Elimina el médico. Borramos el usuario y el cascade borra la fila de medic.
     */
    public function destroy(Medic $medic)
    {
        $medic->user->delete();

        return redirect()
            ->route('medics.index')
            ->with('success', 'Médico eliminado correctamente');
    }
}
