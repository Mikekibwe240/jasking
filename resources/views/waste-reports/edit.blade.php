@extends('layouts.modern')

@section('title', 'Modifier le Signalement - EcoManage')
@section('page-title', 'Modifier le Signalement')

@section('content')
<div class="page-header">
    <h2 class="page-title">✏️ Modifier le Signalement #{{ $wasteReport->id }}</h2>
    <p class="page-subtitle">Modifiez les détails de votre signalement de déchets</p>
</div>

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

<div class="form-container">
    <div class="form-grid">
        <div class="card report-panel">
            <h3 class="card-title">📝 Informations du signalement</h3>

            {{-- Flash messages --}}
            @if(session('success'))
                <div class="alert alert-success" id="flash-success">✅ {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error" id="flash-error">⚠️ {{ session('error') }}</div>
            @endif
            <form action="{{ route('waste-reports.update', $wasteReport) }}" method="POST" enctype="multipart/form-data" id="wasteReportEditForm">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <div class="location-status-card" id="locationInfo">
                        <div class="location-status" id="locationStatus">📍 Cliquez sur le bouton ci-dessous pour obtenir votre position automatiquement</div>
                        <button type="button" onclick="getLocation()" class="btn btn-secondary" id="locationBtn">🌍 Obtenir ma position</button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="address" class="form-label">📍 Adresse précise *</label>
                    <textarea name="address" id="address" rows="3" class="form-textarea" placeholder="Ex: Avenue Lumumba, Quartier Kenya, Commune Lubumbashi" required>{{ old('address', $wasteReport->address) }}</textarea>
                    <p class="form-help">Indiquez l'adresse la plus précise possible (rue, quartier, commune, points de repère)</p>
                    <p class="form-error" id="error-address">@error('address'){{ $message }}@enderror</p>
                </div>

                <div class="form-group">
                    <label for="waste_type" class="form-label">🗑️ Type de Déchets *</label>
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
                        <option value="autre" {{ old('waste_type', $wasteReport->waste_type) == 'autre' ? 'selected' : '' }}>❓ Autre</option>
                    </select>
                    <p class="form-help">Sélectionnez le type de déchets qui correspond le mieux à votre signalement</p>
                    <p class="form-error" id="error-waste_type">@error('waste_type'){{ $message }}@enderror</p>
                </div>

                <div class="form-group">
                    <label for="quantity" class="form-label">📦 Quantité estimée (nombre de sacs) *</label>
                    <input type="number" id="quantity" name="quantity" value="{{ old('quantity', $wasteReport->quantity) }}" step="1" min="1" max="50" required class="form-input" placeholder="Ex: 3">
                    <p class="form-help">Estimez le nombre de sacs poubelles standards (50L) nécessaires</p>
                    <p class="form-error" id="error-quantity">@error('quantity'){{ $message }}@enderror</p>
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">📝 Description Détaillée (optionnel)</label>
                    <textarea name="description" id="description" rows="4" class="form-textarea" placeholder="Décrivez les déchets en détail">{{ old('description', $wasteReport->description) }}</textarea>
                    <p class="form-help">Plus de détails aident nos équipes à mieux préparer la collecte</p>
                    <p class="form-error" id="error-description">@error('description'){{ $message }}@enderror</p>
                </div>

                <div class="form-group">
                    <label for="urgency" class="form-label">🚨 Niveau d'Urgence *</label>
                    <select name="urgency" id="urgency" class="form-select" required>
                        <option value="">Sélectionnez le niveau d'urgence</option>
                        <option value="low" {{ old('urgency', $wasteReport->urgency) == 'low' ? 'selected' : '' }}>🟢 Faible</option>
                        <option value="medium" {{ old('urgency', $wasteReport->urgency) == 'medium' ? 'selected' : '' }}>🟡 Moyenne</option>
                        <option value="high" {{ old('urgency', $wasteReport->urgency) == 'high' ? 'selected' : '' }}>🟠 Élevée</option>
                        <option value="urgent" {{ old('urgency', $wasteReport->urgency) == 'urgent' ? 'selected' : '' }}>🔴 Urgente</option>
                    </select>
                    <p class="form-help">L'urgence détermine la priorité de traitement de votre signalement</p>
                    <p class="form-error" id="error-urgency">@error('urgency'){{ $message }}@enderror</p>
                </div>

                <div class="form-group">
                    <label for="photo" class="form-label">📸 Photo des déchets (optionnel)</label>
                    <div class="file-input-wrapper">
                        <div class="file-input-custom">
                            <input type="file" id="photo" name="photo" accept="image/*" onchange="previewImage(this)">
                            <div>📷 Cliquez pour ajouter/mettre à jour une photo<br><small>JPG, PNG - Max 2MB</small></div>
                        </div>
                    </div>
                    @if($wasteReport->photo)
                        <img id="imagePreview" class="photo-preview" src="{{ asset('storage/'.$wasteReport->photo) }}" alt="Aperçu de l'image">
                    @else
                        <img id="imagePreview" class="photo-preview" alt="Aperçu de l'image" style="display:none;">
                    @endif
                    <p class="form-help">Une photo aide nos équipes à mieux comprendre la situation</p>
                    <p class="form-error" id="error-photo">@error('photo'){{ $message }}@enderror</p>
                </div>

                <input type="hidden" id="latitude" name="latitude" value="{{ old('latitude', $wasteReport->latitude) }}">
                <input type="hidden" id="longitude" name="longitude" value="{{ old('longitude', $wasteReport->longitude) }}">

                <div class="form-actions" style="margin-top:1rem;">
                    <button type="submit" class="btn btn-primary" id="submitBtn">📋 Mettre à jour</button>
                    <a href="{{ route('waste-reports.index') }}" class="btn btn-secondary">↩️ Annuler</a>
                    @can('delete', $wasteReport)
                    <button type="button" onclick="confirmDelete()" class="btn btn-danger" style="margin-left:auto;">🗑️ Supprimer</button>
                    @endcan
                </div>
            </form>
        </div>

        <aside class="side-column">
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

            <div class="card">
                <h3 class="card-title">💡 Conseils pour un signalement utile</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 0.75rem;">
                    <div style="background: linear-gradient(135deg, #3b82f6, #1d4ed8); padding: 1rem; border-radius: 0.5rem; color: white;">
                        <h4 style="margin:0 0 0.5rem 0;">📷 Photo claire</h4>
                        <p style="margin:0; opacity:0.95;">Prenez une photo large montrant le volume et le contexte (repères visibles).</p>
                    </div>
                    <div style="background: linear-gradient(135deg, #10b981, #059669); padding: 1rem; border-radius: 0.5rem; color: white;">
                        <h4 style="margin:0 0 0.5rem 0;">📍 Adresse précise</h4>
                        <p style="margin:0; opacity:0.95;">Ajoutez rue/quartier/point de repère pour faciliter la localisation.</p>
                    </div>
                    <div style="background: linear-gradient(135deg, #f59e0b, #d97706); padding: 1rem; border-radius: 0.5rem; color: white;">
                        <h4 style="margin:0 0 0.5rem 0;">⚠️ Sécurité</h4>
                        <p style="margin:0; opacity:0.95;">Ne vous approchez pas d'objets dangereux pour prendre des photos.</p>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</div>

@can('delete', $wasteReport)
    <form id="delete-form" action="{{ route('waste-reports.destroy', $wasteReport) }}" method="POST" style="display:none;">@csrf @method('DELETE')</form>
@endcan

@endsection

@push('styles')
<style>
    .form-container { max-width: 780px; margin: 0 auto; padding: 0.4rem 0; }
    .form-grid { display:grid; grid-template-columns: 1fr 320px; gap:1rem; align-items:start; }
    .report-panel { padding: 1.25rem; border-radius: 12px; background: linear-gradient(135deg, #0f172a, #0b1220); border: 1px solid rgba(255,255,255,0.03); box-shadow: 0 8px 24px rgba(2,6,23,0.55); color: #e2e8f0; }
    .card .card-title { margin-bottom: 0.75rem; color: #bfdbfe; }
    .form-group { margin-bottom: 1rem; }
    .form-label { display:block; font-weight:600; margin-bottom:0.4rem; color:#cbd5e1; }
    .form-help { margin-top:0.35rem; color:#94a3b8; font-size:0.9rem; }
    .form-error { margin-top:0.35rem; color:#fca5a5; font-size:0.92rem; }
    .form-input, .form-select, .form-textarea { width:100%; padding:0.7rem 0.9rem; border-radius:8px; border:1px solid rgba(255,255,255,0.06); background: rgba(255,255,255,0.02); color:#e2e8f0; font-size:0.98rem; box-sizing: border-box; }
    .form-input::placeholder, .form-textarea::placeholder { color: #94a3b8; }
    .form-textarea { min-height:88px; resize:vertical; }
    .file-input-wrapper { display:flex; flex-direction:column; gap:0.5rem; }
    .file-input-custom { display:flex; align-items:center; gap:0.75rem; padding:0.7rem; border-radius:8px; border:1px dashed rgba(255,255,255,0.06); cursor:pointer; background: linear-gradient(135deg, rgba(12,16,23,0.35), rgba(8,11,18,0.45)); color: #e2e8f0; }
    .file-input-custom input[type=file] { position:absolute; left:-9999px; }
    .photo-preview { width:100%; max-width:320px; height:200px; object-fit:cover; border-radius:8px; box-shadow:0 12px 30px rgba(2,6,23,0.6); display:block; border:1px solid rgba(255,255,255,0.04); }
    .form-actions { display:flex; gap:0.75rem; justify-content:flex-end; margin-top:0.75rem; }
    .btn { padding:0.65rem 1rem; border-radius:8px; font-weight:700; }
    .btn-primary { background: linear-gradient(90deg,#2563eb,#4f46e5); color:#fff; border:none; }
    .btn-secondary { background:#f1f5f9; color:#0f172a; border:1px solid #e2e8f0; }
    .stat-card { display:flex; gap:0.6rem; align-items:center; background: rgba(255,255,255,0.02); padding:0.6rem; border-radius:8px; }
    .stat-icon { font-size:1.4rem; }
</style>
@endpush

@push('scripts')
<script>
(() => {
    function showInlineError(fieldId, message){ const el = document.getElementById('error-'+fieldId); if(el) el.textContent = message; }
    function clearInlineErrors(){ ['address','waste_type','quantity','description','urgency','photo'].forEach(f=>{ const el=document.getElementById('error-'+f); if(el) el.textContent=''; }); }
    function notify(msg, type){ if (typeof showNotification === 'function') return showNotification(msg, type); alert(msg); }

    function getLocation(){
        const locationInfo = document.getElementById('locationInfo');
        const locationStatus = document.getElementById('locationStatus');
        const locationBtn = document.getElementById('locationBtn');
        if(locationInfo) locationInfo.classList.add('show');
        if(locationBtn){ locationBtn.disabled = true; locationBtn.innerHTML = '🔄 Localisation en cours...'; }
        if(locationStatus){ locationStatus.innerHTML = '🔍 Recherche de votre position...'; locationStatus.style.color = '#3b82f6'; }
        if(navigator.geolocation){
            navigator.geolocation.getCurrentPosition(pos => {
                const lat = pos.coords.latitude; const lng = pos.coords.longitude; const accuracy = pos.coords.accuracy;
                document.getElementById('latitude').value = lat; document.getElementById('longitude').value = lng;
                if(locationStatus) locationStatus.innerHTML = `✅ Position détectée (${Math.round(accuracy)}m)<br>📍 ${lat.toFixed(6)}, ${lng.toFixed(6)}`;
                if(locationBtn){ locationBtn.innerHTML = '✅ Position obtenue'; locationBtn.style.background = 'linear-gradient(135deg, #10b981, #059669)'; }
            }, err => {
                const defaultLat = -11.6645 + (Math.random()-0.5)*0.01; const defaultLng = 27.4795 + (Math.random()-0.5)*0.01;
                document.getElementById('latitude').value = defaultLat.toFixed(8); document.getElementById('longitude').value = defaultLng.toFixed(8);
                let errorMsg = 'Géolocalisation indisponible'; switch(err.code){ case err.PERMISSION_DENIED: errorMsg = 'Permission refusée'; break; case err.POSITION_UNAVAILABLE: errorMsg = 'Position indisponible'; break; case err.TIMEOUT: errorMsg = 'Délai expiré'; break; }
                if(locationStatus) locationStatus.innerHTML = `⚠️ ${errorMsg}<br>📍 Position approximative utilisée (centre de Lubumbashi)`; if(locationBtn) locationBtn.innerHTML = '⚠️ Position approximative';
            }, { enableHighAccuracy:true, timeout:15000, maximumAge:0 });
        } else {
            const defaultLat = -11.6645 + (Math.random()-0.5)*0.01; const defaultLng = 27.4795 + (Math.random()-0.5)*0.01;
            document.getElementById('latitude').value = defaultLat.toFixed(8); document.getElementById('longitude').value = defaultLng.toFixed(8);
            if(locationStatus) locationStatus.innerHTML = '⚠️ Géolocalisation non supportée<br>📍 Position approximative utilisée'; if(locationBtn) locationBtn.innerHTML = '❌ Non supporté';
        }
    }

    function previewImage(input){ const preview = document.getElementById('imagePreview'); if(!preview) return; if(input.files && input.files[0]){ const reader = new FileReader(); reader.onload = e => { preview.src = e.target.result; preview.style.display = 'block'; }; reader.readAsDataURL(input.files[0]); } }

    function confirmDelete(){ if(confirm('Êtes-vous sûr de vouloir supprimer ce signalement?\n\nCette action est irréversible.')){ const f = document.getElementById('delete-form'); if(f) f.submit(); } }

    window.getLocation = getLocation; window.previewImage = previewImage; window.confirmDelete = confirmDelete;

    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('wasteReportEditForm');
        if(form) form.addEventListener('submit', e => {
            clearInlineErrors();
            const wasteType = document.getElementById('waste_type')?.value; const quantity = parseInt(document.getElementById('quantity')?.value || '0',10);
            const address = document.getElementById('address')?.value?.trim();
            let hasError = false;
            if(!address){ showInlineError('address','Veuillez renseigner l\'adresse.'); hasError = true; }
            if(!wasteType){ showInlineError('waste_type','Veuillez sélectionner un type de déchets.'); hasError = true; }
            if(!quantity || quantity <= 0){ showInlineError('quantity','Veuillez saisir une quantité valide (>=1).'); hasError = true; }
            if(hasError){ e.preventDefault(); const flash = document.getElementById('flash-error'); if(flash){ flash.textContent = 'Veuillez corriger les erreurs du formulaire.'; flash.style.display='block'; } window.scrollTo({ top: 150, behavior: 'smooth' }); return; }
            notify('💾 Mise à jour en cours...','info');
        });

        document.querySelectorAll('textarea').forEach(t => { const resize = () => { t.style.height = 'auto'; t.style.height = t.scrollHeight + 'px'; }; t.addEventListener('input', resize); resize(); });
    });
})();
</script>
@endpush
