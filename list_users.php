<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$users = App\Models\User::select('id', 'name', 'email')->get();

foreach ($users as $user) {
    echo $user->id . " - " . $user->name . " (" . $user->email . ")\n";
}
