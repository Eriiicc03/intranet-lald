<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Administrator;

class AdministratorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $administrators = Administrator::get();
        return view(
            'administrator.administrator.listAdministrador',
            [
                'administrators' => $administrators
            ]
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('administrator.administrator.formAdministrator');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user' => 'required|string|max:255|unique:administrator,user',
            'password' => 'required|min:8',
        ]);

        // La contraseña se hashea sola por el cast 'hashed' del modelo
        Administrator::create([
            'user' => $request->input('user'),
            'password' => $request->input('password'),
        ]);

        return redirect()
            ->route('administrators.index')
            ->with('success', 'Administrador creado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Administrator $administrator)
    {
        return view('administrator.administrator.showAdministrator', [
            'administrator' => $administrator
        ]);
    }
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Administrator $administrator)
    {
        return view(
            "administrator.administrator.editAdministrator",
            [
                'administrator' => $administrator
            ]
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Administrator $administrator)
    {
        $request->validate([
            // Único, menos el suyo propio
            'user' => 'required|string|max:255|unique:administrator,user,' . $administrator->id,
            'password' => 'nullable|min:8',
        ]);

        $administrator->user = $request->input('user');

        // Solo se cambia la contraseña si se ha escrito una nueva
        if ($request->filled('password')) {
            $administrator->password = $request->input('password');
        }

        $administrator->save();

        return redirect()
            ->route('administrators.index')
            ->with('success', 'Administrador actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Administrator $administrator)
    {
        // No dejamos que un administrador se borre a sí mismo (se quedaría sin poder entrar)
        if (auth('admin')->id() === $administrator->id) {
            return back()->with('error', 'No puedes eliminar tu propio usuario');
        }

        $administrator->delete();

        return redirect()
            ->route('administrators.index')
            ->with('success', 'Administrador eliminado correctamente');
    }
}
