<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Auteur extends Model
{
    use HasFactory;

    protected $table = 'auteur';
    protected $primaryKey = 'id_auteur';
    public $timestamps = false;

    protected $fillable = [
        'nom',
        'prenom',
        'date_naissance',
        'date_deces',
        'nationalite',
        'biographie',
        'photo_url',
    ];

    // Relations
    public function ouvrages()
    {
        return $this->belongsToMany(Ouvrage::class, 'ouvrage_auteur', 'id_auteur', 'isbn')
                    ->withPivot(['ordre_auteur', 'role']);
    }
}
