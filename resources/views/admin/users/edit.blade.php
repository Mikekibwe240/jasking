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
<form action="{{ route('users.update', $user->id) }}" method="POST" class="card" style="max-width:900px; margin:auto;">
    @csrf
    @method('PUT')
    <style>
        .form-grid { display:grid; grid-template-columns: 1fr 1fr; gap:1rem; }
        @media (max-width:900px){ .form-grid { grid-template-columns: 1fr; } }
        .form-label { color:#9aa7b8; display:block; margin-bottom:0.35rem; font-weight:700; }
        .form-input, .form-select { width:100%; padding:0.6rem 0.75rem; border-radius:8px; background:#071422; border:1px solid rgba(255,255,255,0.04); color:#e6eef6; }
        .form-actions { display:flex; gap:0.6rem; justify-content:flex-end; margin-top:1rem; }
    </style>

    <div style="padding:1rem;">
        <h3 style="margin-top:0;">Modifier l'utilisateur</h3>
        <div class="form-grid">
            <div>
                <label for="name" class="form-label">Nom</label>
                <input type="text" name="name" id="name" class="form-input" value="{{ old('name', $user->name) }}" required>
            </div>

            <div>
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-input" value="{{ old('email', $user->email) }}" required>
            </div>

            <div>
                <label for="password" class="form-label">Nouveau mot de passe <span class="text-muted">(laisser vide pour ne pas changer)</span></label>
                <input type="password" name="password" id="password" class="form-input">
            </div>

            <div>
                <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-input">
            </div>

            <div style="grid-column: span 2; display:flex; gap:1rem; align-items:center;">
                <div style="flex:1;">
                    <label for="role" class="form-label">Rôle</label>
                    <select name="role" id="role" class="form-select" required>
                        <option value="">Sélectionner un rôle</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}" {{ (old('role', $user->roles->first()->name ?? '') == $role->name) ? 'selected' : '' }}>{{ ucfirst($role->name) }}</option>
                        @endforeach
                    </select>
                </div>

                <div style="min-width:200px;">
                    <label class="form-label">État du compte</label>
                    <div style="display:flex; align-items:center; gap:0.6rem;">
                        <label style="display:flex; align-items:center; gap:0.5rem;">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                            Actif
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Annuler</a>
            <button type="submit" class="btn btn-primary">Mettre à jour</button>
        </div>
    </div>
</form>
@endsection
