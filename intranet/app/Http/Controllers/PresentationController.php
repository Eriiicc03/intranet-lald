<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Presentation;
use Illuminate\Support\Facades\Storage;

class PresentationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $presentations = Presentation::withCount(['photoPres', 'documentPres'])->get();
        return view(
            'administrator.presentation.listPresentation',
            [
                'presentations' => $presentations
            ]
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('administrator.presentation.formPresentation');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validar($request);

        $data = [
            'title' => $request->input('title'),
            'speaker' => $request->input('speaker'),
            'date' => $request->input('date'),
            'city' => $request->input('city'),
            'minutes' => $request->input('minutes'),
            'address' => $request->input('address'),
        ];

        if ($request->hasFile('pdf_info')) {
            $data['pdf_info'] = $request->file('pdf_info')->store('presentations', 'public');
        }
        Presentation::create($data);

        return redirect()
            ->route('presentations.index')
            ->with('success', 'Presentation creada correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Presentation $presentation)
    {
        return view(
            'administrator.presentation.editPresentation',
            [
                'presentation' => $presentation
            ]
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Presentation $presentation)
    {
        $this->validar($request);

        $data = [
            'title' => $request->input('title'),
            'speaker' => $request->input('speaker'),
            'date' => $request->input('date'),
            'city' => $request->input('city'),
            'minutes' => $request->input('minutes'),
            'address' => $request->input('address'),
        ];

        if ($request->hasFile('pdf_info')) {
            if ($presentation->pdf_info) {
                Storage::disk('public')->delete($presentation->pdf_info);
            }
            $data['pdf_info'] = $request->file('pdf_info')->store('presentations', 'public');
        }
        $presentation->update($data);

        return redirect()
            ->route('presentations.index')
            ->with('success', 'Presentation actualizada correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Presentation $presentation)
    {
        // Borrar la carpeta con las fotos de la presentation
        Storage::disk('public')->deleteDirectory("presentations/{$presentation->id_pres}");


        //Borrar PDF
        if ($presentation->pdf_info) {
            Storage::disk('public')->delete($presentation->pdf_info);
        }
        $presentation->delete();

        return redirect()
            ->route('presentations.index')
            ->with('success', 'Presentacion eliminada correctamente');
    }

    /**
     * Reglas de validación comunes a store() y update().
     * Si algo falla, Laravel vuelve al formulario con los errores.
     */
    private function validar(Request $request): void
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'speaker' => 'required|string|max:255',
            'date' => 'required|date',
            'city' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'pdf_info' => 'nullable|file|mimes:pdf|max:20480',
        ]);
    }
}
