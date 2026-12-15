<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Presentation;
use App\Models\DocumentPre;
use Illuminate\Support\Facades\Storage;

/**
 * Documentos de una presentación médica (PDF, acta, orden del día...).
 * Funciona igual que PhotoPreController: una lista con un formulario para subir.
 */
class DocumentPreController extends Controller
{
    /**
     * Lista de documentos de la presentación y formulario para subir uno nuevo.
     */
    public function index(Presentation $presentation)
    {
        return view('administrator.presentation.document_pre.listDocumentPres', [
            'presentation' => $presentation,
            'documents' => $presentation->documentPres,
            'types' => DocumentPre::TYPES,
        ]);
    }

    /**
     * Sube el documento con el tipo elegido en el desplegable.
     */
    public function store(Request $request, Presentation $presentation)
    {
        $request->validate([
            // El tipo tiene que ser una de las claves de DocumentPre::TYPES
            'type' => ['required', Rule::in(array_keys(DocumentPre::TYPES))],
            'document' => 'required|file|mimes:pdf,doc,docx,odt,ppt,pptx|max:20480',
        ]);

        $file = $request->file('document');

        $presentation->documentPres()->create([
            'type' => $request->input('type'),
            'name' => $file->getClientOriginalName(),
            'path' => $file->store("presentations/{$presentation->id_pres}/documents", 'public'),
        ]);

        return back()->with('success', 'Documento subido correctamente');
    }

    /**
     * Borra el archivo del disco y la fila de la base de datos.
     */
    public function destroy(Presentation $presentation, DocumentPre $document)
    {
        Storage::disk('public')->delete($document->path);
        $document->delete();

        return back()->with('success', 'Documento eliminado');
    }
}
