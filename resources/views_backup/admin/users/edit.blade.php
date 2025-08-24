@extends('layouts.modern')

@section('title', 'Modifier Utilisateur')
@section('page-title', 'Modifier Utilisateur')

@section('content')
<div class="page-header">
    <h2 class="page-title">✏️ Modifier Utilisateur</h2>
</div>
@if($errors->any())
    <div class="error-message">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<form action="{{ route('users.update', $user->id) }}" method="POST" class="card" style="max-width:500px; margin:auto;">
    @csrf
    @method('PUT')
    <div class="form-group">
        <label for="name" class="form-label">Nom</label>
        <input type="text" name="name" id="name" class="form-input" value="{{ old('name', $user->name) }}" required>
    </div>
    <div class="form-group">
        <label for="email" class="form-label">Email</label>
        <input type="email" name="email" id="email" class="form-input" value="{{ old('email', $user->email) }}" required>
    </div>
    <div class="form-group">
        <label for="password" class="form-label">Nouveau mot de passe <span class="text-muted">(laisser vide pour ne pas changer)</span></label>
        <input type="password" name="password" id="password" class="form-input">
    </div>
    <div class="form-group">
        <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
        <input type="password" name="password_confirmation" id="password_confirmation" class="form-input">
    </div>
    <div class="form-group">
        <label for="role" class="form-label">Rôle</label>
        <select name="role" id="role" class="form-select" required>
            <option value="">Sélectionner un rôle</option>
            @foreach($roles as $role)
                <option value="{{ $role->name }}" {{ (old('role', $user->roles->first()->name ?? '') == $role->name) ? 'selected' : '' }}>{{ ucfirst($role->name) }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Mettre à jour</button>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Annuler</a>
    </div>
</form>
@endsection
