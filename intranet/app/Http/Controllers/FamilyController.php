<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Family;
use App\Models\User;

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
    $user = User::create([
        'name' => $request->input('name'),
        'email' => $request->input('email'),
        'phone' => $request->input('phone'),
        'password' => $request->input('password'),
        'role' => 'family',
    ]);

        Family::create([
            'user_id' => $user->id,
            'address' => $request->input('address'),
            'photo_consent' => $request->boolean('photo_consent'),
            'whatsapp_consent' => $request->boolean('whatsapp_consent'),
            'data_consent' => $request->boolean('data_consent'),
        ]);

        return redirect()->route('families.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $family = Family::findOrFail($id);

        return view('family.showFamily', [
            'family' => $family
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $family = Family::with('user')->findOrFail($id);

        return view('family.formFamily', [
            'family' => $family
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, string $id)
{
    $family = Family::with('user')->findOrFail($id);

    $userData = [
        'name' => $request->input('name'),
        'email' => $request->input('email'),
        'phone' => $request->input('phone'),
    ];

    if ($request->filled('password')) {
        $userData['password'] = $request->input('password');
    }

    $family->user->update($userData);

    $family->update([
        'address' => $request->input('address'),
        'photo_consent' => $request->boolean('photo_consent'),
        'whatsapp_consent' => $request->boolean('whatsapp_consent'),
        'data_consent' => $request->boolean('data_consent'),
    ]);

    return redirect()->route('families.index');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('families.index');
    }
}