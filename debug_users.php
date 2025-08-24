<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\WasteReport;

echo "=== Analyse des utilisateurs et leurs coordonnées ===\n\n";

$users = User::select('id', 'name', 'latitude', 'longitude')->get();

foreach ($users as $user) {
    echo "User ID: {$user->id}\n";
    echo "Nom: {$user->name}\n";
    echo "Latitude: {$user->latitude}\n";
    echo "Longitude: {$user->longitude}\n";
    
    // Ses signalements
    $reports = WasteReport::where('user_id', $user->id)->select('id', 'title', 'latitude', 'longitude')->get();
    echo "Signalements ({$reports->count()}):\n";
    foreach ($reports as $report) {
        echo "  - Report {$report->id}: {$report->latitude}, {$report->longitude}\n";
    }
    echo "------------------------\n";
}
