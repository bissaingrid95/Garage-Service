@extends('layouts.app')

@section('title', 'Détail de la réparation')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Réparation du {{ $reparation->date->format('d/m/Y') }}</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Véhicule :</strong></p>
                        <p>
                            <a href="{{ route('vehicules.show', $reparation->vehicule) }}">
                                {{ $reparation->vehicule->immatriculation }}
                            </a>
                            <br>
                            {{ $reparation->vehicule->marque }} {{ $reparation->vehicule->modele }} ({{ $reparation->vehicule->annee }})
                        </p>
                    </div>
                    <div class="col-md-6">
                        