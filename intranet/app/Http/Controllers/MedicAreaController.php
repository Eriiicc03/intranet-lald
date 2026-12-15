<?php

namespace App\Http\Controllers;

use App\Models\Presentation;
use App\Models\Publication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Parte de la intranet que ven los médicos (rutas /medic, rol medic).
 */
class MedicAreaController extends Controller
{
    /**
     * Publicaciones científicas con filtros (texto, año y revista).
     * Los filtros son los mismos que en el panel del administrador (Publication::filtrar).
     */
    public function publications(Request $request)
    {
        return view('medic.listPublication', [
            'publications' => Publication::filtrar($request->only(['q', 'year', 'journal']))->get(),
            'years' => Publication::select('year')->distinct()->orderByDesc('year')->pluck('year'),
            'journals' => Publication::whereNotNull('journal')->select('journal')->distinct()->orderBy('journal')->pluck('journal'),
        ]);
    }

    /**
     * Documentación del Comité de Expertos (presentaciones médicas).
     * Todos los médicos ven el apartado, pero solo los miembros ven el contenido.
     */
    public function committee()
    {
        // El administrador lo ve todo, como si fuera miembro del Comité
        $esAdmin = Auth::guard('admin')->check();
        $medic = $esAdmin ? null : Auth::user()->medic;

        // No es miembro: enseñamos el aviso y no cargamos ninguna presentación
        if (!$esAdmin && (!$medic || !$medic->is_member)) {
            return view('medic.committee', [
                'esMiembro' => false,
                'presentations' => collect(),
            ]);
        }

        $presentations = Presentation::with(['documentPres', 'photoPres'])
            ->orderByDesc('date')
            ->get();

        return view('medic.committee', [
            'esMiembro' => true,
            'presentations' => $presentations,
        ]);
    }
}
