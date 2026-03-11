<?php

namespace App\Http\Controllers;

use App\Models\Technicien;
use Illuminate\Http\Request;

class TechniciensController extends Controller
{
    public function index()
    {
        $techniciens = Technicien::with('reparations')->paginate(10);
        return view('techniciens.index', compact('techniciens'));
    }

    public function create()
    {
        return view('techniciens.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'specialite' => 'nullable|string|max:255',
        ]);

        Technicien::create($validated);

        return redirect()->route('techniciens.index')
                       ->with('success', 'Technicien créé avec succès');
    }

    public function show(Technicien $technicien)
    {
        $technicien->load('reparations.vehicule');
        return view('techniciens.show', compact('technicien'));
    }

    public function edit(Technicien $technicien)
    {
        return view('techniciens.edit', compact('technicien'));
    }

    public function update(Request $request, Technicien $technicien)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'specialite' => 'nullable|string|max:255',
        ]);

        $technicien->update($validated);

        return redirect()->route('techniciens.show', $technicien)
                       ->with('success', 'Technicien mis à jour avec succès');
    }

    public function destroy(Technicien $technicien)
    {
        $technicien->delete();
        return redirect()->route('techniciens.index')
                       ->with('success', 'Technicien supprimé avec succès');
    }
}

