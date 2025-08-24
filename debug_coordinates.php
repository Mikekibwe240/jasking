<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\WasteReport;

echo "=== Analyse des coordonnées GPS des signalements ===\n\n";

$reports = WasteReport::select('id', 'title', 'latitude', 'longitude', 'created_at')->get();

foreach ($reports as $report) {
    echo "ID: {$report->id}\n";
    echo "Titre: {$report->title}\n";
    echo "Latitude: {$report->latitude}\n";
    echo "Longitude: {$report->longitude}\n";
    echo "Créé le: {$report->created_at}\n";
    echo "------------------------\n";
}

echo "\nTotal de signalements: " . $reports->count() . "\n";

// Vérifier les coordonnées uniques
$coordinates = $reports->map(function($report) {
    return $report->latitude . ',' . $report->longitude;
})->unique();

echo "Coordonnées uniques: " . $coordinates->count() . "\n";
echo "Coordonnées: " . $coordinates->implode(' | ') . "\n";
