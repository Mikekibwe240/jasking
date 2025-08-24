@extends('layouts.app')

@section('title', 'Connexion - EcoManage')

@section('content')
<div class="card">
    <div class="card-title">🔐 Connexion</div>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="form-group" style="margin-bottom:1rem;">
            <label for="email" class="form-label">Adresse e-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="form-input" style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid #334155;background:#0f172a;color:#e2e8f0;">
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
        <div style="margin-bottom:1rem;">
            <label style="display:flex;align-items:center;gap:0.5rem;">
                <input type="checkbox" name="remember" style="accent-color:#3b82f6;"> Se souvenir de moi
            </label>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;">
            <button type="submit" class="btn">Se connecter</button>
            <a href="{{ route('password.request') }}" style="color:#3b82f6;font-size:0.95rem;">Mot de passe oublié ?</a>
        </div>
    </form>
</div>
@endsection
