<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Simuler une connexion
\Illuminate\Support\Facades\Auth::login(\App\Models\User::first());

echo "Utilisateur connecté: " . \Illuminate\Support\Facades\Auth::user()->name . "\n";

// Tester le contrôleur MessageController
try {
    echo "Test du contrôleur MessageController...\n";
    $controller = new \App\Http\Controllers\MessageController();
    $result = $controller->index();
    echo "Succès: " . get_class($result) . "\n";
    
    // Essayer de rendre la vue
    echo "Rendu de la vue...\n";
    $html = $result->render();
    echo "HTML généré: " . strlen($html) . " caractères\n";
    
    if (strlen($html) < 100) {
        echo "Contenu HTML: " . $html . "\n";
    } else {
        echo "Début du HTML: " . substr($html, 0, 200) . "...\n";
    }
    
} catch (Exception $e) {
    echo "Erreur: " . $e->getMessage() . "\n";
    echo "Fichier: " . $e->getFile() . " ligne " . $e->getLine() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}

// Tester le contrôleur CollectionController
try {
    echo "\nTest du contrôleur CollectionController...\n";
    $controller = new \App\Http\Controllers\CollectionController();
    $result = $controller->create();
    echo "Succès: " . get_class($result) . "\n";
    
    // Essayer de rendre la vue
    echo "Rendu de la vue...\n";
    $html = $result->render();
    echo "HTML généré: " . strlen($html) . " caractères\n";
    
    if (strlen($html) < 100) {
        echo "Contenu HTML: " . $html . "\n";
    } else {
        echo "Début du HTML: " . substr($html, 0, 200) . "...\n";
    }
    
} catch (Exception $e) {
    echo "Erreur: " . $e->getMessage() . "\n";
    echo "Fichier: " . $e->getFile() . " ligne " . $e->getLine() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
