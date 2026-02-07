<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypeUtilisateur extends Model
{
    use HasFactory;

    protected $table = 'type_utilisateur';
    protected $primaryKey = 'id_type';
    public $timestamps = false;

    protected $fillable = [
        'nom_type',
        'duree_emprunt_max',
        'nombre_emprunts_max',
        'nombre_renouvellements_max',
        'penalite_par_jour',
        'description',
    ];

    // Relations
    public function utilisateurs()
    {
        return $this->hasMany(Utilisateur::class, 'id_type', 'id_type');
    }
}
