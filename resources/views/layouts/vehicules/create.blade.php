@extends('layouts.app')

@section('title', 'Créer un véhicule')

@section('content')
<div class="row">
    <div class="col-lg-8 offset-lg-2">
        <h2 class="mb-4">Ajouter un nouveau véhicule</h2>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('vehicules.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="immatriculation" class="form-label">Immatriculation *</label>
                        <input type="text" class="form-control @error('immatriculation') is-invalid @enderror" 
                               id="immatriculation" name="immatriculation" value="{{ old('immatriculation') }}" required>
                        @error('immatriculation')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="marque" class="form-label">Marque</label>
                            <input type="text" class="form-control" id="marque" name="marque" value="{{ old('marque') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="modele" class="form-label">Modèle</label>
                            <input type="text" class="form-control" id="modele" name="modele" value="{{ old('modele') }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="couleur" class="form-label">Couleur</label>
                            <input type="text" class="form-control" id="couleur" name="couleur" value="{{ old('couleur') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="annee" class="form-label">Année</label>
                            <input type="number" class="form-control" id="annee" name="annee" value="{{ old('annee') }}" min="1900" max="{{ date('Y') }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="kilometrage" class="form-label">Kilométrage</label>
                        <input type="number" class="form-control" id="kilometrage" name="kilometrage" value="{{ old('kilometrage') }}" min="0">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="carrosserie" class="form-label">Carrosserie</label>
                            <input type="text" class="form-control" id="carrosserie" name="carrosserie" value="{{ old('carrosserie') }}" placeholder="ex: Berline, SUV, Break">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="energie" class="form-label">Énergie</label>
                            <select class="form-select" id="energie" name="energie">
                                <option value="">-- Sélectionner --</option>
                                <option value="essence" @selected(old('energie') === 'essence')>Essence</option>
                                <option value="diesel" @selected(old('energie') === 'diesel')>Diesel</option>
                                <option value="hybride" @selected(old('energie') === 'hybride')>Hybride</option>
                                <option value="électrique" @selected(old('energie') === 'électrique')>Électrique</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="boite" class="form-label">Boîte de vitesse</label>
                        <select class="form-select" id="boite" name="boite">
                            <option value="">-- Sélectionner --</option>
                            <option value="manuelle" @selected(old('boite') === 'manuelle')>Manuelle</option>
                            <option value="automatique" @selected(old('boite') === 'automatique')>Automatique</option>
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Créer le véhicule</button>
                        <a href="{{ route('vehicules.index') }}" class="btn btn-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection