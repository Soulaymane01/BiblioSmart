<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;

class Utilisateur extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $table = 'utilisateur';
    protected $primaryKey = 'id_utilisateur';
    
    // Disable standard timestamps unless we map them or use them
    public $timestamps = false;
    
    // Or if you want to map standard timestamps to custom columns:
    const CREATED_AT = 'date_creation';
    const UPDATED_AT = 'date_modification';

    protected $fillable = [
        'id_type',
        'numero_carte',
        'nom',
        'prenom',
        'email',
        'password',
        'telephone',
        'date_naissance',
        'adresse',
        'code_postal',
        'ville',
        'date_inscription',
        'date_expiration',
        'statut_compte',
        'photo_url',
        'derniere_connexion',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'date_naissance' => 'date',
        'date_inscription' => 'date',
        'date_expiration' => 'date',
        'derniere_connexion' => 'datetime',
        'date_creation' => 'datetime',
        'date_modification' => 'datetime',
    ];
    // Accessor for generic "name" usage in default layouts
    public function getNameAttribute()
    {
        return $this->prenom . ' ' . $this->nom;
    }

    // Relations
    public function type()
    {
        return $this->belongsTo(TypeUtilisateur::class, 'id_type', 'id_type');
    }

    // Helper to check if user is admin
    public function isAdmin()
    {
        return $this->type && in_array(strtolower($this->type->nom_type), ['admin', 'administrateur']);
    }

    public function isResponsable()
    {
         return $this->type && in_array(strtolower($this->type->nom_type), ['responsable', 'admin', 'administrateur']);
    }

    public function emprunts()
    {
        return $this->hasMany(Emprunt::class, 'id_utilisateur', 'id_utilisateur');
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'id_utilisateur', 'id_utilisateur');
    }
}
