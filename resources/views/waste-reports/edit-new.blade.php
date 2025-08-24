@extends('layouts.modern')

@section('title', 'Modifier le Signalement - EcoManage')
@section('page-title', 'Modifier le Signalement')

@section('content')
<div class="page-header">
    <h2 class="page-title">✏️ Modifier le Signalement #{{ $wasteReport->id }}</h2>
    <p class="page-subtitle">Modifiez les détails de votre signalement de déchets</p>
</div>

<!-- Formulaire de Modification -->
<div class="card">
    <h3 class="card-title">📝 Informations du Signalement</h3>
    
    <form action="{{ route('waste-reports.update', $wasteReport) }}" method="POST" class="form-container">
        @csrf
        @method('PUT')
        
        <!-- Type de Déchets -->
        <div class="form-group">
            <label for="waste_type" class="form-label">🗑️ Type de Déchets</label>
            <select name="waste_type" id="waste_type" class="form-select" required>
                <option value="">Sélectionnez le type de déchets</option>
                <option value="plastique" {{ old('waste_type', $wasteReport->waste_type) == 'plastique' ? 'selected' : '' }}>♻️ Plastique</option>
                <option value="organique" {{ old('waste_type', $wasteReport->waste_type) == 'organique' ? 'selected' : '' }}>🥬 Déchets Organiques</option>
                <option value="metal" {{ old('waste_type', $wasteReport->waste_type) == 'metal' ? 'selected' : '' }}>🔧 Métal</option>
                <option value="verre" {{ old('waste_type', $wasteReport->waste_type) == 'verre' ? 'selected' : '' }}>🍾 Verre</option>
                <option value="papier" {{ old('waste_type', $wasteReport->waste_type) == 'papier' ? 'selected' : '' }}>📄 Papier/Carton</option>
                <option value="electronique" {{ old('waste_type', $wasteReport->waste_type) == 'electronique' ? 'selected' : '' }}>💻 Électronique</option>
                <option value="dangereux" {{ old('waste_type', $wasteReport->waste_type) == 'dangereux' ? 'selected' : '' }}>⚠️ Déchets Dangereux</option>
                <option value="mixte" {{ old('waste_type', $wasteReport->waste_type) == 'mixte' ? 'selected' : '' }}>🗂️ Déchets Mixtes</option>
            </select>
            @error('waste_type')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Quantité -->
        <div class="form-group">
            <label for="quantity" class="form-label">⚖️ Quantité Estimée (kg)</label>
            <input type="number" name="quantity" id="quantity" class="form-input" 
                   value="{{ old('quantity', $wasteReport->quantity) }}" 
                   min="1" max="10000" step="0.1" required>
            @error('quantity')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Description -->
        <div class="form-group">
            <label for="description" class="form-label">📝 Description Détaillée</label>
            <textarea name="description" id="description" rows="5" class="form-textarea" 
                      placeholder="Décrivez les déchets en détail (état, composition, particularités...)">{{ old('description', $wasteReport->description) }}</textarea>
            @error('description')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Urgence -->
        <div class="form-group">
            <label for="urgency" class="form-label">🚨 Niveau d'Urgence</label>
            <select name="urgency" id="urgency" class="form-select">
                <option value="">Sélectionnez le niveau d'urgence</option>
                <option value="low" {{ old('urgency', $wasteReport->urgency) == 'low' ? 'selected' : '' }}>🟢 Faible - Collecte normale</option>
                <option value="medium" {{ old('urgency', $wasteReport->urgency) == 'medium' ? 'selected' : '' }}>🟡 Moyenne - Collecte dans 24-48h</option>
                <option value="high" {{ old('urgency', $wasteReport->urgency) == 'high' ? 'selected' : '' }}>🟠 Élevée - Collecte dans 24h</option>
                <option value="urgent" {{ old('urgency', $wasteReport->urgency) == 'urgent' ? 'selected' : '' }}>🔴 Urgente - Collecte immédiate</option>
            </select>
            @error('urgency')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Adresse -->
        <div class="form-group">
            <label for="address" class="form-label">📍 Adresse</label>
            <textarea name="address" id="address" rows="3" class="form-textarea" 
                      placeholder="Adresse complète où se trouvent les déchets">{{ old('address', $wasteReport->address) }}</textarea>
            @error('address')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Coordonnées GPS -->
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label for="latitude" class="form-label">🌍 Latitude</label>
                <input type="number" name="latitude" id="latitude" class="form-input" 
                       value="{{ old('latitude', $wasteReport->latitude) }}" 
                       step="0.000001" placeholder="Ex: -4.441931">
                @error('latitude')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="longitude" class="form-label">🌍 Longitude</label>
                <input type="number" name="longitude" id="longitude" class="form-input" 
                       value="{{ old('longitude', $wasteReport->longitude) }}" 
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
                💾 Mettre à Jour le Signalement
            </button>
            <a href="{{ route('waste-reports.show', $wasteReport) }}" class="btn btn-secondary">
                ↩️ Annuler
            </a>
            
            @can('delete', $wasteReport)
            <button type="button" onclick="confirmDelete()" class="btn btn-danger" style="margin-left: auto;">
                🗑️ Supprimer
            </button>
            @endcan
        </div>
    </form>
    
    @can('delete', $wasteReport)
    <form id="delete-form" action="{{ route('waste-reports.destroy', $wasteReport) }}" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
    @endcan
</div>

<!-- Informations Actuelles -->
<div class="card">
    <h3 class="card-title">📊 Informations Actuelles</h3>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
        <div class="stat-card">
            <div class="stat-icon">📅</div>
            <div class="stat-content">
                <div class="stat-number">{{ $wasteReport->created_at->format('d/m/Y') }}</div>
                <div class="stat-label">Date de Création</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">🔄</div>
            <div class="stat-content">
                <div class="stat-number">{{ $wasteReport->updated_at->format('d/m/Y') }}</div>
                <div class="stat-label">Dernière Modification</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">📊</div>
            <div class="stat-content">
                <div class="stat-number">{{ ucfirst($wasteReport->status) }}</div>
                <div class="stat-label">Statut Actuel</div>
            </div>
        </div>
        
        @if($wasteReport->collection)
        <div class="stat-card">
            <div class="stat-icon">🚛</div>
            <div class="stat-content">
                <div class="stat-number">Assigné</div>
                <div class="stat-label">Collecte</div>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Conseils de Modification -->
<div class="card">
    <h3 class="card-title">💡 Conseils</h3>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1rem;">
        <div style="background: linear-gradient(135deg, #3b82f6, #1d4ed8); padding: 1.5rem; border-radius: 0.5rem; color: white;">
            <h4 style="margin: 0 0 0.5rem 0; color: white;">⚖️ Quantité Précise</h4>
            <p style="margin: 0; opacity: 0.9;">Estimez au mieux la quantité pour faciliter la planification de la collecte.</p>
        </div>
        
        <div style="background: linear-gradient(135deg, #10b981, #059669); padding: 1.5rem; border-radius: 0.5rem; color: white;">
            <h4 style="margin: 0 0 0.5rem 0; color: white;">📍 Localisation</h4>
            <p style="margin: 0; opacity: 0.9;">Une adresse précise et des coordonnées GPS facilitent la collecte.</p>
        </div>
        
        <div style="background: linear-gradient(135deg, #f59e0b, #d97706); padding: 1.5rem; border-radius: 0.5rem; color: white;">
            <h4 style="margin: 0 0 0.5rem 0; color: white;">🚨 Urgence</h4>
            <p style="margin: 0; opacity: 0.9;">Indiquez le bon niveau d'urgence selon l'état des déchets.</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function getCurrentLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                document.getElementById('latitude').value = position.coords.latitude;
                document.getElementById('longitude').value = position.coords.longitude;
                alert('Position mise à jour avec succès!');
            }, function(error) {
                alert('Impossible d\'obtenir votre position. Veuillez autoriser la géolocalisation.');
            });
        } else {
            alert('La géolocalisation n\'est pas supportée par ce navigateur.');
        }
    }

    function confirmDelete() {
        if (confirm('Êtes-vous sûr de vouloir supprimer ce signalement?\n\nCette action est irréversible.')) {
            document.getElementById('delete-form').submit();
        }
    }

    // Form validation
    document.querySelector('form[action*="update"]').addEventListener('submit', function(e) {
        const wasteType = document.getElementById('waste_type').value;
        const quantity = document.getElementById('quantity').value;
        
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
