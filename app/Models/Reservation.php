<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $table = 'reservation';
    protected $primaryKey = 'id_reservation';
    public $timestamps = false;
    
    const CREATED_AT = 'date_creation';
    const UPDATED_AT = 'date_modification';

    protected $fillable = [
        'id_utilisateur',
        'isbn',
        'date_reservation',
        'date_expiration',
        'statut',
        'date_notification',
        'id_succursale_retrait',
        'notes',
    ];

    protected $casts = [
        'date_reservation' => 'date',
        'date_expiration' => 'date',
        'date_notification' => 'datetime',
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

    public function succursaleRetrait()
    {
        return $this->belongsTo(Succursale::class, 'id_succursale_retrait', 'id_succursale');
    }
}
