<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Emprunt extends Model
{
    use HasFactory;

    protected $table = 'emprunt';
    protected $primaryKey = 'id_emprunt';
    public $timestamps = false;
    
    const CREATED_AT = 'date_creation';
    const UPDATED_AT = 'date_modification';

    protected $fillable = [
        'id_utilisateur',
        'id_exemplaire',
        'date_emprunt',
        'date_retour_prevue',
        'date_retour_effective',
        'nombre_renouvellements',
        'statut',
        'notes',
    ];

    protected $casts = [
        'date_emprunt' => 'date',
        'date_retour_prevue' => 'date',
        'date_retour_effective' => 'date',
    ];

    // Relations
    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur', 'id_utilisateur');
    }

    public function exemplaire()
    {
        return $this->belongsTo(Exemplaire::class, 'id_exemplaire', 'id_exemplaire');
    }

    public function penalites()
    {
        return $this->hasMany(Penalite::class, 'id_emprunt', 'id_emprunt');
    }
}
