<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class CollectorUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer un utilisateur collecteur
        $collector = User::updateOrCreate(
            ['email' => 'collector@example.com'],
            [
                'name' => 'Jean Collecteur',
                'email' => 'collector@example.com',
                'password' => Hash::make('password'),
                'latitude' => -11.6645,
                'longitude' => 27.4795,
            ]
        );

        // Créer le rôle collector si il n'existe pas
        $collectorRole = Role::firstOrCreate(['name' => 'collector']);

        // Assigner le rôle collector
        if (!$collector->hasRole('collector')) {
            $collector->assignRole('collector');
        }

        $this->command->info('Utilisateur collecteur créé: collector@example.com / password');
    }
}
