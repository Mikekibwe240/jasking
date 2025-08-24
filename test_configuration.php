<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Vérification de la configuration Lubumbashi ===\n\n";

// Vérification de la configuration
echo "1. Configuration géolocalisation :\n";
$config = config('services.geolocation');
echo "   Ville: " . $config['city'] . "\n";
echo "   Province: " . $config['province'] . "\n";
echo "   Pays: " . $config['country'] . "\n";
echo "   Latitude par défaut: " . $config['default_latitude'] . "\n";
echo "   Longitude par défaut: " . $config['default_longitude'] . "\n\n";

// Vérification du timezone
echo "2. Configuration timezone :\n";
echo "   Timezone: " . config('app.timezone') . "\n";
echo "   Heure actuelle: " . now()->format('Y-m-d H:i:s T') . "\n\n";

// Test des coordonnées avec variation
echo "3. Test des coordonnées avec variation :\n";
for ($i = 1; $i <= 3; $i++) {
    $lat = $config['default_latitude'] + (mt_rand(-500, 500) / 100000);
    $lng = $config['default_longitude'] + (mt_rand(-500, 500) / 100000);
    echo "   Test {$i}: Lat: " . number_format($lat, 8) . ", Lng: " . number_format($lng, 8) . "\n";
}

echo "\n=== Configuration terminée ===\n";
echo "L'application est maintenant configurée pour Lubumbashi, Haut-Katanga, RDC !\n";
