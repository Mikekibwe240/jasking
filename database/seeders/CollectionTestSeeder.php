<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\WasteReport;
use App\Models\Collection;

class CollectionTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $report = WasteReport::first();
        $collector = User::role('collector')->first();

        if ($report && $collector) {
            Collection::create([
                'waste_report_id' => $report->id,
                'collector_id' => $collector->id,
                'status' => 'assigned',
                'assigned_at' => now(),
                'notes' => 'Test de collection assignée'
            ]);

            $this->command->info('Collection de test créée avec succès !');
        } else {
            $this->command->error('Données manquantes pour créer la collection');
            if (!$report) $this->command->error('- Aucun signalement trouvé');
            if (!$collector) $this->command->error('- Aucun collecteur trouvé');
        }
    }
}
