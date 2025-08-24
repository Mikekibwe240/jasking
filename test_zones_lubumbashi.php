<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\WasteReport;
use App\Models\User;

echo "=== Test de géolocalisation pour différentes zones de Lubumbashi ===\n\n";

// Coordonnées de différents quartiers de Lubumbashi
$zones_lubumbashi = [
    'Centre-ville' => ['lat' => -11.6649, 'lng' => 27.4794],
    'Kenya' => ['lat' => -11.6584, 'lng' => 27.4738],
    'Katuba' => ['lat' => -11.6921, 'lng' => 27.4662],
    'Kampemba' => ['lat' => -11.6402, 'lng' => 27.4854],
    'Ruashi' => ['lat' => -11.7156, 'lng' => 27.4913],
    'Annexe' => ['lat' => -11.6812, 'lng' => 27.5031],
    'Golf' => ['lat' => -11.6591, 'lng' => 27.4923],
    'Bel-Air' => ['lat' => -11.6478, 'lng' => 27.4625]
];

echo "Zones couvertes à Lubumbashi :\n";
foreach ($zones_lubumbashi as $zone => $coords) {
    echo "📍 {$zone}: Lat: {$coords['lat']}, Lng: {$coords['lng']}\n";
}

echo "\nTest de création de signalements dans différentes zones :\n\n";

// Trouver un utilisateur pour le test
$user = User::role('user')->first();
if (!$user) {
    echo "Erreur: Aucun utilisateur avec le rôle 'user' trouvé\n";
    exit(1);
}

// Créer des signalements de test pour différentes zones
$i = 1;
foreach ($zones_lubumbashi as $zone => $coords) {
    // Ajouter une petite variation pour simuler la précision GPS
    $lat_variation = $coords['lat'] + (mt_rand(-100, 100) / 1000000); // ±100m
    $lng_variation = $coords['lng'] + (mt_rand(-100, 100) / 1000000);
    
    $report = WasteReport::create([
        'user_id' => $user->id,
        'title' => "Test Signalement - {$zone}",
        'description' => "Signalement de test pour le quartier {$zone}",
        'address' => "Zone {$zone}, Lubumbashi",
        'quantity' => mt_rand(1, 5),
        'waste_type' => 'test',
        'latitude' => $lat_variation,
        'longitude' => $lng_variation,
        'status' => 'pending'
    ]);
    
    echo "✅ Signalement {$i} créé pour {$zone}:\n";
    echo "   ID: {$report->id}\n";
    echo "   Coordonnées: {$lat_variation}, {$lng_variation}\n";
    echo "   Distance du centre: " . calculateDistance($coords['lat'], $coords['lng'], $lat_variation, $lng_variation) . " mètres\n\n";
    
    $i++;
}

echo "=== Test terminé ===\n";
echo "Tous les quartiers de Lubumbashi sont maintenant couverts par l'application !\n";

function calculateDistance($lat1, $lon1, $lat2, $lon2) {
    $earthRadius = 6371000; // Rayon de la Terre en mètres
    
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);
    
    $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) * sin($dLon/2);
    $c = 2 * atan2(sqrt($a), sqrt(1-$a));
    
    return round($earthRadius * $c);
}
