<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exemplaire extends Model
{
    use HasFactory;

    protected $table = 'exemplaire';
    protected $primaryKey = 'id_exemplaire';
    public $timestamps = false;
    
    const CREATED_AT = 'date_creation';
    const UPDATED_AT = 'date_modification';

    protected $fillable = [
        'isbn',
        'id_succursale',
        'numero_exemplaire',
        'date_acquisition',
        'prix_achat',
        'etat',
        'date_dernier_entretien',
        'notes',
        'code_barre',
    ];

    protected $casts = [
        'date_acquisition' => 'date',
        'date_dernier_entretien' => 'date',
        'prix_achat' => 'decimal:2',
    ];

    // Relations
    public function ouvrage()
    {
        return $this->belongsTo(Ouvrage::class, 'isbn', 'isbn');
    }

    public function succursale()
    {
        return $this->belongsTo(Succursale::class, 'id_succursale', 'id_succursale');
    }

    public function emprunts()
    {
        return $this->hasMany(Emprunt::class, 'id_exemplaire', 'id_exemplaire');
    }

    public function getDisponibleAttribute()
    {
        // Check if there are any active loans (date_retour_effective is null)
        return !$this->emprunts()->whereNull('date_retour_effective')->exists();
    }
}
