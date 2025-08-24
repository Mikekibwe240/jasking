@extends('layouts.modern')

@section('title', 'Créer un Utilisateur')
@section('page-title', 'Nouvel Utilisateur')

@section('content')
<div class="page-header">
    <h2 class="page-title">➕ Créer un Utilisateur</h2>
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
<form action="{{ route('users.store') }}" method="POST" class="card" style="max-width:500px; margin:auto;">
    @csrf
    <div class="form-group">
        <label for="name" class="form-label">Nom</label>
        <input type="text" name="name" id="name" class="form-input" value="{{ old('name') }}" required>
    </div>
    <div class="form-group">
        <label for="email" class="form-label">Email</label>
        <input type="email" name="email" id="email" class="form-input" value="{{ old('email') }}" required>
    </div>
    <div class="form-group">
        <label for="password" class="form-label">Mot de passe</label>
        <input type="password" name="password" id="password" class="form-input" required>
    </div>
    <div class="form-group">
        <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
        <input type="password" name="password_confirmation" id="password_confirmation" class="form-input" required>
    </div>
    <div class="form-group">
        <label for="role" class="form-label">Rôle</label>
        <select name="role" id="role" class="form-select" required>
            <option value="">Sélectionner un rôle</option>
            @foreach($roles as $role)
                <option value="{{ $role->name }}" {{ old('role') == $role->name ? 'selected' : '' }}>{{ ucfirst($role->name) }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Créer</button>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Annuler</a>
    </div>
</form>
@endsection
