@extends('layouts.modern')

@section('title', 'Nouveau Signalement - EcoManage')
@section('page-title', 'Nouveau Signalement')

@section('content')
<div class="page-header">
    <h2 class="page-title">📋 Nouveau Signalement</h2>
    <p class="page-subtitle">Signalez des déchets abandonnés à Lubumbashi</p>
</div>

<div class="form-container">
    <div class="card report-panel">
        <h3 class="card-title">📝 Informations du signalement</h3>
        {{-- Flash messages --}}
        @if(session('success'))
            <div class="alert alert-success" id="flash-success">✅ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error" id="flash-error">⚠️ {{ session('error') }}</div>
        @endif

        <form action="{{ route('waste-reports.store') }}" method="POST" enctype="multipart/form-data" id="wasteReportForm">
        @csrf
        
        <!-- Statut de géolocalisation -->
        <div class="form-group">
            <div class="location-status-card" id="locationInfo">
                <div class="location-status" id="locationStatus">
                    📍 Cliquez sur le bouton ci-dessous pour obtenir votre position automatiquement
                </div>
                <button type="button" onclick="getLocation()" class="btn btn-secondary" id="locationBtn">
                    🌍 Obtenir ma position
                </button>
            </div>
        </div>
        
        <!-- Adresse -->
        <div class="form-group">
            <label for="address" class="form-label">
                📍 Adresse précise *
            </label>
            <textarea name="address" id="address" rows="3" class="form-textarea" 
                      placeholder="Ex: Avenue Lumumba, Quartier Kenya, Commune Lubumbashi, près du marché central" 
                      required>{{ old('address') }}</textarea>
            <p class="form-help">Indiquez l'adresse la plus précise possible (rue, quartier, commune, points de repère)</p>
            <p class="form-error" id="error-address">@error('address'){{ $message }}@enderror</p>
        </div>

        <!-- Type de Déchets -->
        <div class="form-group">
            <label for="waste_type" class="form-label">🗑️ Type de Déchets *</label>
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
                <option value="autre" {{ old('waste_type') == 'autre' ? 'selected' : '' }}>❓ Autre</option>
            </select>
            <p class="form-help">Sélectionnez le type de déchets qui correspond le mieux à votre signalement</p>
            <p class="form-error" id="error-waste_type">@error('waste_type'){{ $message }}@enderror</p>
        </div>

        <!-- Quantité -->
        <div class="form-group">
            <label for="quantity" class="form-label">
                📦 Quantité estimée (nombre de sacs) *
            </label>
            <input type="number" 
                   id="quantity" 
                   name="quantity" 
                   value="{{ old('quantity') }}"
                   step="1"
                   min="1"
                   max="50"
                   required
                   class="form-input"
                   placeholder="Ex: 3">
            <p class="form-help">Estimez le nombre de sacs poubelles standards (50L) nécessaires</p>
            <p class="form-error" id="error-quantity">@error('quantity'){{ $message }}@enderror</p>
        </div>

        <!-- Description -->
        <div class="form-group">
            <label for="description" class="form-label">📝 Description Détaillée (optionnel)</label>
            <textarea name="description" id="description" rows="4" class="form-textarea" 
                      placeholder="Décrivez les déchets en détail (état, composition, particularités, odeurs, risques...)">{{ old('description') }}</textarea>
            <p class="form-help">Plus de détails aident nos équipes à mieux préparer la collecte</p>
            <p class="form-error" id="error-description">@error('description'){{ $message }}@enderror</p>
        </div>

        <!-- Urgence -->
        <div class="form-group">
            <label for="urgency" class="form-label">🚨 Niveau d'Urgence *</label>
            <select name="urgency" id="urgency" class="form-select" required>
                <option value="">Sélectionnez le niveau d'urgence</option>
                <option value="low" {{ old('urgency') == 'low' ? 'selected' : '' }}>🟢 Faible - Collecte normale (dans la semaine)</option>
                <option value="medium" {{ old('urgency') == 'medium' ? 'selected' : '' }}>🟡 Moyenne - Collecte dans 24-48h</option>
                <option value="high" {{ old('urgency') == 'high' ? 'selected' : '' }}>🟠 Élevée - Collecte dans 24h</option>
                <option value="urgent" {{ old('urgency') == 'urgent' ? 'selected' : '' }}>🔴 Urgente - Collecte immédiate</option>
            </select>
            <p class="form-help">L'urgence détermine la priorité de traitement de votre signalement</p>
            <p class="form-error" id="error-urgency">@error('urgency'){{ $message }}@enderror</p>
        </div>

        <!-- Photo des déchets -->
        <div class="form-group">
            <label for="photo" class="form-label">
                📸 Photo des déchets (optionnel)
            </label>
            <div class="file-input-wrapper">
                <div class="file-input-custom">
                    <input type="file" id="photo" name="photo" accept="image/*" onchange="previewImage(this)">
                    <div>
                        📷 Cliquez pour ajouter une photo<br>
                        <small>JPG, PNG - Max 2MB</small>
                    </div>
                </div>
            </div>
            <img id="imagePreview" class="photo-preview" alt="Aperçu de l'image" style="display: none;">
            <p class="form-help">Une photo aide nos équipes à mieux comprendre la situation</p>
            <p class="form-error" id="error-photo">@error('photo'){{ $message }}@enderror</p>
        </div>

        <!-- Coordonnées cachées -->
        <input type="hidden" id="latitude" name="latitude" value="{{ old('latitude', config('services.geolocation.default_latitude')) }}">
        <input type="hidden" id="longitude" name="longitude" value="{{ old('longitude', config('services.geolocation.default_longitude')) }}">
        
        @error('latitude')
            <p class="form-error">{{ $message }}</p>
        @enderror
        @error('longitude')
            <p class="form-error">{{ $message }}</p>
        @enderror

            <!-- Buttons -->
            <div class="form-actions" style="margin-top:1rem;">
                <button type="submit" class="btn btn-primary" id="submitBtn">
                    📋 Créer le signalement
                </button>
                <a href="{{ route('waste-reports.index') }}" class="btn btn-secondary">
                    ↩️ Annuler
                </a>
            </div>
        </form>
    </div>

    <!-- Conseils similaire au form "Nouveau Message" -->
    <div class="card" style="margin-top:1rem;">
        <h3 class="card-title">💡 Conseils pour un signalement utile</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 0.75rem;">
            <div style="background: linear-gradient(135deg, #3b82f6, #1d4ed8); padding: 1rem; border-radius: 0.5rem; color: white;">
                <h4 style="margin:0 0 0.5rem 0;">📷 Photo claire</h4>
                <p style="margin:0; opacity:0.95;">Prenez une photo large montrant le volume et le contexte (repères visibles).</p>
            </div>
            <div style="background: linear-gradient(135deg, #10b981, #059669); padding: 1rem; border-radius: 0.5rem; color: white;">
                <h4 style="margin:0 0 0.5rem 0;">� Adresse précise</h4>
                <p style="margin:0; opacity:0.95;">Ajoutez rue/quartier/point de repère pour faciliter la localisation.</p>
            </div>
            <div style="background: linear-gradient(135deg, #f59e0b, #d97706); padding: 1rem; border-radius: 0.5rem; color: white;">
                <h4 style="margin:0 0 0.5rem 0;">⚠️ Sécurité</h4>
                <p style="margin:0; opacity:0.95;">Ne vous approchez pas d'objets dangereux pour prendre des photos.</p>
            </div>
        </div>
    </div>
</div>
    </form>
</div>

<style>
/* Report panel: adapt to the dark layout theme */
.form-container { max-width: 780px; margin: 0 auto; padding: 0.4rem 0; }

.report-panel {
    padding: 1.25rem;
    border-radius: 12px;
    background: linear-gradient(135deg, #0f172a, #0b1220);
    border: 1px solid rgba(255,255,255,0.03);
    box-shadow: 0 8px 24px rgba(2,6,23,0.55);
    max-width: 780px;
    margin: 0 auto;
    color: #e2e8f0;
}

.card .card-title { margin-bottom: 0.75rem; color: #bfdbfe; }

/* Grid layout for larger screens */
.form-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1rem 1.5rem;
}
@media(min-width:900px) {
    .form-grid { grid-template-columns: 1fr 360px; align-items: start; }
}

.side-column {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.location-status-card {
    background: linear-gradient(135deg, #f8fafc, #eef2ff);
    border: 1px solid #e6eefc;
    border-radius: 10px;
    padding: 0.75rem;
    text-align: left;
}

.location-status {
    font-size: 0.95rem;
    margin-bottom: 0.4rem;
    color: #475569;
}

/* Form elements */
.form-group { margin-bottom: 1rem; }
.form-label { display:block; font-weight:600; margin-bottom:0.4rem; color:#cbd5e1; }
.form-help { margin-top:0.35rem; color:#94a3b8; font-size:0.9rem; }
.form-error { margin-top:0.35rem; color:#fca5a5; font-size:0.92rem; }

.form-input, .form-select, .form-textarea {
    width:100%;
    padding:0.7rem 0.9rem;
    border-radius:8px;
    border:1px solid rgba(255,255,255,0.06);
    background: rgba(255,255,255,0.02);
    color:#e2e8f0;
    font-size:0.98rem;
    box-sizing: border-box;
}
.form-input::placeholder, .form-textarea::placeholder { color: #94a3b8; }
.form-textarea { min-height:88px; resize:vertical; }

.file-input-wrapper { display:flex; flex-direction:column; gap:0.5rem; }
.file-input-custom {
    display:flex; align-items:center; gap:0.75rem; padding:0.7rem; border-radius:8px; border:1px dashed rgba(255,255,255,0.06); cursor:pointer; background: linear-gradient(135deg, rgba(12,16,23,0.35), rgba(8,11,18,0.45));
    color: #e2e8f0;
}
.file-input-custom input[type=file] { position:absolute; left:-9999px; }

.photo-preview {
    width:100%; max-width:320px; height:200px; object-fit:cover; border-radius:8px; box-shadow:0 12px 30px rgba(2,6,23,0.6); display:block; border:1px solid rgba(255,255,255,0.04);
}

.form-actions { display:flex; gap:0.75rem; justify-content:flex-end; margin-top:0.75rem; }
.btn { padding:0.65rem 1rem; border-radius:8px; font-weight:700; }
.btn-primary { background: linear-gradient(90deg,#2563eb,#4f46e5); color:#fff; border:none; }
.btn-secondary { background:#f1f5f9; color:#0f172a; border:1px solid #e2e8f0; }

/* Small responsive helpers */
.muted { color:#64748b; font-size:0.9rem; }

</style>
@endsection

@push('scripts')
<script>
function showInlineError(fieldId, message){
    const el = document.getElementById('error-'+fieldId);
    if(el){ el.textContent = message; }
}

function clearInlineErrors(){
    ['address','waste_type','quantity','description','urgency','photo'].forEach(f => {
        const el = document.getElementById('error-'+f); if(el) el.textContent = '';
    });
}

    let locationDetected = false;
    
    function getLocation() {
        const locationInfo = document.getElementById('locationInfo');
        const locationStatus = document.getElementById('locationStatus');
        const locationBtn = document.getElementById('locationBtn');
        
        locationInfo.classList.add('show');
        locationBtn.disabled = true;
        locationBtn.innerHTML = '🔄 Localisation en cours...';
        locationStatus.innerHTML = '🔍 Recherche de votre position...';
        locationStatus.style.color = '#3b82f6';
        
        if (navigator.geolocation) {
            const options = {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 0
            };
            
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    const accuracy = position.coords.accuracy;
                    
                    document.getElementById('latitude').value = lat;
                    document.getElementById('longitude').value = lng;
                    
                    locationStatus.innerHTML = `✅ Position détectée avec précision de ${Math.round(accuracy)}m<br>
                                               📍 Lat: ${lat.toFixed(6)}, Lng: ${lng.toFixed(6)}`;
                    locationStatus.style.color = '#059669';
                    locationBtn.innerHTML = '✅ Position obtenue';
                    locationBtn.style.background = 'linear-gradient(135deg, #10b981, #059669)';
                    locationDetected = true;
                    
                    console.log('Position détectée:', lat, lng, 'Précision:', accuracy + 'm');
                },
                function(error) {
                    // Utiliser des coordonnées par défaut pour Lubumbashi avec variation aléatoire
                    const defaultLat = -11.6645 + (Math.random() - 0.5) * 0.01;
                    const defaultLng = 27.4795 + (Math.random() - 0.5) * 0.01;
                    
                    document.getElementById('latitude').value = defaultLat.toFixed(8);
                    document.getElementById('longitude').value = defaultLng.toFixed(8);
                    
                    let errorMsg = 'Géolocalisation indisponible';
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            errorMsg = 'Permission refusée';
                            break;
                        case error.POSITION_UNAVAILABLE:
                            errorMsg = 'Position indisponible';
                            break;
                        case error.TIMEOUT:
                            errorMsg = 'Délai expiré';
                            break;
                    }
                    
                    locationStatus.innerHTML = `⚠️ ${errorMsg}<br>📍 Position approximative utilisée (centre de Lubumbashi)<br>
                                               <strong>Veuillez être très précis dans l'adresse</strong>`;
                    locationStatus.style.color = '#d97706';
                    locationBtn.innerHTML = '⚠️ Position approximative';
                    locationBtn.style.background = 'linear-gradient(135deg, #f59e0b, #d97706)';
                    
                    console.log('Erreur géolocalisation:', error, 'Coordonnées par défaut utilisées:', defaultLat, defaultLng);
                },
                options
            );
        } else {
            // Géolocalisation non supportée
            const defaultLat = -11.6645 + (Math.random() - 0.5) * 0.01;
            const defaultLng = 27.4795 + (Math.random() - 0.5) * 0.01;
            
            document.getElementById('latitude').value = defaultLat.toFixed(8);
            document.getElementById('longitude').value = defaultLng.toFixed(8);
            
            locationStatus.innerHTML = '⚠️ Géolocalisation non supportée<br>📍 Position approximative utilisée (centre de Lubumbashi)';
            locationStatus.style.color = '#dc2626';
            locationBtn.innerHTML = '❌ Non supporté';
            locationBtn.style.background = 'linear-gradient(135deg, #dc2626, #b91c1c)';
        }
    }

    // Aperçu de l'image
    function previewImage(input) {
        const preview = document.getElementById('imagePreview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Démarrer automatiquement la géolocalisation au chargement
    document.addEventListener('DOMContentLoaded', function() {
        // Afficher les valeurs initiales
        const initialLat = document.getElementById('latitude').value;
        const initialLng = document.getElementById('longitude').value;
        console.log('Valeurs initiales:', initialLat, initialLng);
        
    // Vérifier si ce sont les coordonnées problématiques
        if (Math.abs(parseFloat(initialLat) + 11.666300) < 0.0001 && 
            Math.abs(parseFloat(initialLng) - 27.475000) < 0.0001) {
            console.warn('⚠️ COORDONNÉES PROBLÉMATIQUES DÉTECTÉES DANS LE FORMULAIRE!');
            console.warn('Remplacement par les coordonnées configurées...');
            
            // Forcer les nouvelles coordonnées
            document.getElementById('latitude').value = '-11.6645';
            document.getElementById('longitude').value = '27.4795';
        }
        
        // Petite temporisation pour laisser la page se charger complètement
        setTimeout(getLocation, 500);

        // Client-side validation simple en français
        const form = document.getElementById('wasteReportForm');
        form.addEventListener('submit', function(e){
            clearInlineErrors();
            let hasError = false;
            const address = document.getElementById('address').value.trim();
            const wasteType = document.getElementById('waste_type').value;
            const quantity = parseInt(document.getElementById('quantity').value || '0', 10);

            if(!address){ showInlineError('address', "Veuillez renseigner l'adresse."); hasError = true; }
            if(!wasteType){ showInlineError('waste_type', "Veuillez sélectionner un type de déchets."); hasError = true; }
            if(!quantity || quantity < 1){ showInlineError('quantity', "Veuillez saisir une quantité valide (>=1)."); hasError = true; }

            if(hasError){
                e.preventDefault();
                const flash = document.getElementById('flash-error');
                if(flash){ flash.textContent = 'Veuillez corriger les erreurs du formulaire.'; flash.style.display = 'block'; }
                window.scrollTo({ top: 200, behavior: 'smooth' });
            } else {
                const flash = document.getElementById('flash-success'); if(flash) flash.style.display = 'none';
            }
        });
    });
</script>
@endpush
