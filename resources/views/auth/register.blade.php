@extends('layouts.guest-modern')

@section('title', 'Inscription - EcoManage')

@section('content')
<div class="card">
    <div class="card-title">📝 Inscription</div>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="form-group" style="margin-bottom:1rem;">
            <label for="name" class="form-label">Nom complet</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus class="form-input" style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid #334155;background:#0f172a;color:#e2e8f0;">
            @error('name')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>
        <div class="form-group" style="margin-bottom:1rem;">
            <label for="email" class="form-label">Adresse e-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required class="form-input" style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid #334155;background:#0f172a;color:#e2e8f0;">
            @error('email')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>
        <div class="form-group" style="margin-bottom:1rem;">
            <label for="password" class="form-label">Mot de passe</label>
            <input id="password" type="password" name="password" required class="form-input" style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid #334155;background:#0f172a;color:#e2e8f0;">
            @error('password')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>
        <div class="form-group" style="margin-bottom:1rem;">
            <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required class="form-input" style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid #334155;background:#0f172a;color:#e2e8f0;">
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;">
            <button type="submit" class="btn">S'inscrire</button>
            <a href="{{ route('login') }}" style="color:#3b82f6;font-size:0.95rem;">Déjà inscrit ?</a>
        </div>
    </form>
</div>
@endsection
