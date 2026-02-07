<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Editeur extends Model
{
    use HasFactory;

    protected $table = 'editeur';
    protected $primaryKey = 'id_editeur';
    public $timestamps = false;

    protected $fillable = [
        'nom_editeur',
        'pays',
        'ville',
        'site_web',
        'email',
    ];

    // Relations
    public function ouvrages()
    {
        return $this->hasMany(Ouvrage::class, 'id_editeur', 'id_editeur');
    }
}
