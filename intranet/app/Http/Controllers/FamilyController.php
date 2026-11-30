<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Family;

class FamilyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $family = Family::get();
        return view(
            'family.listFamily',
            [
                'families' => $family
            ]
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('family.formFamily');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Family::create([
            'user_id' => request('user_id'),
            'address' => request('address'),
            'photo_consent' => $request->boolean('photo_consent'),
            'whatsapp_consent' => $request->boolean('whatsapp_consent'),
            'data_consent' => $request->boolean('data_consent')
        ]);
        return redirect()->route('families.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('family.showFamily', [
            'administrator' => $administrator
        ]);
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
    public function destroy(string $id)
    {
        //
    }
}
