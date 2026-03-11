@extends('layouts.app')

@section('title', 'Détail du véhicule')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">{{ $vehicule->immatriculation }}</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Marque :</strong> {{ $vehicule->marque ?? '-' }}</p>
                        <p><strong>Modèle :</strong> {{ $vehicule->modele ?? '-' }}</p>
                        <p><strong>Couleur :</strong> {{ $vehicule->couleur ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Année :</strong> {{ $vehicule->annee ?? '-' }}</p>
                        <p><strong>Kilométrage :</strong> {{ $vehicule->kilometrage ? number_format($vehicule->kilometrage, 0, ',', ' ') . ' km' : '-' }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Carrosserie :</strong> {{ $vehicule->carrosserie ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Énergie :</strong> 
                            @if ($vehicule->energie)
                                <span class="badge bg-info">{{ $vehicule->energie }}</span>
                            @else
                                -
                            @endif
                        </p>
                        <p><strong>Boîte :</strong> {{ $vehicule->boite ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0">Réparations ({{ count($vehicule->reparations) }})</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Description</th>
                            <th>Technicien</th>
                            <th>Durée</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($vehicule->reparations as $reparation)
                            <tr>
                                <td>{{ $reparation->date->format('d/m/Y') }}</td>
                                <td>{{ Str::limit($reparation->objet_reparation, 40) }}</td>
                                <td>{{ $reparation->technicien ? $reparation->technicien->nom_complet : '-' }}</td>
                                <td>{{ $reparation->duree_main_oeuvre ? $reparation->duree_main_oeuvre . ' min' : '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">Aucune réparation</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h6 class="mb-0">Actions</h6>
            </div>
            <div class="card-body d-flex flex-column gap-2">
                <a href="{{ route('vehicules.edit', $vehicule) }}" class="btn btn-warning">Éditer</a>
                <a href="{{ route('reparations.create') }}" class="btn btn-info">Ajouter une réparation</a>
                <a href="{{ route('vehicules.index') }}" class="btn btn-secondary">Retour</a>
                <form action="{{ route('vehicules.destroy', $vehicule) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection