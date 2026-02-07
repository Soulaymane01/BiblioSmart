<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penalite extends Model
{
    use HasFactory;

    protected $table = 'penalite';
    protected $primaryKey = 'id_penalite';
    // No created_at, updated_at standard columns, using custom ones
    public $timestamps = false;
    // But table has date_creation and date_modification
    // Note: migration says date_modification timestamp useCurrent, but date_creation is DATE.
    // Eloquent expects timestamps to be datetime usually.
    // We'll manage date_creation manually or rely on DB default.
    // We can map UPDATED_AT to date_modification.
    const UPDATED_AT = 'date_modification';

    protected $fillable = [
        'id_utilisateur',
        'id_emprunt',
        'montant',
        'motif',
        'date_creation',
        'date_paiement',
        'statut_paiement',
        'mode_paiement',
        'reference_paiement',
        'notes',
    ];

    protected $casts = [
        'montant' => 'decimal:2',
        'date_creation' => 'date',
        'date_paiement' => 'date',
    ];

    // Relations
    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur', 'id_utilisateur');
    }

    public function emprunt()
    {
        return $this->belongsTo(Emprunt::class, 'id_emprunt', 'id_emprunt');
    }
}
