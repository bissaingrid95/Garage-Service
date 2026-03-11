@extends('layouts.app')

@section('title', 'Véhicules')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Gestion des Véhicules</h2>
    <a href="{{ route('vehicules.create') }}" class="btn btn-success">+ Ajouter un véhicule</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Immatriculation</th>
                    <th>Marque</th>
                    <th>Modèle</th>
                    <th>Année</th>
                    <th>Énergie</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($vehicules as $vehicule)
                    <tr>
                        <td><strong>{{ $vehicule->immatriculation }}</strong></td>
                        <td>{{ $vehicule->marque ?? '-' }}</td>
                        <td>{{ $vehicule->modele ?? '-' }}</td>
                        <td>{{ $vehicule->annee ?? '-' }}</td>
                        <td>
                            @if ($vehicule->energie)
                                <span class="badge bg-info">{{ $vehicule->energie }}</span>
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('vehicules.show', $vehicule) }}" class="btn btn-sm btn-info btn-custom">Voir</a>
                            <a href="{{ route('vehicules.edit', $vehicule) }}" class="btn btn-sm btn-warning btn-custom">Éditer</a>
                            <form action="{{ route('vehicules.destroy', $vehicule) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger btn-custom" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Aucun véhicule trouvé</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $vehicules->links() }}
</div>
@endsection