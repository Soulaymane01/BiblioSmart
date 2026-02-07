<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoriqueConnexion extends Model
{
    use HasFactory;

    protected $table = 'historique_connexion';
    protected $primaryKey = 'id_connexion';
    public $timestamps = false;
    
    // date_connexion is created_at equivalent
    const CREATED_AT = 'date_connexion';

    protected $fillable = [
        'id_utilisateur',
        'date_connexion',
        'adresse_ip',
        'user_agent',
        'succes',
    ];

    protected $casts = [
        'date_connexion' => 'datetime',
        'succes' => 'boolean',
    ];

    // Relations
    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur', 'id_utilisateur');
    }
}
