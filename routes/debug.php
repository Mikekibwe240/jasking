<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/debug-roles', function (Request $request) {
    if (!Auth::check()) {
        return response()->json(['error' => 'Utilisateur non connecté']);
    }
    
    $user = Auth::user();
    $roles = $user->roles->pluck('name')->toArray();
    
    return response()->json([
        'user_id' => $user->id,
        'user_name' => $user->name,
        'user_email' => $user->email,
        'roles' => $roles,
        'isAdmin' => in_array('admin', $roles),
        'isCollector' => in_array('collector', $roles),
        'isRegularUser' => !in_array('admin', $roles) && !in_array('collector', $roles)
    ]);
});
