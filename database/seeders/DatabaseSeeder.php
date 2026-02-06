<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create a default user type if none exists
        \Illuminate\Support\Facades\DB::table('type_utilisateur')->insertOrIgnore([
            'id_type' => 1,
            'nom_type' => 'Abonné',
            'duree_emprunt_max' => 21,
            'nombre_emprunts_max' => 5,
            'nombre_renouvellements_max' => 2,
            'penalite_par_jour' => 0.50,
            'description' => 'Type par défaut pour les nouveaux inscrits',
        ]);

        // Create a test user
        \App\Models\Utilisateur::create([
            'id_type' => 1,
            'numero_carte' => 'TEST-001',
            'nom' => 'User',
            'prenom' => 'Test',
            'email' => 'test@example.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
        ]);
    }
}
