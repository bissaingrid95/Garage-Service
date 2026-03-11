<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Technicien extends Model
{
    // Spécifier la table (optionnel car Laravel le détecte automatiquement)
    protected $table = 'techniciens';
    
    // Champs autorisés pour l'assignation massive
    protected $fillable = [
        'nom',
        'prenom',
        'specialite',
    ];

    // Relation avec les réparations
    public function reparations()
    {
        return $this->hasMany(Reparation::class);
    }
}
