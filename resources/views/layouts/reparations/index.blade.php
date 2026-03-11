@extends('layouts.app')

@section('title', 'Réparations')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Gestion des Réparations</h2>
    <a href="{{ route('reparations.create') }}" class="btn btn-success">+ Ajouter une réparation</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Date</th>
                    <th>Véhicule</th>
                    <th>Technicien</th>
                    <th>Description</th>
                    <th>Durée</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reparations as $reparation)
                    <tr>
                        <td>{{ $reparation->date->format('d/m/Y') }}</td>
                        <td><strong>{{ $reparation->vehicule->immatriculation }}</strong></td>
                        <td>{{ $reparation->technicien ? $reparation->technicien->nom_complet : '-' }}</td>
                        <td>{{ Str::limit($reparation->objet_reparation, 40) }}</td>
                        <td>{{ $reparation->duree_main_oeuvre ? $reparation->duree_main_oeuvre . ' min' : '-' }}</td>
                        <td>
                            <a href="{{ route('reparations.show', $reparation) }}" class="btn btn-sm btn-info btn-custom">Voir</a>
                            <a href="{{ route('reparations.edit', $reparation) }}" class="btn btn-sm btn-warning btn-custom">Éditer</a>
                            <form action="{{ route('reparations.destroy', $reparation) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger btn-custom" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Aucune réparation trouvée</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $reparations->links() }}
</div>
@endsection