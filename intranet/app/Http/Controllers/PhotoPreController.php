<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Presentation;
use App\Models\PhotoPre;
use Illuminate\Support\Facades\Storage;

class PhotoPreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Presentation $presentation)
    {
        return view('administrator.presentation.photo_pre.listPhotoPres', [
            'presentation' => $presentation,
            'photos' => $presentation->photoPres,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Presentation $presentation)
    {
        $request->validate([
            'photos' => 'required|array',
            'photos.*' => 'image|max:5120',
        ]);

        foreach ($request->file('photos') as $file) {
            $presentation->photoPres()->create([
                'path' => $file->store("presentations/{$presentation->id_pres}", 'public'),
            ]);
        }
        return back()->with('success', 'Fotos subidas correctamente');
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Presentation $presentation, PhotoPre $photo)
    {
        Storage::disk('public')->delete($photo->path);
        $photo->delete();

        return back()->with('success', 'Foto eliminada');
    }
}
