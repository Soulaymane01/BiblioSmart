<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $table = 'notification';
    protected $primaryKey = 'id_notification';
    public $timestamps = false;
    
    const CREATED_AT = 'date_creation';

    protected $fillable = [
        'id_utilisateur',
        'type_notification',
        'message',
        'date_envoi',
        'date_lecture',
        'statut',
        'canal',
        'reference_id',
    ];

    protected $casts = [
        'date_envoi' => 'datetime',
        'date_lecture' => 'datetime',
    ];

    // Relations
    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur', 'id_utilisateur');
    }
}
