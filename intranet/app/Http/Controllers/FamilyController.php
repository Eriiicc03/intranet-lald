<?php

namespace App\Http\Controllers;

use App\Models\Family;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FamilyController extends Controller
{
    public function index()
    {
        $families = Family::with('user')->get();

        return view('administrator.family.listFamily', [
            'families' => $families
        ]);
    }

    public function create()
    {
        return view('administrator.family.formFamily');
    }

    public function store(Request $request)
    {
        // Si no vienen los datos básicos de la familia, no creamos ni familia ni pacientes
        if (!$request->filled(['name', 'email', 'phone', 'password', 'address'])) {
            return back()->withInput();
        }

        DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'phone' => $request->input('phone'),
                'password' => $request->input('password'),
                'role' => 'family',
            ]);

            $family = Family::create([
                'user_id' => $user->id,
                'address' => $request->input('address'),
                'photo_consent' => $request->boolean('photo_consent'),
                'whatsapp_consent' => $request->boolean('whatsapp_consent'),
                'data_consent' => $request->boolean('data_consent'),
            ]);

            foreach ($request->input('patients', []) as $paciente) {
                if (!empty($paciente['name']) && !empty($paciente['birth_date'])) {
                    Patient::create([
                        'id_fam' => $family->user_id,
                        'name' => $paciente['name'],
                        'birth_date' => $paciente['birth_date'],
                    ]);
                }
            }
        });

        return redirect()->route('families.index');
    }

    public function show(string $id)
    {
        $family = Family::with(['user', 'patients', 'requests.service'])->findOrFail($id);

        return view('administrator.family.showFamily', [
            'family' => $family
        ]);
    }

    public function edit(string $id)
    {
        $family = Family::with(['user', 'patients'])->findOrFail($id);

        return view('administrator.family.formFamily', [
            'family' => $family
        ]);
    }

    public function update(Request $request, string $id)
    {
        // Si la familia no existe en la BBDD, findOrFail detiene la ejecución y no crea pacientes
        $family = Family::with('user')->findOrFail($id);

        DB::transaction(function () use ($request, $family) {
            $userData = [
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'phone' => $request->input('phone'),
            ];

            if ($request->filled('password')) {
                $userData['password'] = $request->input('password');
            }

            $family->user->update($userData);

            $family->update([
                'address' => $request->input('address'),
                'photo_consent' => $request->boolean('photo_consent'),
                'whatsapp_consent' => $request->boolean('whatsapp_consent'),
                'data_consent' => $request->boolean('data_consent'),
            ]);

            $pacientesEnviados = $request->input('patients', []);
            $idsConservados = array_filter(array_column($pacientesEnviados, 'id_pat'));

            // Borramos solo los pacientes quitados de la tabla
            $family->patients()->whereNotIn('id_pat', $idsConservados)->delete();

            foreach ($pacientesEnviados as $paciente) {
                if (!empty($paciente['name']) && !empty($paciente['birth_date'])) {
                    if (!empty($paciente['id_pat'])) {
                        Patient::where('id_pat', $paciente['id_pat'])->update([
                            'name' => $paciente['name'],
                            'birth_date' => $paciente['birth_date'],
                        ]);
                    } else {
                        Patient::create([
                            'id_fam' => $family->user_id,
                            'name' => $paciente['name'],
                            'birth_date' => $paciente['birth_date'],
                        ]);
                    }
                }
            }
        });

        return redirect()->route('families.index');
    }

    public function destroy(string $id)
    {
        User::findOrFail($id)->delete();

        return redirect()->route('families.index');
    }
}