<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlantController;
use App\Http\Controllers\CareEventController;
use App\Http\Controllers\PlantPhotoController;
use App\Models\Plant;
use Illuminate\Support\Facades\Auth;

// La ruta raíz redirige al dashboard si está logueado, o al login si no
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    $plants = Plant::where('user_id', Auth::id())->get();

    return view('dashboard', [
        'totalPlants'  => $plants->count(),
        'greenPlants'  => $plants->filter(fn($p) => $p->getStatus() === 'VERDE')->count(),
        'orangePlants' => $plants->filter(fn($p) => $p->getStatus() === 'NARANJA')->count(),
        'redPlants'    => $plants->filter(fn($p) => $p->getStatus() === 'ROJO')->count(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('plants', PlantController::class);
    Route::resource('care-events', CareEventController::class);
    Route::resource('plant-photos', PlantPhotoController::class);
});

require __DIR__ . '/auth.php';