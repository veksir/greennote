<?php

namespace App\Http\Controllers;

use App\Models\Plant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class PlantController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $plants = Plant::where('user_id', Auth::id())
            ->get();

        return view('plants.index', compact('plants'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('plants.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Plant::create([
            'name' => $request->name,
            'species' => $request->species,
            'location' => $request->location,
            'acquisition_date' => $request->acquisition_date,
            'user_id' => Auth::id(),
        ]);

        return redirect('/plants/create')
            ->with('success', 'Planta registrada correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Plant $plant)
    {
        if ($plant->user_id !== Auth::id()) {
            abort(403);
        }

        $events = $plant->careEvents()
            ->latest()
            ->get();

        $firstPhoto = $plant->photos()
            ->oldest()
            ->first();

        $lastPhoto = $plant->photos()
            ->latest()
            ->first();

        return view(
            'plants.show',
            compact(
                'plant',
                'events',
                'firstPhoto',
                'lastPhoto'
            )
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Plant $plant)
    {
        if ($plant->user_id !== Auth::id()) {
            abort(403);
        }

        return view('plants.edit', compact('plant'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Plant $plant)
    {
        if ($plant->user_id !== Auth::id()) {
            abort(403);
        }

        $plant->update([
            'name' => $request->name,
            'species' => $request->species,
            'location' => $request->location,
            'acquisition_date' => $request->acquisition_date,
        ]);

        return redirect()->route('plants.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Plant $plant)
    {
        if ($plant->user_id !== Auth::id()) {
            abort(403);
        }

        $plant->delete();

        return redirect()->route('plants.index');
    }
}
