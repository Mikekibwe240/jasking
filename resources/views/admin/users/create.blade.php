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
<form action="{{ route('users.store') }}" method="POST" class="card" style="max-width:900px; margin:auto;">
    @csrf
    <style>
        .form-grid { display:grid; grid-template-columns: 1fr 1fr; gap:1rem; }
        @media (max-width:900px){ .form-grid { grid-template-columns: 1fr; } }
        .form-label { color:#9aa7b8; display:block; margin-bottom:0.35rem; font-weight:700; }
        .form-input, .form-select { width:100%; padding:0.6rem 0.75rem; border-radius:8px; background:#071422; border:1px solid rgba(255,255,255,0.04); color:#e6eef6; }
        .form-actions { display:flex; gap:0.6rem; justify-content:flex-end; margin-top:1rem; }
    </style>

    <div style="padding:1rem;">
        <h3 style="margin-top:0;">Informations Utilisateur</h3>
        <div class="form-grid">
            <div>
                <label for="name" class="form-label">Nom</label>
                <input type="text" name="name" id="name" class="form-input" value="{{ old('name') }}" required>
            </div>

            <div>
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-input" value="{{ old('email') }}" required>
            </div>

            <div>
                <label for="password" class="form-label">Mot de passe</label>
                <input type="password" name="password" id="password" class="form-input" required>
            </div>

            <div>
                <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-input" required>
            </div>
        
            <div style="grid-column: span 2;">
                <label for="role" class="form-label">Rôle</label>
                <select name="role" id="role" class="form-select" required>
                    <option value="">Sélectionner un rôle</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}" {{ old('role') == $role->name ? 'selected' : '' }}>{{ ucfirst($role->name) }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Annuler</a>
            <button type="submit" class="btn btn-primary">Créer</button>
        </div>
    </div>
</form>
@endsection
