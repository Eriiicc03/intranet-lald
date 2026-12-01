<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meeting;

class MeetingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $meetings = Meeting::get();
        return view(
            'meeting.listMeeting',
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
        return view('meeting.formMeeting');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Meeting::create([
            'name' => request('name'),
            'date' => request('date'),
            'time' => request('time'),
            'city' => request('city'),
            'pdf_info' => ('pdf_info')
        ]);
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
            "meeting.editMeeting",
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
        $data = [
            'name' => $request->input('name'),
            'date' => $request->input('date'),
            'time' => $request->input('time'),
            'city' => $request->input('city'),
        ];

        // Solo se cambia el PDF si se ha subido uno nuevo
        if ($request->hasFile('pdf_info')) {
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
        $meeting->delete();

        return redirect()
            ->route('meetings.index')
            ->with('success', 'Meeting eliminado correctamente');
    }
}
