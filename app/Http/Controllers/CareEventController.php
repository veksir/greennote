<?php

namespace App\Http\Controllers;

use App\Models\CareEvent;
use Illuminate\Http\Request;
use App\Models\Plant;
use Illuminate\Support\Facades\Auth;

class CareEventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $plants = Plant::where('user_id', Auth::id())->get();

        return view('care_events.create', compact('plants'));
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        CareEvent::create([
            'plant_id' => $request->plant_id,
            'action_type' => $request->action_type,
            'notes' => $request->notes,
        ]);

        return redirect('/care-events/create');
    }

    /**
     * Display the specified resource.
     */
    public function show(CareEvent $careEvent)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CareEvent $careEvent)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CareEvent $careEvent)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CareEvent $careEvent)
    {
        //
    }
}
