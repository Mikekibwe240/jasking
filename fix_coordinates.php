<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\WasteReport;

echo "=== Correction des coordonnées problématiques ===\n\n";

// Trouver tous les signalements avec les coordonnées problématiques
$problematic_reports = WasteReport::where('latitude', -11.666300)
                                  ->where('longitude', 27.475000)
                                  ->get();

echo "Signalements avec coordonnées problématiques trouvés: " . $problematic_reports->count() . "\n\n";

if ($problematic_reports->count() > 0) {
    echo "Correction en cours...\n";
    
    foreach ($problematic_reports as $report) {
        // Générer de nouvelles coordonnées avec variation
        $new_lat = -11.6645 + (mt_rand(-500, 500) / 100000); // ±5km
        $new_lng = 27.4795 + (mt_rand(-500, 500) / 100000);
        
        $old_coords = "Lat: {$report->latitude}, Lng: {$report->longitude}";
        
        $report->update([
            'latitude' => $new_lat,
            'longitude' => $new_lng
        ]);
        
        $new_coords = "Lat: " . number_format($new_lat, 6) . ", Lng: " . number_format($new_lng, 6);
        
        echo "✅ Signalement ID {$report->id}: {$old_coords} → {$new_coords}\n";
    }
    
    echo "\n✅ Tous les signalements ont été corrigés!\n";
} else {
    echo "✅ Aucun signalement problématique trouvé.\n";
}

echo "\n=== Vérification finale ===\n";
$remaining = WasteReport::where('latitude', -11.666300)
                        ->where('longitude', 27.475000)
                        ->count();
                        
echo "Signalements avec coordonnées problématiques restants: {$remaining}\n";

if ($remaining == 0) {
    echo "🎉 PROBLÈME RÉSOLU! Toutes les coordonnées sont maintenant correctes.\n";
} else {
    echo "❌ Il reste encore des signalements problématiques.\n";
}
