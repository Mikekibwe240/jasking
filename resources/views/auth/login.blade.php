@extends('layouts.guest-modern')

@section('title', 'Connexion - EcoManage')

@section('content')
<div>
    <div class="card-title">🔐 Connexion</div>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="form-group">
            <label for="email" class="form-label">Adresse e-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="form-input">
            @error('email')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>
        <div class="form-group">
            <label for="password" class="form-label">Mot de passe</label>
            <input id="password" type="password" name="password" required class="form-input">
            @error('password')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>
        <div class="form-group" style="display:flex;justify-content:space-between;align-items:center;">
            <label style="display:flex;align-items:center;gap:0.5rem;">
                <input type="checkbox" name="remember" style="accent-color:#3b82f6;"> Se souvenir de moi
            </label>
            <a href="{{ route('password.request') }}" class="small-link">Mot de passe oublié ?</a>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:0.75rem;">
            <button type="submit" class="btn">Se connecter</button>
            @if(Route::has('register'))
                <a href="{{ route('register') }}" class="small-link">S'enregistrer</a>
            @endif
        </div>
    </form>
</div>
@endsection
