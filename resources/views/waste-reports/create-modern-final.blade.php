@extends('layouts.modern')

@section('title', 'Nouveau Signalement - EcoManage')
@section('page-title', 'Nouveau Signalement')

@section('content')
<div class="page-header">
    <h2 class="page-title">📋 Nouveau Signalement</h2>
    <p class="page-subtitle">Signalez des déchets abandonnés dans votre quartier</p>
</div>

<div class="card">
    <h3 class="card-title">📝 Informations du Signalement</h3>
    
    <form action="{{ route('waste-reports.store') }}" method="POST" class="form-container">
        @csrf
        
        <!-- Type de Déchets -->
        <div class="form-group">
            <label for="waste_type" class="form-label">🗑️ Type de Déchets</label>
            <select name="waste_type" id="waste_type" class="form-select" required>
                <option value="">Sélectionnez le type de déchets</option>
                <option value="plastique" {{ old('waste_type') == 'plastique' ? 'selected' : '' }}>♻️ Plastique</option>
                <option value="organique" {{ old('waste_type') == 'organique' ? 'selected' : '' }}>🥬 Déchets Organiques</option>
                <option value="metal" {{ old('waste_type') == 'metal' ? 'selected' : '' }}>🔧 Métal</option>
                <option value="verre" {{ old('waste_type') == 'verre' ? 'selected' : '' }}>🍾 Verre</option>
                <option value="papier" {{ old('waste_type') == 'papier' ? 'selected' : '' }}>📄 Papier/Carton</option>
                <option value="electronique" {{ old('waste_type') == 'electronique' ? 'selected' : '' }}>💻 Électronique</option>
                <option value="dangereux" {{ old('waste_type') == 'dangereux' ? 'selected' : '' }}>⚠️ Déchets Dangereux</option>
                <option value="mixte" {{ old('waste_type') == 'mixte' ? 'selected' : '' }}>🗂️ Déchets Mixtes</option>
            </select>
            @error('waste_type')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Quantité -->
        <div class="form-group">
            <label for="quantity" class="form-label">⚖️ Quantité Estimée (kg)</label>
            <input type="number" name="quantity" id="quantity" class="form-input" 
                   value="{{ old('quantity') }}" 
                   min="1" max="10000" step="0.1" required
                   placeholder="Ex: 25">
            @error('quantity')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Description -->
        <div class="form-group">
            <label for="description" class="form-label">📝 Description Détaillée</label>
            <textarea name="description" id="description" rows="5" class="form-textarea" 
                      placeholder="Décrivez les déchets en détail (état, composition, particularités...)">{{ old('description') }}</textarea>
            @error('description')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Urgence -->
        <div class="form-group">
            <label for="urgency" class="form-label">🚨 Niveau d'Urgence</label>
            <select name="urgency" id="urgency" class="form-select">
                <option value="">Sélectionnez le niveau d'urgence</option>
                <option value="low" {{ old('urgency') == 'low' ? 'selected' : '' }}>🟢 Faible - Collecte normale</option>
                <option value="medium" {{ old('urgency') == 'medium' ? 'selected' : '' }}>🟡 Moyenne - Collecte dans 24-48h</option>
                <option value="high" {{ old('urgency') == 'high' ? 'selected' : '' }}>🟠 Élevée - Collecte dans 24h</option>
                <option value="urgent" {{ old('urgency') == 'urgent' ? 'selected' : '' }}>🔴 Urgente - Collecte immédiate</option>
            </select>
            @error('urgency')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Adresse -->
        <div class="form-group">
            <label for="address" class="form-label">📍 Adresse</label>
            <textarea name="address" id="address" rows="3" class="form-textarea" 
                      placeholder="Adresse complète où se trouvent les déchets" required>{{ old('address') }}</textarea>
            @error('address')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Coordonnées GPS -->
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label for="latitude" class="form-label">🌍 Latitude</label>
                <input type="number" name="latitude" id="latitude" class="form-input" 
                       value="{{ old('latitude') }}" 
                       step="0.000001" placeholder="Ex: -4.441931">
                @error('latitude')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="longitude" class="form-label">🌍 Longitude</label>
                <input type="number" name="longitude" id="longitude" class="form-input" 
                       value="{{ old('longitude') }}" 
                       step="0.000001" placeholder="Ex: 15.266293">
                @error('longitude')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" style="visibility: hidden;">Action</label>
                <button type="button" onclick="getCurrentLocation()" class="btn btn-success" style="width: 100%;">
                    📍 Ma Position
                </button>
            </div>
        </div>

        <!-- Actions -->
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                📤 Soumettre le Signalement
            </button>
            <a href="{{ route('waste-reports.index') }}" class="btn btn-secondary">
                ↩️ Retour à la Liste
            </a>
        </div>
    </form>
</div>

<!-- Conseils pour Signaler -->
<div class="card">
    <h3 class="card-title">💡 Conseils pour un Bon Signalement</h3>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1rem;">
        <div style="background: linear-gradient(135deg, #3b82f6, #1d4ed8); padding: 1.5rem; border-radius: 0.5rem; color: white;">
            <h4 style="margin: 0 0 0.5rem 0; color: white;">📍 Localisation Précise</h4>
            <p style="margin: 0; opacity: 0.9;">Utilisez votre position GPS pour que nos équipes puissent facilement localiser les déchets.</p>
        </div>
        
        <div style="background: linear-gradient(135deg, #10b981, #059669); padding: 1.5rem; border-radius: 0.5rem; color: white;">
            <h4 style="margin: 0 0 0.5rem 0; color: white;">📝 Description Détaillée</h4>
            <p style="margin: 0; opacity: 0.9;">Décrivez l'état, la quantité et le type de déchets pour une meilleure intervention.</p>
        </div>
        
        <div style="background: linear-gradient(135deg, #f59e0b, #d97706); padding: 1.5rem; border-radius: 0.5rem; color: white;">
            <h4 style="margin: 0 0 0.5rem 0; color: white;">🚨 Niveau d'Urgence</h4>
            <p style="margin: 0; opacity: 0.9;">Indiquez l'urgence selon l'impact environnemental et sanitaire.</p>
        </div>
    </div>
</div>

<!-- Aperçu de Votre Localisation -->
<div class="card">
    <h3 class="card-title">🗺️ Aperçu de Votre Localisation</h3>
    <div id="location-status" style="background: #1e293b; border: 1px solid #334155; border-radius: 0.5rem; padding: 1.5rem; text-align: center;">
        <p style="color: #94a3b8; margin: 0;">Cliquez sur "Ma Position" pour obtenir vos coordonnées GPS automatiquement.</p>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function getCurrentLocation() {
        const locationStatus = document.getElementById('location-status');
        
        if (navigator.geolocation) {
            locationStatus.innerHTML = '<p style="color: #3b82f6; margin: 0;">🔍 Obtention de votre position...</p>';
            
            navigator.geolocation.getCurrentPosition(function(position) {
                const latitude = position.coords.latitude;
                const longitude = position.coords.longitude;
                
                document.getElementById('latitude').value = latitude;
                document.getElementById('longitude').value = longitude;
                
                locationStatus.innerHTML = `
                    <p style="color: #10b981; margin: 0; font-weight: 500;">
                        ✅ Position obtenue avec succès!
                    </p>
                    <p style="color: #e2e8f0; margin: 0.5rem 0 0 0; font-size: 0.875rem;">
                        📍 Latitude: ${latitude.toFixed(6)}, Longitude: ${longitude.toFixed(6)}
                    </p>
                `;
            }, function(error) {
                let errorMessage = 'Erreur lors de l\'obtention de la position.';
                switch(error.code) {
                    case error.PERMISSION_DENIED:
                        errorMessage = 'Veuillez autoriser l\'accès à votre position.';
                        break;
                    case error.POSITION_UNAVAILABLE:
                        errorMessage = 'Position non disponible.';
                        break;
                    case error.TIMEOUT:
                        errorMessage = 'Délai d\'attente dépassé.';
                        break;
                }
                locationStatus.innerHTML = `<p style="color: #ef4444; margin: 0;">❌ ${errorMessage}</p>`;
            });
        } else {
            locationStatus.innerHTML = '<p style="color: #ef4444; margin: 0;">❌ La géolocalisation n\'est pas supportée par ce navigateur.</p>';
        }
    }

    // Form validation
    document.querySelector('form').addEventListener('submit', function(e) {
        const wasteType = document.getElementById('waste_type').value;
        const quantity = document.getElementById('quantity').value;
        const address = document.getElementById('address').value.trim();
        
        if (!wasteType) {
            e.preventDefault();
            alert('Veuillez sélectionner un type de déchets.');
            return;
        }
        
        if (!quantity || quantity <= 0) {
            e.preventDefault();
            alert('Veuillez saisir une quantité valide.');
            return;
        }
        
        if (!address) {
            e.preventDefault();
            alert('Veuillez saisir une adresse.');
            return;
        }
    });

    // Auto-resize textareas
    document.querySelectorAll('textarea').forEach(textarea => {
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = this.scrollHeight + 'px';
        });
    });
</script>
@endpush
