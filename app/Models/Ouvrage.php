<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ouvrage extends Model
{
    use HasFactory;

    protected $table = 'ouvrage';
    protected $primaryKey = 'isbn';
    public $incrementing = false; // ISBN is a string
    protected $keyType = 'string';
    public $timestamps = false;
    
    // Custom timestamp columns
    const CREATED_AT = 'date_creation';
    const UPDATED_AT = 'date_modification';

    protected $fillable = [
        'isbn',
        'id_editeur',
        'titre',
        'sous_titre',
        'resume',
        'annee_publication',
        'nombre_pages',
        'langue',
        'edition',
        'image_couverture',
        'type_ouvrage',
        'popularite_score',
        'nombre_consultations',
        'date_ajout_catalogue',
    ];

    protected $casts = [
        'date_ajout_catalogue' => 'date',
        'popularite_score' => 'decimal:2',
    ];

    // Relations
    public function editeur()
    {
        return $this->belongsTo(Editeur::class, 'id_editeur', 'id_editeur');
    }

    public function auteurs()
    {
        return $this->belongsToMany(Auteur::class, 'ouvrage_auteur', 'isbn', 'id_auteur')
                    ->withPivot(['ordre_auteur', 'role'])
                    ->orderBy('ordre_auteur');
    }

    public function categories()
    {
        return $this->belongsToMany(Categorie::class, 'ouvrage_categorie', 'isbn', 'id_categorie');
    }

    public function exemplaires()
    {
        return $this->hasMany(Exemplaire::class, 'isbn', 'isbn');
    }

    public function avis()
    {
        return $this->hasMany(Avis::class, 'isbn', 'isbn');
    }
    
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'isbn', 'isbn');
    }

    public function statistiques()
    {
        return $this->hasOne(StatistiquesOuvrage::class, 'isbn', 'isbn');
    }
}
