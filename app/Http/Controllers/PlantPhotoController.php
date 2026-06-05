<?php

namespace App\Http\Controllers;

use App\Models\PlantPhoto;
use App\Models\Plant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class PlantPhotoController extends Controller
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

        return view('plant_photos.create', compact('plants'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'plant_id' => 'required|exists:plants,id',
            'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $path = $request->file('photo')
            ->store('plants', 'public');

        PlantPhoto::create([
            'plant_id' => $request->plant_id,
            'photo_path' => $path
        ]);

        return redirect('/plant-photos/create')
            ->with('success', 'Foto subida correctamente');
    }
    /**
     * Display the specified resource.
     */
    public function show(PlantPhoto $plantPhoto)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PlantPhoto $plantPhoto)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PlantPhoto $plantPhoto)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PlantPhoto $plantPhoto)
    {
        //
    }
}
