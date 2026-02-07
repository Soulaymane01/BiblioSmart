<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Succursale extends Model
{
    use HasFactory;

    protected $table = 'succursale';
    protected $primaryKey = 'id_succursale';
    public $timestamps = false; // We have date_creation but usually handled manually or DB default

    protected $fillable = [
        'nom',
        'adresse',
        'code_postal',
        'ville',
        'telephone',
        'email',
        'horaire_ouverture',
        'horaire_fermeture',
        'capacite_maximale',
        'actif',
    ];

    // Relations
    public function exemplaires()
    {
        return $this->hasMany(Exemplaire::class, 'id_succursale', 'id_succursale');
    }
}
