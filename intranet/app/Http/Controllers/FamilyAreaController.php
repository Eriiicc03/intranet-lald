<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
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
     * Encuentros de familias (trobades): los próximos y los que ya se han hecho.
     */
    public function meetings()
    {
        // Desde hoy en adelante, el más cercano primero
        $proximos = Meeting::whereDate('date', '>=', today())
            ->orderBy('date')
            ->orderBy('time')
            ->get();

        // Los anteriores, el más reciente primero, con sus fotos
        $pasados = Meeting::with('photoMees')
            ->whereDate('date', '<', today())
            ->orderByDesc('date')
            ->get();

        return view('family.listMeeting', [
            'proximos' => $proximos,
            'pasados' => $pasados,
        ]);
    }

    /**
     * Las solicitudes de servicio de la familia que ha iniciado sesión
     * y el formulario para pedir una nueva.
     */
    public function requests()
    {
        $esAdmin = Auth::guard('admin')->check();

        $query = FamilyRequest::with(['service', 'family.user'])->latest();

        // La familia solo ve las suyas; el administrador las ve todas
        if (!$esAdmin) {
            $query->where('user_id', Auth::id());
        }

        return view('family.listRequest', [
            'requests' => $query->get(),
            'services' => Service::TYPES,
            'esAdmin' => $esAdmin,
        ]);
    }

    /**
     * Guarda una solicitud nueva. Siempre empieza como "Pendiente";
     * el estado solo lo cambia el administrador.
     */
    public function storeRequest(Request $request)
    {
        // El administrador no es una familia: las solicitudes las crea desde Familias
        if (Auth::guard('admin')->check()) {
            return redirect()
                ->route('family.requests')
                ->with('error', 'Como administrador, crea las solicitudes desde Familias > Solicitar servicio.');
        }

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
