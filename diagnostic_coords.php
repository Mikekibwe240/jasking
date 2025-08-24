<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\WasteReport;

echo "=== Diagnostic des coordonnées problématiques ===\n\n";

$reports = WasteReport::select('id', 'title', 'latitude', 'longitude', 'created_at')->orderBy('created_at', 'desc')->limit(10)->get();

echo "Les 10 derniers signalements :\n";
foreach ($reports as $report) {
    $coord_text = number_format($report->latitude, 6) . ', ' . number_format($report->longitude, 6);
    $is_problematic = (abs($report->latitude + 11.666300) < 0.0001 && abs($report->longitude - 27.475000) < 0.0001);
    $status = $is_problematic ? "❌ PROBLÉMATIQUE" : "✅ OK";
    
    echo "ID {$report->id}: {$coord_text} {$status} - {$report->created_at}\n";
}

echo "\n=== Configuration actuelle ===\n";
echo "Coordonnées par défaut configurées:\n";
echo "Lat: " . config('services.geolocation.default_latitude') . "\n";
echo "Lng: " . config('services.geolocation.default_longitude') . "\n";

echo "\n=== Recherche de la source du problème ===\n";

// Vérifier s'il y a des coordonnées codées en dur
$problematic_lat = -11.666300;
$problematic_lng = 27.475000;

$count_problematic = WasteReport::where('latitude', $problematic_lat)
                                ->where('longitude', $problematic_lng)
                                ->count();

echo "Nombre de signalements avec coordonnées problématiques: {$count_problematic}\n";

if ($count_problematic > 0) {
    echo "\n❌ PROBLÈME IDENTIFIÉ: Des signalements utilisent encore les anciennes coordonnées!\n";
    echo "Les coordonnées -11.666300, 27.475000 sont probablement codées en dur quelque part.\n";
} else {
    echo "\n✅ Aucun signalement avec les coordonnées problématiques trouvé.\n";
}
