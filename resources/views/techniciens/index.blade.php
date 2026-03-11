@extends('layouts.app')

@section('title', 'Techniciens')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Gestion des Techniciens</h2>
    <a href="{{ route('techniciens.create') }}" class="btn btn-success">+ Ajouter un technicien</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Spécialité</th>
                    <th>Réparations</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($techniciens as $technicien)
                    <tr>
                        <td><strong>{{ $technicien->nom }}</strong></td>
                        <td>{{ $technicien->prenom }}</td>
                        <td>{{ $technicien->specialite ?? '-' }}</td>
                        <td><span class="badge bg-primary">{{ count($technicien->reparations) }}</span></td>
                        <td>
                            <a href="{{ route('techniciens.show', $technicien) }}" class="btn btn-sm btn-info btn-custom">Voir</a>
                            <a href="{{ route('techniciens.edit', $technicien) }}" class="btn btn-sm btn-warning btn-custom">Éditer</a>
                            <form action="{{ route('techniciens.destroy', $technicien) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger btn-custom" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Aucun technicien trouvé</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $techniciens->links() }}
</div>
@endsection