<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StatistiquesOuvrage extends Model
{
    use HasFactory;

    protected $table = 'statistiques_ouvrage';
    protected $primaryKey = 'isbn';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    // No standard timestamps, only date_derniere_maj which behaves like updated_at
    const UPDATED_AT = 'date_derniere_maj';

    protected $fillable = [
        'isbn',
        'nombre_emprunts_total',
        'nombre_reservations_total',
        'nombre_avis',
        'note_moyenne',
        'dernier_emprunt',
        'taux_disponibilite',
    ];

    protected $casts = [
        'note_moyenne' => 'decimal:2',
        'dernier_emprunt' => 'date',
        'taux_disponibilite' => 'decimal:2',
    ];

    // Relation to Ouvrage
    public function ouvrage()
    {
        return $this->belongsTo(Ouvrage::class, 'isbn', 'isbn');
    }
}
