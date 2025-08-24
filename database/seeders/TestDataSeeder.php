<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\WasteReport;
use App\Models\Collection;
use Spatie\Permission\Models\Role;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer un utilisateur collecteur
        $collector = User::firstOrCreate(
            ['email' => 'collector@test.com'],
            [
                'name' => 'Jean Collecteur',
                'password' => bcrypt('password'),
                'phone' => '0123456789',
                'address' => '123 Rue du Collecteur'
            ]
        );

        // Assigner le rôle collector
        if (!$collector->hasRole('collector')) {
            $collector->assignRole('collector');
        }

        // Créer un utilisateur admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@test.com'],
            [
                'name' => 'Admin Test',
                'password' => bcrypt('password'),
                'phone' => '0123456780',
                'address' => '456 Rue de l\'Admin'
            ]
        );

        if (!$admin->hasRole('admin')) {
            $admin->assignRole('admin');
        }

        // Créer quelques signalements supplémentaires si nécessaire
        if (WasteReport::count() < 3) {
            $user = User::role('user')->first();
            if (!$user) {
                $user = User::create([
                    'name' => 'Utilisateur Test',
                    'email' => 'user@test.com',
                    'password' => bcrypt('password'),
                    'phone' => '0123456781',
                    'address' => '789 Rue de l\'Utilisateur'
                ]);
                $user->assignRole('user');
            }

            WasteReport::create([
                'user_id' => $user->id,
                'title' => 'Déchets sur Avenue de la Paix',
                'description' => 'Plusieurs sacs de déchets abandonnés',
                'address' => '12 Avenue de la Paix, Lubumbashi',
                'quantity' => 3,
                'waste_type' => 'mixte',
                'latitude' => -11.6645,
                'longitude' => 27.4795
            ]);

            WasteReport::create([
                'user_id' => $user->id,
                'title' => 'Déchets près du marché',
                'description' => 'Déchets organiques après le marché',
                'address' => '45 Place du Marché, Lubumbashi',
                'quantity' => 2,
                'waste_type' => 'organique',
                'latitude' => -11.6635,
                'longitude' => 27.4785
            ]);
        }

        $this->command->info('Données de test créées avec succès !');
        $this->command->info('Collecteur: collector@test.com / password');
        $this->command->info('Admin: admin@test.com / password');
        $this->command->info('Utilisateur: user@test.com / password');
    }
}
