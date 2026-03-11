@extends('layouts.app')

@section('title', 'Éditer une réparation')

@section('content')
<div class="row">
    <div class="col-lg-8 offset-lg-2">
        <h2 class="mb-4">Éditer la réparation</h2>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('reparations.update', $reparation) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="vehicule_id" class="form-label">Véhicule *</label>
                        <select class="form-select @error('vehicule_id') is-invalid @enderror" id="vehicule_id" name="vehicule_id" required>
                            <option value="">-- Sélectionner un véhicule --</option>
                            @foreach ($vehicules as $vehicule)
                                <option value="{{ $vehicule->id }}" @selected(old('vehicule_id', $reparation->vehicule_id) === (string)$vehicule->id)>
                                    {{ $vehicule->immatriculation }} - {{ $vehicule->marque }} {{ $vehicule->modele }}
                                </option>
                            @endforeach
                        </select>
                        @error('vehicule_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="technicien_id" class="form-label">Technicien</label>
                        <select class="form-select" id="technicien_id" name="technicien_id">
                            <option value="">-- Sans technicien assigné --</option>
                            @foreach ($techniciens as $technicien)
                                <option value="{{ $technicien->id }}" @selected(old('technicien_id', $reparation->technicien_id) === (string)$technicien->id)>
                                    {{ $technicien->prenom }} {{ $technicien->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="date" class="form-label">Date de réparation *</label>
                        <input type="date" class="form-control @error('date') is-invalid @enderror" 
                               id="date" name="date" value="{{ old('date', $reparation->date->format('Y-m-d')) }}" required>
                        @error('date')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="objet_reparation" class="form-label">Description de la réparation *</label>
                        <textarea class="form-control @error('objet_reparation') is-invalid @enderror" 
                                  id="objet_reparation" name="objet_reparation" rows="4" required>{{ old('objet_reparation', $reparation->objet_reparation) }}</textarea>
                        @error('objet_reparation')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="duree_main_oeuvre" class="form-label">Durée de main d'œuvre (minutes)</label>
                        <input type="number" class="form-control" id="duree_main_oeuvre" name="duree_main_oeuvre" value="{{ old('duree_main_oeuvre', $reparation->duree_main_oeuvre) }}" min="0" placeholder="ex: 120">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Mettre à jour</button>
                        <a href="{{ route('reparations.show', $reparation) }}" class="btn btn-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection