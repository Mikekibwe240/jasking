
<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WasteReportController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\MessageController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Route de test pour helloroot.blade.php
Route::get('/helloroot', function() {
    return view('helloroot');
});
// Route de test pour vérifier le rendu global des vues
Route::get('/testhello', function() {
    return view('testhello');
});




// ROUTES ESSENTIELLES UNIQUEMENT (après suppression des vues)


Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Routes pour les signalements de déchets (contrôleur, pas de vue pour l'instant)
    Route::resource('waste-reports', WasteReportController::class);
    // Routes pour les collections
    Route::resource('collections', CollectionController::class);
    // Route explicite pour mise à jour du statut d'une collection (utilisée par le tableau)
    Route::patch('collections/{collection}/status', [CollectionController::class, 'updateStatus'])->name('collections.updateStatus');
    // Routes pour les messages
    Route::resource('messages', MessageController::class);
    Route::get('messages/{message}/reply', [MessageController::class, 'reply'])->name('messages.reply');
    // Routes administrateur
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', App\Http\Controllers\Admin\UserController::class);
    // Bulk assign collections (admin only)
    Route::post('admin/collections/bulk-assign', [App\Http\Controllers\CollectionController::class, 'bulkAssign'])->name('collections.bulkAssign');
    });
});

require __DIR__.'/auth.php';
