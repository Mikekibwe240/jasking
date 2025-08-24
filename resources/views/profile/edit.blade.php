@extends('layouts.modern')

@section('title', 'Mon Profil - EcoManage')
@section('page-title', 'Mon Profil')

@push('styles')
<style>
    .form-container { max-width: 520px; margin: 0 auto; }
    .form-group { margin-bottom: 1.5rem; }
    .form-label { color: #3b82f6; font-weight: 600; margin-bottom: 0.5rem; display: block; }
    .form-input, .form-textarea { width: 100%; padding: 0.75rem 1rem; border-radius: 0.5rem; border: none; background: #1e293b; color: #e2e8f0; font-size: 1rem; }
    .form-input:focus, .form-textarea:focus { outline: 2px solid #3b82f6; }
    .form-error { color: #ef4444; font-size: 0.95rem; margin-top: 0.25rem; }
    .form-actions { display: flex; gap: 1rem; margin-top: 1.5rem; }
</style>
@endpush

@section('content')
<div class="page-header" style="text-align:center;margin-bottom:2rem;">
    <h2 class="page-title" style="font-size:2rem;font-weight:800;color:#3b82f6;">👤 Mon Profil</h2>
    <p class="page-subtitle" style="color:#94a3b8;">Gérez vos informations personnelles et préférences</p>
</div>

@if(session('success'))
    <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid #10b981; color: #10b981; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
        ✅ {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid #ef4444; color: #ef4444; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
        ❌ {{ session('error') }}
    </div>
@endif

<!-- Informations du Profil -->
<div class="card" style="box-shadow:0 4px 24px 0 rgba(59,130,246,0.10);margin-bottom:2.5rem;">
    <h3 class="card-title" style="font-size:1.3rem;">📋 Informations Personnelles</h3>
    <form action="{{ route('profile.update') }}" method="POST" class="form-container">
        @csrf
        @method('PATCH')
        
        <!-- Avatar et informations de base -->
        <div style="display: flex; align-items: center; gap: 2rem; margin-bottom: 2rem; padding: 1.5rem; background: #1e293b; border-radius: 0.5rem; border: 1px solid #334155;">
            <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #3b82f6, #1d4ed8); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 2rem; box-shadow:0 2px 12px 0 rgba(59,130,246,0.15);">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div>
                <h4 style="color: #e2e8f0; margin: 0 0 0.5rem 0; font-size: 1.5rem;">{{ auth()->user()->name }}</h4>
                <p style="color: #94a3b8; margin: 0 0 0.25rem 0;">{{ auth()->user()->email }}</p>
                <p style="color: #94a3b8; margin: 0;">
                    <span class="status-badge status-{{ auth()->user()->roles->first()->name ?? 'user' }}" style="background:#1e293b;padding:0.25rem 0.75rem;border-radius:0.5rem;font-size:0.95rem;">
                        {{ ucfirst(auth()->user()->roles->first()->name ?? 'Utilisateur') }}
                    </span>
                </p>
            </div>
        </div>

        <!-- Nom -->
        <div class="form-group">
            <label for="name" class="form-label">👤 Nom Complet</label>
            <input type="text" name="name" id="name" class="form-input" value="{{ old('name', auth()->user()->name) }}" required>
            @error('name')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <!-- Email -->
        <div class="form-group">
            <label for="email" class="form-label">📧 Adresse Email</label>
            <input type="email" name="email" id="email" class="form-input" value="{{ old('email', auth()->user()->email) }}" required>
            @error('email')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <!-- Téléphone -->
        <div class="form-group">
            <label for="phone" class="form-label">📱 Téléphone</label>
            <input type="tel" name="phone" id="phone" class="form-input" value="{{ old('phone', auth()->user()->phone) }}" placeholder="+243 900 000 000">
            @error('phone')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <!-- Adresse -->
        <div class="form-group">
            <label for="address" class="form-label">🏠 Adresse</label>
            <textarea name="address" id="address" rows="3" class="form-textarea" placeholder="Votre adresse complète">{{ old('address', auth()->user()->address) }}</textarea>
            @error('address')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <!-- Actions -->
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">💾 Sauvegarder</button>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">↩️ Retour</a>
        </div>
    </form>
</div>

<!-- Changer le Mot de Passe -->
<div class="card" style="box-shadow:0 4px 24px 0 rgba(59,130,246,0.10);">
    <h3 class="card-title" style="font-size:1.3rem;">🔒 Changer le Mot de Passe</h3>
    <form action="{{ route('password.update') }}" method="POST" class="form-container">
        @csrf
        @method('PUT')
        
        <!-- Mot de passe actuel -->
        <div class="form-group">
            <label for="current_password" class="form-label">🔐 Mot de Passe Actuel</label>
            <input type="password" name="current_password" id="current_password" class="form-input" required>
            @error('current_password')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Nouveau mot de passe -->
        <div class="form-group">
            <label for="password" class="form-label">🆕 Nouveau Mot de Passe</label>
            <input type="password" name="password" id="password" class="form-input" required>
            @error('password')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Confirmation -->
        <div class="form-group">
            <label for="password_confirmation" class="form-label">✅ Confirmer le Nouveau Mot de Passe</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="form-input" required>
        </div>

        <!-- Actions -->
        <div class="form-actions">
            <button type="submit" class="btn btn-warning">
                🔄 Changer le Mot de Passe
            </button>
        </div>
    </form>
</div>

<!-- Statistiques du Profil -->
@push('styles')
<style>
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-top: 1.5rem;
    }
    .stat-card {
        background: linear-gradient(135deg, #1e293b, #0f172a);
        border: 1px solid #334155;
        border-radius: 1rem;
        padding: 1.5rem 1rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        box-shadow: 0 2px 12px 0 rgba(59,130,246,0.08);
        min-height: 140px;
    }
    .stat-icon {
        font-size: 2.2rem;
        margin-bottom: 0.7rem;
    }
    .stat-number {
        font-size: 2.1rem;
        font-weight: 800;
        color: #3b82f6;
        margin-bottom: 0.2rem;
        text-align: center;
    }
    .stat-label {
        color: #94a3b8;
        font-size: 1.05rem;
        text-align: center;
    }
</style>
@endpush

<div class="card">
    <h3 class="card-title" style="text-align:center;font-size:1.3rem;">📊 Mes Statistiques</h3>
    <div class="stat-grid">
        @if(auth()->user()->hasRole('user'))
        <div class="stat-card">
            <div class="stat-icon">🗂️</div>
            <div class="stat-content">
                <div class="stat-number">{{ auth()->user()->wasteReports()->count() }}</div>
                <div class="stat-label">Signalements</div>
            </div>
        </div>
        @endif
        
        @if(auth()->user()->hasRole('collector'))
        <div class="stat-card">
            <div class="stat-icon">🚛</div>
            <div class="stat-content">
                <div class="stat-number">{{ auth()->user()->assignedCollections()->count() }}</div>
                <div class="stat-label">Collections Assignées</div>
            </div>
        </div>
        @endif
        
        <div class="stat-card">
            <div class="stat-icon">💬</div>
            <div class="stat-content">
                <div class="stat-number">{{ auth()->user()->sentMessages()->count() + auth()->user()->receivedMessages()->count() }}</div>
                <div class="stat-label">Messages</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">📅</div>
            <div class="stat-content">
                {{-- Afficher un entier (jours complets). Si une valeur décimale apparaît, on la normalise ici. --}}
                <div class="stat-number">{{ (int) floor(auth()->user()->created_at->floatDiffInDays()) }}</div>
                <div class="stat-label">Jours d'Ancienneté</div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Form validation
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function(e) {
            const inputs = this.querySelectorAll('input[required]');
            let valid = true;
            
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    valid = false;
                    input.style.borderColor = '#ef4444';
                } else {
                    input.style.borderColor = '#334155';
                }
            });
            
            if (!valid) {
                e.preventDefault();
                alert('Veuillez remplir tous les champs obligatoires.');
            }
        });
    });
</script>
@endpush
