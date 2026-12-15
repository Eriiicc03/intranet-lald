<?php

namespace App\Http\Controllers;

use App\Mail\PublicacionesMail;
use App\Models\Medic;
use App\Models\Publication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PublicationController extends Controller
{
    /**
     * Listado de publicaciones con filtros (texto, año y revista).
     * Desde aquí también se eligen publicaciones y médicos para enviarlas por correo.
     */
    public function index(Request $request)
    {
        $publications = Publication::filtrar($request->only(['q', 'year', 'journal']))->get();

        return view('administrator.publication.listPublication', [
            'publications' => $publications,
            // Valores distintos para rellenar los desplegables de los filtros
            'years' => Publication::select('year')->distinct()->orderByDesc('year')->pluck('year'),
            'journals' => Publication::whereNotNull('journal')->select('journal')->distinct()->orderBy('journal')->pluck('journal'),
            // Médicos a los que se puede enviar el correo
            'medics' => Medic::with('user')->get(),
        ]);
    }

    public function create()
    {
        return view('administrator.publication.formPublication');
    }

    public function store(Request $request)
    {
        Publication::create($this->validar($request));

        return redirect()
            ->route('publications.index')
            ->with('success', 'Publicación creada correctamente');
    }

    /**
     * No hay vista de detalle: el listado ya enseña todos los datos.
     */
    public function show(Publication $publication)
    {
        return redirect()->route('publications.edit', $publication);
    }

    public function edit(Publication $publication)
    {
        return view('administrator.publication.editPublication', [
            'publication' => $publication
        ]);
    }

    public function update(Request $request, Publication $publication)
    {
        $publication->update($this->validar($request));

        return redirect()
            ->route('publications.index')
            ->with('success', 'Publicación actualizada correctamente');
    }

    public function destroy(Publication $publication)
    {
        $publication->delete();

        return redirect()
            ->route('publications.index')
            ->with('success', 'Publicación eliminada correctamente');
    }

    /**
     * Envía por correo las publicaciones marcadas a los médicos marcados.
     * Se manda un correo a cada médico (así nadie ve el correo de los demás).
     */
    public function send(Request $request)
    {
        $request->validate([
            'publications' => 'required|array|min:1',
            'publications.*' => 'exists:publication,id_pub',
            'medics' => 'required|array|min:1',
            'medics.*' => 'exists:medic,user_id',
        ], [
            // Mensajes propios, más claros que los de por defecto
            'publications.required' => 'Marca al menos una publicación.',
            'medics.required' => 'Marca al menos un médico.',
        ]);

        $publications = Publication::whereIn('id_pub', $request->input('publications'))->get();
        $medics = Medic::with('user')->whereIn('user_id', $request->input('medics'))->get();

        foreach ($medics as $medic) {
            Mail::to($medic->user->email)
                ->send(new PublicacionesMail($publications, $medic->user->name));
        }

        return redirect()
            ->route('publications.index')
            ->with('success', 'Correo enviado a ' . $medics->count() . ' médico(s)');
    }

    /**
     * Reglas comunes de store() y update(). Devuelve solo los campos validados.
     */
    private function validar(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'url' => 'required|url|max:255',
            'journal' => 'required|string|max:255',
        ]);
    }
}
