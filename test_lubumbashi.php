<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\WasteReport;
use App\Models\User;

echo "=== Test des coordonnées de Lubumbashi ===\n\n";

// Coordonnées de Lubumbashi
$lubumbashi_lat = -11.6645;
$lubumbashi_lng = 27.4795;

echo "Coordonnées de référence pour Lubumbashi:\n";
echo "Latitude: {$lubumbashi_lat}\n";
echo "Longitude: {$lubumbashi_lng}\n\n";

// Trouver un utilisateur pour le test
$user = User::role('user')->first();
if (!$user) {
    echo "Erreur: Aucun utilisateur avec le rôle 'user' trouvé\n";
    exit(1);
}

echo "Test avec utilisateur: {$user->name} (ID: {$user->id})\n\n";

// Simulation des coordonnées par défaut avec variation
echo "Simulation des coordonnées par défaut avec variation aléatoire:\n";
for ($i = 1; $i <= 5; $i++) {
    $lat_variation = $lubumbashi_lat + (mt_rand(-500, 500) / 100000);
    $lng_variation = $lubumbashi_lng + (mt_rand(-500, 500) / 100000);
    
    echo "Test {$i}: Lat: {$lat_variation}, Lng: {$lng_variation}\n";
    
    // Distance approximative du centre (en mètres)
    $distance_lat = abs($lat_variation - $lubumbashi_lat) * 111000; // 1 degré ≈ 111km
    $distance_lng = abs($lng_variation - $lubumbashi_lng) * 111000 * cos(deg2rad($lubumbashi_lat));
    $distance_total = sqrt($distance_lat * $distance_lat + $distance_lng * $distance_lng);
    
    echo "  Distance du centre: " . round($distance_total) . " mètres\n";
}

echo "\n=== Test terminé ===\n";
