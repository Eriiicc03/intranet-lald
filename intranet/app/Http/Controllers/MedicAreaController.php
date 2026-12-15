<?php

namespace App\Http\Controllers;

use App\Models\Presentation;
use App\Models\Publication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Parte de la intranet que ven los médicos (rutas /medic, rol medic).
 *
 * Todo el contenido (publicaciones y documentación del Comité) es solo para
 * los miembros del Comité de Expertos. Los demás médicos ven que los apartados
 * existen, pero solo un aviso invitándoles a formar parte.
 * Los médicos no publican nada: el administrador recibe la información y la publica.
 */
class MedicAreaController extends Controller
{
    /**
     * Publicaciones científicas con filtros (texto, año y revista).
     * Los filtros son los mismos que en el panel del administrador (Publication::filtrar).
     */
    public function publications(Request $request)
    {
        if (!$this->puedeVerContenido()) {
            return view('medic.listPublication', [
                'esMiembro' => false,
                'publications' => collect(),
                'years' => collect(),
                'journals' => collect(),
            ]);
        }

        return view('medic.listPublication', [
            'esMiembro' => true,
            'publications' => Publication::filtrar($request->only(['q', 'year', 'journal']))->get(),
            'years' => Publication::select('year')->distinct()->orderByDesc('year')->pluck('year'),
            'journals' => Publication::whereNotNull('journal')->select('journal')->distinct()->orderBy('journal')->pluck('journal'),
        ]);
    }

    /**
     * Documentación del Comité de Expertos (presentaciones médicas).
     */
    public function committee()
    {
        // No es miembro: enseñamos el aviso y no cargamos ninguna presentación
        if (!$this->puedeVerContenido()) {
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

    /**
     * true si es miembro del Comité o es administrador (el administrador lo ve todo).
     */
    private function puedeVerContenido(): bool
    {
        if (Auth::guard('admin')->check()) {
            return true;
        }

        $medic = Auth::user()->medic;

        return $medic && $medic->is_member;
    }
}
