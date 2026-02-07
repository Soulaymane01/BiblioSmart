<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Ensure 'Admin' type exists
        // Assuming IDs 1-5 are taken, lets use 10 for Admin to be safe, or just next available.
        // Or checking if it exists by name.
        
        $adminTypeId = DB::table('type_utilisateur')->where('nom_type', 'Admin')->value('id_type');

        if (!$adminTypeId) {
            $adminTypeId = 10; // Explicit ID for Admin
            DB::table('type_utilisateur')->insert([
                'id_type' => $adminTypeId,
                'nom_type' => 'Admin',
                'duree_emprunt_max' => 90,
                'nombre_emprunts_max' => 50,
                'nombre_renouvellements_max' => 10,
                'penalite_par_jour' => 0.00,
                'description' => 'Administrateur du système',
            ]);
        }

        // 2. Create Admin User
        $adminEmail = 'admin@biblio.com';
        if (!DB::table('utilisateur')->where('email', $adminEmail)->exists()) {
            DB::table('utilisateur')->insert([
                'id_type' => $adminTypeId,
                'numero_carte' => 'ADMIN001',
                'nom' => 'System',
                'prenom' => 'Admin',
                'email' => $adminEmail,
                'password' => Hash::make('password'), // Change validation rules if needing complex password
                'statut_compte' => 'actif',
                'date_inscription' => now(),
                'date_expiration' => now()->addYears(10),
            ]);
        }
    }
}
