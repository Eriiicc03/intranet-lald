<?php

namespace App\Http\Controllers;

use App\Models\Request as FamilyRequest;
use App\Models\Service;
use Illuminate\Http\Request;

class RequestController extends Controller
{
    public function index()
    {
        $requests = FamilyRequest::with(['family.user', 'service'])
            ->orderByRaw("FIELD(status, 'pending', 'accepted', 'rejected')")
            ->get();

        return view('administrator.request.listRequest', [
            'requests' => $requests,
        ]);
    }

    public function store(Request $request)
    {
        $service = Service::firstOrCreate([
            'type' => $request->input('type'),
        ]);

        FamilyRequest::updateOrCreate(
            [
                'user_id' => $request->input('user_id'),
                'id_service' => $service->id_service,
            ],
            [
                'status' => 'pending',
                'observations' => $request->input('observations'),
            ]
        );

        return back();
    }

    public function update(Request $request, string $id)
    {
        $solicitud = FamilyRequest::where('user_id', $id)
            ->where('id_service', $request->input('id_service'))
            ->firstOrFail();

        $solicitud->update([
            'status' => $request->input('status'),
        ]);

        return back();
    }

    public function destroy(Request $request, string $id)
    {
        FamilyRequest::where('user_id', $id)
            ->where('id_service', $request->input('id_service'))
            ->delete();

        return back();
    }
}