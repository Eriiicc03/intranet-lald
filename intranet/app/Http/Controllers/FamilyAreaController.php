<?php

namespace App\Http\Controllers;

use App\Models\Request as FamilyRequest;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Parte de la intranet que ven las familias (rutas /family, rol family).
 */
class FamilyAreaController extends Controller
{
    /**
     * Las solicitudes de servicio de la familia que ha iniciado sesión
     * y el formulario para pedir una nueva.
     */
    public function requests()
    {
        // Solo las suyas: filtramos por su user_id
        $requests = FamilyRequest::with('service')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('family.listRequest', [
            'requests' => $requests,
            'services' => Service::TYPES,
        ]);
    }

    /**
     * Guarda una solicitud nueva. Siempre empieza como "Pendiente";
     * el estado solo lo cambia el administrador.
     */
    public function storeRequest(Request $request)
    {
        $request->validate([
            'type' => ['required', Rule::in(array_keys(Service::TYPES))],
            'observations' => 'nullable|string|max:1000',
        ]);

        $service = Service::firstOrCreate([
            'type' => $request->input('type'),
        ]);

        FamilyRequest::create([
            // El user_id sale de la sesión, nunca del formulario
            'user_id' => Auth::id(),
            'id_service' => $service->id_service,
            'status' => 'pending',
            'observations' => $request->input('observations'),
        ]);

        return redirect()
            ->route('family.requests')
            ->with('success', 'Solicitud enviada. La asociación se pondrá en contacto contigo.');
    }
}
