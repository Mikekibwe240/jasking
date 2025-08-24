<!DOCTYPE html>
<html>
<head>
    <title>Modifier le Signalement - Gestion des Déchets</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0; 
            padding: 0; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .header {
            background-color: #3b82f6;
            color: white;
            padding: 1rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .container { 
            max-width: 600px; 
            margin: 40px auto; 
            background: white; 
            padding: 30px; 
            border-radius: 12px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        .form-title {
            text-align: center;
            color: #1f2937;
            margin-bottom: 30px;
            font-size: 28px;
            font-weight: bold;
        }
        .form-subtitle {
            text-align: center;
            color: #6b7280;
            margin-bottom: 30px;
        }
        .form-group { 
            margin-bottom: 25px; 
        }
        .form-group label { 
            display: block; 
            margin-bottom: 8px; 
            font-weight: 600; 
            color: #374151;
            font-size: 14px;
        }
        .form-control { 
            width: 100%; 
            padding: 12px 16px; 
            border: 2px solid #e5e7eb; 
            border-radius: 8px; 
            font-size: 16px;
            transition: border-color 0.3s ease;
            box-sizing: border-box;
        }
        .form-control:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        .btn { 
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white; 
            padding: 15px 30px; 
            border: none; 
            border-radius: 8px; 
            font-size: 16px;
            font-weight: 600;
            cursor: pointer; 
            width: 100%;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            margin-bottom: 15px;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(59, 130, 246, 0.4);
        }
        .btn:active {
            transform: translateY(0);
        }
        .btn-secondary {
            background: #6b7280;
            margin-bottom: 15px;
        }
        .btn-secondary:hover {
            background: #4b5563;
            box-shadow: 0 5px 15px rgba(107, 114, 128, 0.4);
        }
        .btn-danger {
            background: #ef4444;
        }
        .btn-danger:hover {
            background: #dc2626;
            box-shadow: 0 5px 15px rgba(239, 68, 68, 0.4);
        }
        .location-info {
            background: #f0f9ff;
            border: 1px solid #0ea5e9;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            display: none;
        }
        .location-info.show {
            display: block;
        }
        .location-status {
            font-size: 14px;
            color: #0369a1;
            margin-bottom: 10px;
        }
        .photo-preview {
            margin-top: 10px;
            max-width: 200px;
            border-radius: 8px;
            display: none;
        }
        .current-photo {
            margin-top: 10px;
            max-width: 200px;
            border-radius: 8px;
        }
        .file-input-wrapper {
            position: relative;
            display: inline-block;
            width: 100%;
        }
        .file-input-custom {
            background: #f3f4f6;
            border: 2px dashed #d1d5db;
            padding: 20px;
            text-align: center;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .file-input-custom:hover {
            border-color: #3b82f6;
            background: #eff6ff;
        }
        .file-input-custom input[type="file"] {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
        }
        .alert-error {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
        }
        .alert-warning {
            background-color: #fef3c7;
            border: 1px solid #fbbf24;
            color: #92400e;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #3b82f6;
            text-decoration: none;
            font-weight: 500;
        }
        .back-link:hover {
            text-decoration: underline;
        }
        .status-info {
            background: #dbeafe;
            border: 1px solid #3b82f6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            text-align: center;
        }
        .status-info strong {
            color: #1e40af;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🗑️ Gestion des Déchets</h1>
    </div>

    <div class="container">
        <a href="{{ route('waste-reports.show', $wasteReport) }}" class="back-link">← Retour au signalement</a>
        
        <h2 class="form-title">✏️ Modifier le Signalement</h2>
        <p class="form-subtitle">Modifiez les informations de votre signalement de déchets</p>

        <div class="status-info">
            <strong>ℹ️ Information :</strong> Vous ne pouvez modifier que les signalements en attente de collecte.
        </div>

        @if($errors->any())
            <div class="alert alert-error">
                <strong>Erreurs :</strong>
                <ul style="margin: 5px 0 0 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($wasteReport->status !== 'pending')
            <div class="alert alert-warning">
                <strong>⚠️ Attention :</strong> Ce signalement ne peut plus être modifié car il a déjà été traité.
            </div>
        @else
            <div class="location-info" id="locationInfo">
                <div class="location-status" id="locationStatus">📍 Détection de votre position...</div>
            </div>

            <form action="{{ route('waste-reports.update', $wasteReport) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label for="address">📍 Adresse ou lieu précis *</label>
                    <input type="text" id="address" name="address" class="form-control" 
                           placeholder="Ex: 123 Rue de la Paix, Paris" 
                           value="{{ old('address', $wasteReport->address) }}" required>
                    <small style="color: #6b7280; font-size: 12px;">Soyez le plus précis possible pour faciliter la collecte</small>
                </div>
                
                <div class="form-group">
                    <label for="quantity">📦 Quantité estimée (nombre de sacs) *</label>
                    <input type="number" id="quantity" name="quantity" class="form-control" 
                           min="1" max="50" placeholder="Ex: 3" 
                           value="{{ old('quantity', $wasteReport->quantity) }}" required>
                    <small style="color: #6b7280; font-size: 12px;">Estimation du volume en équivalent sacs poubelle</small>
                </div>
                
                <div class="form-group">
                    <label for="photo">📷 Photo des déchets (optionnel)</label>
                    @if($wasteReport->photo)
                        <div style="margin-bottom: 10px;">
                            <strong>Photo actuelle :</strong><br>
                            <img src="{{ Storage::url($wasteReport->photo) }}" alt="Photo actuelle" class="current-photo">
                        </div>
                    @endif
                    <div class="file-input-wrapper">
                        <div class="file-input-custom">
                            <input type="file" id="photo" name="photo" accept="image/*" onchange="previewImage(this)">
                            <div>
                                📷 {{ $wasteReport->photo ? 'Changer la photo' : 'Ajouter une photo' }}<br>
                                <small style="color: #6b7280;">JPG, PNG - Max 5MB</small>
                            </div>
                        </div>
                    </div>
                    <img id="imagePreview" class="photo-preview" alt="Aperçu de la nouvelle image">
                </div>
                
                <input type="hidden" id="latitude" name="latitude" value="{{ old('latitude', $wasteReport->latitude) }}">
                <input type="hidden" id="longitude" name="longitude" value="{{ old('longitude', $wasteReport->longitude) }}">
                
                <button type="submit" class="btn">💾 Sauvegarder les Modifications</button>
            </form>

            <!-- Actions supplémentaires -->
            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <a href="{{ route('waste-reports.show', $wasteReport) }}" class="btn btn-secondary" style="width: auto; flex: 1;">Annuler</a>
                <form action="{{ route('waste-reports.destroy', $wasteReport) }}" method="POST" style="flex: 1;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce signalement ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" style="width: 100%;">🗑️ Supprimer</button>
                </form>
            </div>
        @endif
    </div>
    
    <script>
        // Gestion de la géolocalisation
        let locationDetected = false;
        
        function detectLocation() {
            const locationInfo = document.getElementById('locationInfo');
            const locationStatus = document.getElementById('locationStatus');
            
            locationInfo.classList.add('show');
            
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        document.getElementById('latitude').value = position.coords.latitude;
                        document.getElementById('longitude').value = position.coords.longitude;
                        locationStatus.innerHTML = '✅ Position mise à jour';
                        locationStatus.style.color = '#059669';
                        locationDetected = true;
                    },
                    function(error) {
                        locationStatus.innerHTML = '⚠️ Position actuelle conservée';
                        locationStatus.style.color = '#d97706';
                        console.log('Erreur géolocalisation:', error);
                    },
                    {
                        enableHighAccuracy: true,
                        timeout: 10000,
                        maximumAge: 300000
                    }
                );
            } else {
                locationStatus.innerHTML = '⚠️ Position actuelle conservée';
                locationStatus.style.color = '#dc2626';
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

        // Démarrer la détection de localisation au chargement (optionnel pour l'édition)
        window.addEventListener('load', function() {
            const status = '{{ $wasteReport->status }}';
            if (status === 'pending') {
                detectLocation();
            }
        });
    </script>
</body>
</html>
