<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\WasteReport;
use App\Models\User;

class TestWasteReportsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer l'utilisateur simple pour créer des signalements
        $user = User::where('email', 'user@example.com')->first();
        
        if (!$user) {
            $this->command->error('Utilisateur simple non trouvé. Lancez d\'abord SimpleUserSeeder.');
            return;
        }

        // Créer quelques signalements de test
        $reports = [
            [
                'title' => 'Déchets plastiques abandonnés',
                'description' => 'Grand tas de bouteilles en plastique près du marché central',
                'quantity' => 25.0,
                'waste_type' => 'plastic',
                'urgency' => 'high',
                'latitude' => -11.6645,
                'longitude' => 27.4795,
                'status' => 'pending',
            ],
            [
                'title' => 'Déchets organiques en décomposition',
                'description' => 'Restes de nourriture qui attirent les mouches',
                'quantity' => 15.5,
                'waste_type' => 'organic',
                'urgency' => 'urgent',
                'latitude' => -11.6650,
                'longitude' => 27.4800,
                'status' => 'pending',
            ],
            [
                'title' => 'Matériel électronique défectueux',
                'description' => 'Anciens téléphones et ordinateurs jetés',
                'quantity' => 8.0,
                'waste_type' => 'electronic',
                'urgency' => 'medium',
                'latitude' => -11.6640,
                'longitude' => 27.4790,
                'status' => 'pending',
            ],
        ];

        foreach ($reports as $reportData) {
            WasteReport::create(array_merge($reportData, ['user_id' => $user->id]));
        }

        $this->command->info('3 signalements de test créés avec succès!');
    }
}
