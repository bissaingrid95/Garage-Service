@extends('layouts.app')

@section('title', 'Accueil - Gestion Garage')

@section('content')
<div class="row mt-5">
    <div class="col-lg-8 offset-lg-2 text-center">
        <h1 class="mb-4">Bienvenue dans le Système de Gestion de Garage</h1>
        <p class="lead text-muted mb-5">Gérez efficacement vos véhicules, techniciens et réparations</p>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">🚗 Véhicules</h5>
                        <p class="card-text">Gérez l'inventaire de vos véhicules</p>
                        <a href="{{ route('vehicules.index') }}" class="btn btn-primary btn-sm">Accéder</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">👨‍🔧 Techniciens</h5>
                        <p class="card-text">Gérez votre équipe de techniciens</p>
                        <a href="{{ route('techniciens.index') }}" class="btn btn-primary btn-sm">Accéder</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">🔧 Réparations</h5>
                        <p class="card-text">Suivi des travaux de réparation</p>
                        <a href="{{ route('reparations.index') }}" class="btn btn-primary btn-sm">Accéder</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection