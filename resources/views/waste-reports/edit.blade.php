@extends('layouts.modern')

@section('title', 'Modifier le Signalement - EcoManage')
@section('page-title', 'Modifier le Signalement')

@section('content')
<div class="page-header">
    <h2 class="page-title">✏️ Modifier le Signalement #{{ $wasteReport->id }}</h2>
    <p class="page-subtitle">Modifiez les détails de votre signalement de déchets</p>
</div>

<!-- Status Alert -->
@if($wasteReport->status !== 'pending')
<div class="alert alert-info">
    <div class="alert-icon">ℹ️</div>
    <div class="alert-content">
        <strong>Information :</strong> Ce signalement a le statut "{{ ucfirst($wasteReport->status) }}". 
        @if($wasteReport->status === 'assigned')
            Il a été assigné à un collecteur.
        @elseif($wasteReport->status === 'in_progress')
            La collecte est en cours.
        @elseif($wasteReport->status === 'completed')
            La collecte a été terminée.
        @endif
    </div>
</div>
@endif

<!-- Formulaire de Modification -->
<div class="form-container">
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
            <label for="quantity" class="form-label">📦 Quantité Estimée (nombre de sacs)</label>
            <input type="number" name="quantity" id="quantity" class="form-input" 
                   value="{{ old('quantity', $wasteReport->quantity) }}" 
                   min="1" max="50" step="1" required>
            <p class="form-help">Estimez le nombre de sacs poubelles standards (50L) nécessaires</p>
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
        <div class="form-group">
            <label class="form-label">📍 Localisation GPS</label>
            <div class="location-container">
                <div class="location-status" id="locationStatus">
                    📍 Coordonnées actuelles : 
                    Lat: {{ number_format($wasteReport->latitude, 6) }}, 
                    Lng: {{ number_format($wasteReport->longitude, 6) }}
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr auto; gap: 1rem; margin-top: 1rem;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <input type="number" name="latitude" id="latitude" class="form-input" 
                               value="{{ old('latitude', $wasteReport->latitude) }}" 
                               step="0.000001" placeholder="Latitude" readonly>
                        @error('latitude')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <input type="number" name="longitude" id="longitude" class="form-input" 
                               value="{{ old('longitude', $wasteReport->longitude) }}" 
                               step="0.000001" placeholder="Longitude" readonly>
                        @error('longitude')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="button" onclick="updateLocation()" class="btn btn-success">
                        📍 Mettre à Jour Position
                    </button>
                </div>
                
                <small class="form-help">
                    � Cliquez sur "Mettre à Jour Position" pour détecter automatiquement votre position actuelle
                </small>
            </div>
        </div>

            <!-- Actions -->
            <div class="form-actions" style="margin-top:1rem;">
                <button type="submit" class="btn btn-primary">
                    💾 Mettre à Jour le Signalement
                </button>
                <a href="{{ route('waste-reports.show', $wasteReport) }}" class="btn btn-secondary">
                    👁️ Voir le Signalement
                </a>
                <a href="{{ route('waste-reports.index') }}" class="btn btn-secondary">
                    ↩️ Retour à la Liste
                </a>
                
                @can('delete', $wasteReport)
                <button type="button" onclick="confirmDelete()" class="btn btn-danger" style="margin-left: auto;">
                    🗑️ Supprimer
                </button>
                @endcan
            </div>
        </form>
    </div>

    <!-- Conseils de Modification (uniformisé) -->
    <div class="card" style="margin-top:1rem;">
        <h3 class="card-title">💡 Conseils</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 0.75rem;">
            <div style="background: linear-gradient(135deg, #3b82f6, #1d4ed8); padding: 1rem; border-radius: 0.5rem; color: white;">
                <h4 style="margin:0 0 0.5rem 0;">⚖️ Quantité Précise</h4>
                <p style="margin:0; opacity:0.95;">Estimez la quantité pour une meilleure planification.</p>
            </div>
            <div style="background: linear-gradient(135deg, #10b981, #059669); padding: 1rem; border-radius: 0.5rem; color: white;">
                <h4 style="margin:0 0 0.5rem 0;">📍 Localisation</h4>
                <p style="margin:0; opacity:0.95;">Précisez l'adresse et vérifiez les coordonnées GPS.</p>
            </div>
            <div style="background: linear-gradient(135deg, #f59e0b, #d97706); padding: 1rem; border-radius: 0.5rem; color: white;">
                <h4 style="margin:0 0 0.5rem 0;">🚨 Urgence</h4>
                <p style="margin:0; opacity:0.95;">Choisissez le niveau d'urgence adéquat.</p>
            </div>
        </div>
    </div>
    </div>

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

@push('styles')
<style>
    .location-container {
        background: linear-gradient(135deg, #f8fafc, #e2e8f0);
        padding: 1.5rem;
        border-radius: 0.75rem;
        border: 2px dashed #cbd5e0;
        margin-bottom: 1rem;
    }
    
    .location-status {
        font-weight: 600;
        padding: 0.75rem 1rem;
        background: white;
        border-radius: 0.5rem;
        border: 1px solid #e2e8f0;
        color: #4a5568;
        text-align: center;
        margin-bottom: 1rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    
    .form-help {
        display: block;
        margin-top: 0.5rem;
        color: #6b7280;
        font-size: 0.875rem;
        text-align: center;
    }
    
    .alert {
        padding: 1rem;
        border-radius: 0.5rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    
    .alert-info {
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        border: 1px solid #93c5fd;
        color: #1e40af;
    }
    
    .alert-success {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        border: 1px solid #6ee7b7;
        color: #065f46;
    }
    
    .alert-warning {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        border: 1px solid #fbbf24;
        color: #92400e;
    }
    
    .alert-error {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        border: 1px solid #f87171;
        color: #991b1b;
    }
    
    .alert-icon {
        font-size: 1.25rem;
        flex-shrink: 0;
    }
    
    .alert-content {
        flex: 1;
    }
    
    .btn {
        transition: all 0.2s ease;
    }
    
    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    
    .card {
        transition: all 0.2s ease;
    }
    
    .card:hover {
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    
    @media (max-width: 768px) {
        .location-container > div[style*="grid-template-columns"] {
            grid-template-columns: 1fr !important;
        }
    }
</style>
@endpush

@push('scripts')
@php
    $lubConfig = [
        'defaultLat' => config('services.geolocation.default_latitude', -11.6645),
        'defaultLng' => config('services.geolocation.default_longitude', 27.4795),
        'city' => config('services.geolocation.city', 'Lubumbashi'),
        'province' => config('services.geolocation.province', 'Haut-Katanga'),
        'country' => config('services.geolocation.country', 'RDC'),
    ];
@endphp

<script>
    // Configuration pour Lubumbashi
    const LUBUMBASHI_CONFIG = JSON.parse('@json($lubConfig)');

    function updateLocation() {
        const statusElement = document.getElementById('locationStatus');
        const latInput = document.getElementById('latitude');
        const lngInput = document.getElementById('longitude');
        
        // Affichage du statut de chargement
        statusElement.innerHTML = '🔄 Détection de votre position...';
        statusElement.style.color = '#f59e0b';
        
        if (navigator.geolocation) {
            const options = {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 300000 // 5 minutes
            };
            
            navigator.geolocation.getCurrentPosition(function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                const accuracy = position.coords.accuracy;
                
                // Mise à jour des champs
                latInput.value = lat;
                lngInput.value = lng;
                
                // Mise à jour du statut
                statusElement.innerHTML = `✅ Position mise à jour : Lat: ${lat.toFixed(6)}, Lng: ${lng.toFixed(6)} (Précision: ${Math.round(accuracy)}m)`;
                statusElement.style.color = '#10b981';
                
                // Notification de succès
                showNotification('✅ Position détectée avec succès!', 'success');
                
            }, function(error) {
                console.error('Erreur de géolocalisation:', error);
                
                // Fallback avec coordonnées de Lubumbashi + variation
                const fallbackLat = LUBUMBASHI_CONFIG.defaultLat + (Math.random() - 0.5) * 0.02;
                const fallbackLng = LUBUMBASHI_CONFIG.defaultLng + (Math.random() - 0.5) * 0.02;
                
                latInput.value = fallbackLat;
                lngInput.value = fallbackLng;
                
                let errorMessage = 'Position par défaut utilisée pour ' + LUBUMBASHI_CONFIG.city;
                switch(error.code) {
                    case error.PERMISSION_DENIED:
                        errorMessage = 'Géolocalisation refusée. ' + errorMessage;
                        break;
                    case error.POSITION_UNAVAILABLE:
                        errorMessage = 'Position indisponible. ' + errorMessage;
                        break;
                    case error.TIMEOUT:
                        errorMessage = 'Délai de détection dépassé. ' + errorMessage;
                        break;
                }
                
                statusElement.innerHTML = `⚠️ ${errorMessage} - Lat: ${fallbackLat.toFixed(6)}, Lng: ${fallbackLng.toFixed(6)}`;
                statusElement.style.color = '#f59e0b';
                
                showNotification('⚠️ Position par défaut utilisée', 'warning');
            }, options);
        } else {
            // Navigateur ne supporte pas la géolocalisation
            const fallbackLat = LUBUMBASHI_CONFIG.defaultLat + (Math.random() - 0.5) * 0.02;
            const fallbackLng = LUBUMBASHI_CONFIG.defaultLng + (Math.random() - 0.5) * 0.02;
            
            latInput.value = fallbackLat;
            lngInput.value = fallbackLng;
            
            statusElement.innerHTML = `❌ Géolocalisation non supportée - Position par défaut: Lat: ${fallbackLat.toFixed(6)}, Lng: ${fallbackLng.toFixed(6)}`;
            statusElement.style.color = '#ef4444';
            
            showNotification('❌ Géolocalisation non supportée', 'error');
        }
    }

    function showNotification(message, type) {
        // Créer l'élément de notification
        const notification = document.createElement('div');
        notification.className = `alert alert-${type}`;
        notification.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 1000; min-width: 300px;';
        notification.innerHTML = `
            <div class="alert-content">
                ${message}
            </div>
        `;
        
        document.body.appendChild(notification);
        
        // Supprimer après 3 secondes
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 3000);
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
            showNotification('❌ Veuillez sélectionner un type de déchets', 'error');
            return;
        }
        
        if (!quantity || quantity <= 0) {
            e.preventDefault();
            showNotification('❌ Veuillez saisir une quantité valide', 'error');
            return;
        }
        
        showNotification('💾 Mise à jour en cours...', 'info');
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
