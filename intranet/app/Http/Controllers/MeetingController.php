<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meeting;
use Illuminate\Support\Facades\Storage;

class MeetingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $meetings = Meeting::withCount('photoMees')->get();
        return view(
            'administrator.meeting.listMeeting',
            [
                'meetings' => $meetings
            ]
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('administrator.meeting.formMeeting');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validar($request);

        $data = [
            'name' => $request->input('name'),
            'date' => $request->input('date'),
            'time' => $request->input('time'),
            'city' => $request->input('city'),
            'description' => $request->input('description'),
        ];

        if ($request->hasFile('pdf_info')) {
            $data['pdf_info'] = $request->file('pdf_info')->store('meetings', 'public');
        }

        Meeting::create($data);

        return redirect()
            ->route('meetings.index')
            ->with('success', 'Meeting creado correctamente');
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
    public function edit(Meeting $meeting)
    {
        return view(
            "administrator.meeting.editMeeting",
            [
                'meeting' => $meeting
            ]
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Meeting $meeting)
    {
        $this->validar($request);

        $data = [
            'name' => $request->input('name'),
            'date' => $request->input('date'),
            'time' => $request->input('time'),
            'city' => $request->input('city'),
            'description' => $request->input('description'),
        ];

        // Solo se cambia el PDF si se ha subido uno nuevo
        if ($request->hasFile('pdf_info')) {
            if ($meeting->pdf_info) {
                Storage::disk('public')->delete($meeting->pdf_info);
            }
            $data['pdf_info'] = $request->file('pdf_info')->store('meetings', 'public');
        }

        $meeting->update($data);

        return redirect()
            ->route('meetings.index')
            ->with('success', 'Meeting actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Meeting $meeting)
    {
        // 1. Borrar la carpeta con todas las fotos del meeting
        Storage::disk('public')->deleteDirectory("meetings/{$meeting->id_meet}");

        // 2. Borrar el PDF, si tiene
        if ($meeting->pdf_info) {
            Storage::disk('public')->delete($meeting->pdf_info);
        }

        // 3. Borrar el meeting (el cascade se lleva las filas de photo_mee)
        $meeting->delete();

        return redirect()
            ->route('meetings.index')
            ->with('success', 'Meeting eliminado correctamente');
    }

    /**
     * Reglas de validación comunes a store() y update().
     */
    private function validar(Request $request): void
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => 'required',
            'city' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'pdf_info' => 'nullable|file|mimes:pdf|max:20480',
        ]);
    }
}
