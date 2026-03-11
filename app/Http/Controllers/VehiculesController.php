<?php

namespace App\Http\Controllers;

use App\Models\Vehicule;
use Illuminate\Http\Request;

class VehiculesController extends Controller
{
    public function index()
    {
        $vehicules = Vehicule::with('reparations')->paginate(10);
        return view('layouts.vehicules.index', compact('vehicules'));
    }

    public function create()
    {
        return view('layouts.vehicules.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'immatriculation' => 'required|string|unique:vehicules',
            'marque' => 'nullable|string',
            'modele' => 'nullable|string',
            'couleur' => 'nullable|string',
            'annee' => 'nullable|integer|min:1900|max:' . date('Y'),
            'kilometrage' => 'nullable|integer',
            'carrosserie' => 'nullable|string',
            'energie' => 'nullable|in:essence,diesel,hybride,électrique',
            'boite' => 'nullable|in:manuelle,automatique',
        ]);

        Vehicule::create($validated);

        return redirect()->route('vehicules.index')
                       ->with('success', 'Véhicule créé avec succès');
    }

    public function show(Vehicule $vehicule)
    {
        $vehicule->load('reparations.technicien');
        return view('layouts.vehicules.show', compact('vehicule'));
    }

    public function edit(Vehicule $vehicule)
    {
        return view('layouts.vehicules.edit', compact('vehicule'));
    }

    public function update(Request $request, Vehicule $vehicule)
    {
        $validated = $request->validate([
            'immatriculation' => 'required|string|unique:vehicules,immatriculation,' . $vehicule->id,
            'marque' => 'nullable|string',
            'modele' => 'nullable|string',
            'couleur' => 'nullable|string',
            'annee' => 'nullable|integer|min:1900|max:' . date('Y'),
            'kilometrage' => 'nullable|integer',
            'carrosserie' => 'nullable|string',
            'energie' => 'nullable|in:essence,diesel,hybride,électrique',
            'boite' => 'nullable|in:manuelle,automatique',
        ]);

        $vehicule->update($validated);

        return redirect()->route('vehicules.show', $vehicule)
                       ->with('success', 'Véhicule mis à jour avec succès');
    }

    public function destroy(Vehicule $vehicule)
    {
        $vehicule->delete();
        return redirect()->route('vehicules.index')
                       ->with('success', 'Véhicule supprimé avec succès');
    }
}

