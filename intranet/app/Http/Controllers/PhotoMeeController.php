<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meeting;
use App\Models\PhotoMee;
use Illuminate\Support\Facades\Storage;

class PhotoMeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Meeting $meeting)
    {
        return view('administrator.meeting.photo_mee.listPhotoMee', [
            'meeting' => $meeting,
            'photos' => $meeting->photoMees,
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
    public function store(Request $request, Meeting $meeting)
    {
        $request->validate([
            'photos' => 'required|array',
            'photos.*' => 'image|max:5120',
        ]);

        foreach ($request->file('photos') as $file) {
            $meeting->photoMees()->create([
                'path' => $file->store("meetings/{$meeting->id_meet}", 'public')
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
    public function destroy(PhotoMee $photo)
    {
        Storage::disk('public')->delete($photo->path);
        $photo->delete();

        return back()->with('success', 'Foto eliminada');
    }
}
