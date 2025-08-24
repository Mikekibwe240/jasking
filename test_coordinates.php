<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\WasteReport;
use App\Models\User;

echo "=== Test de création avec coordonnées problématiques ===\n\n";

// Trouver un utilisateur pour le test
$user = User::role('user')->first();
if (!$user) {
    echo "Erreur: Aucun utilisateur avec le rôle 'user' trouvé\n";
    exit(1);
}

echo "Test avec utilisateur: {$user->name} (ID: {$user->id})\n\n";

// Test 1: Coordonnées problématiques exactes
echo "Test 1: Coordonnées problématiques (-11.666300, 27.475000)\n";
$report1 = WasteReport::create([
    'user_id' => $user->id,
    'title' => 'Test coordonnées problématiques',
    'description' => 'Test automatique',
    'address' => 'Test Address Problématique',
    'quantity' => 1,
    'waste_type' => 'test',
    'latitude' => -11.666300,
    'longitude' => 27.475000,
    'status' => 'pending'
]);

echo "Créé signalement ID {$report1->id} avec coordonnées: {$report1->latitude}, {$report1->longitude}\n\n";

// Test 2: Coordonnées 0,0
echo "Test 2: Coordonnées 0,0\n";
$report2 = WasteReport::create([
    'user_id' => $user->id,
    'title' => 'Test coordonnées 0,0',
    'description' => 'Test automatique',
    'address' => 'Test Address 0,0',
    'quantity' => 1,
    'waste_type' => 'test',
    'latitude' => 0,
    'longitude' => 0,
    'status' => 'pending'
]);

echo "Créé signalement ID {$report2->id} avec coordonnées: {$report2->latitude}, {$report2->longitude}\n\n";

// Test 3: Coordonnées normales
echo "Test 3: Coordonnées normales (Paris)\n";
$report3 = WasteReport::create([
    'user_id' => $user->id,
    'title' => 'Test coordonnées normales',
    'description' => 'Test automatique',
    'address' => 'Test Address Paris',
    'quantity' => 1,
    'waste_type' => 'test',
    'latitude' => 48.8566,
    'longitude' => 2.3522,
    'status' => 'pending'
]);

echo "Créé signalement ID {$report3->id} avec coordonnées: {$report3->latitude}, {$report3->longitude}\n\n";

echo "=== Test terminé ===\n";
