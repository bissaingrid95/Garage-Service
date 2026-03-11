@extends('layouts.app')

@section('title', 'Détail du technicien')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">{{ $technicien->prenom }} {{ $technicien->nom }}</h5>
            </div>
            <div class="card-body">
                <p><strong>Spécialité :</strong> {{ $technicien->specialite ?? '-' }}</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0">Réparations effectuées ({{ count($technicien->reparations) }})</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Véhicule</th>
                            <th>Description</th>
                            <th>Durée</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($technicien->reparations as $reparation)
                            <tr>
                                <td>{{ $reparation->date->format('d/m/Y') }}</td>
                                <td>
                                    <a href="{{ route('vehicules.show', $reparation->vehicule) }}">
                                        {{ $reparation->vehicule->immatriculation }}
                                    </a>
                                </td>
                                <td>{{ Str::limit($reparation->objet_reparation, 40) }}</td>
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
                <a href="{{ route('techniciens.edit', $technicien) }}" class="btn btn-warning">Éditer</a>
                <a href="{{ route('techniciens.index') }}" class="btn btn-secondary">Retour</a>
                <form action="{{ route('techniciens.destroy', $technicien) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection