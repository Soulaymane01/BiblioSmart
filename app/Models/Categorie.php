<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    use HasFactory;

    protected $table = 'categorie';
    protected $primaryKey = 'id_categorie';
    public $timestamps = false;

    protected $fillable = [
        'nom_categorie',
        'code_dewey',
        'description',
        'categorie_parent',
    ];

    // Relations
    public function parent()
    {
        return $this->belongsTo(Categorie::class, 'categorie_parent', 'id_categorie');
    }

    public function enfants()
    {
        return $this->hasMany(Categorie::class, 'categorie_parent', 'id_categorie');
    }

    public function ouvrages()
    {
        return $this->belongsToMany(Ouvrage::class, 'ouvrage_categorie', 'id_categorie', 'isbn');
    }
}
