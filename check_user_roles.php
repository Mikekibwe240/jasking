<?php
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Récupérer le premier utilisateur
$user = App\Models\User::first();

if ($user) {
    echo "Utilisateur: " . $user->name . " (ID: " . $user->id . ")\n";
    echo "Email: " . $user->email . "\n";
    
    $roles = $user->roles->pluck('name')->toArray();
    echo "Rôles: " . implode(', ', $roles) . "\n";
    
    echo "\nTous les utilisateurs:\n";
    $allUsers = App\Models\User::with('roles')->get();
    foreach ($allUsers as $u) {
        $userRoles = $u->roles->pluck('name')->toArray();
        echo "- " . $u->name . " (" . $u->email . ") : " . implode(', ', $userRoles) . "\n";
    }
} else {
    echo "Aucun utilisateur trouvé\n";
}
