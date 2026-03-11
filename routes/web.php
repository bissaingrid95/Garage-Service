<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VehiculesController;
use App\Http\Controllers\TechniciensController;
use App\Http\Controllers\ReparationController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Routes pour les véhicules
Route::resource('vehicules', VehiculesController::class);

// Routes pour les techniciens
Route::resource('techniciens', TechniciensController::class);

// Routes pour les réparations
Route::resource('reparations', ReparationController::class);
