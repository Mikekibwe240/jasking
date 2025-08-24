<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SimpleUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer un utilisateur simple sans rôles admin/collector
        $user = User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Utilisateur Simple',
                'email' => 'user@example.com',
                'password' => Hash::make('password'),
                'latitude' => -11.6645,
                'longitude' => 27.4795,
            ]
        );

        // Ne pas assigner de rôles - utilisateur simple par défaut
        // Optionnel: assigner le rôle 'user' si il existe
        $userRole = \Spatie\Permission\Models\Role::where('name', 'user')->first();
        if ($userRole && !$user->hasRole('user')) {
            $user->assignRole('user');
        }

        $this->command->info('Utilisateur simple créé: user@example.com / password');
    }
}
