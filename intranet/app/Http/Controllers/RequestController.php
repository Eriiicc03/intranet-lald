<?php

namespace App\Http\Controllers;

use App\Models\Request as FamilyRequest;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RequestController extends Controller
{
    /**
     * Listado de solicitudes. Primero las pendientes, después las tramitadas
     * y al final las cerradas. Dentro de cada estado, las más nuevas arriba.
     * Se puede filtrar por estado con ?status=pending
     */
    public function index(Request $request)
    {
        $query = FamilyRequest::with(['family.user', 'service'])
            ->orderByRaw("FIELD(status, 'pending', 'processed', 'closed')")
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        return view('administrator.request.listRequest', [
            'requests' => $query->get(),
            'statuses' => FamilyRequest::STATUSES,
        ]);
    }

    /**
     * Crea una solicitud nueva (desde el panel de familias del administrador).
     * Cada vez se crea una fila nueva: una familia puede pedir varias veces el mismo servicio.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:family,user_id',
            'type' => ['required', Rule::in(array_keys(Service::TYPES))],
            'observations' => 'nullable|string|max:1000',
        ]);

        $service = Service::firstOrCreate([
            'type' => $request->input('type'),
        ]);

        FamilyRequest::create([
            'user_id' => $request->input('user_id'),
            'id_service' => $service->id_service,
            'status' => 'pending',
            'observations' => $request->input('observations'),
        ]);

        return back()->with('success', 'Solicitud registrada correctamente');
    }

    /**
     * Cambia el estado de la solicitud.
     * Si la petición viene de JavaScript (fetch) devolvemos JSON y la página no se recarga.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'status' => ['required', Rule::in(array_keys(FamilyRequest::STATUSES))],
        ]);

        $solicitud = FamilyRequest::findOrFail($id);
        $solicitud->update([
            'status' => $request->input('status'),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Estado cambiado a "' . $solicitud->status_label . '"',
            ]);
        }

        return back()->with('success', 'Estado actualizado');
    }

    public function destroy(string $id)
    {
        FamilyRequest::findOrFail($id)->delete();

        return back()->with('success', 'Solicitud eliminada');
    }
}
