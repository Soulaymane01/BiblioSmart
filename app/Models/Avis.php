<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Avis extends Model
{
    use HasFactory;

    protected $table = 'avis';
    protected $primaryKey = 'id_avis';
    public $timestamps = false;
    
    const CREATED_AT = 'date_creation';
    const UPDATED_AT = 'date_modification';

    protected $fillable = [
        'id_utilisateur',
        'isbn',
        'note',
        'commentaire',
        'date_avis',
        'statut_moderation',
        'date_moderation',
        'moderateur_id',
        'utile_count',
    ];

    protected $casts = [
        'date_avis' => 'date',
        'date_moderation' => 'datetime',
    ];

    // Relations
    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur', 'id_utilisateur');
    }

    public function ouvrage()
    {
        return $this->belongsTo(Ouvrage::class, 'isbn', 'isbn');
    }
    
    public function moderateur()
    {
        return $this->belongsTo(Utilisateur::class, 'moderateur_id', 'id_utilisateur');
    }
}
