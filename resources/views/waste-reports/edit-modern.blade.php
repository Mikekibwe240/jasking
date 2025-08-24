<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
    <title>Modifier Signalement #{{ $wasteReport->id }} - EcoManage</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        :root {
            --sidebar-width: 280px;
        }
        
        body { 
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; 
            background-color: #0f172a; 
            color: #e2e8f0;
            line-height: 1.6;
        }
        
        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            border-right: 1px solid #334155;
            z-index: 50;
            overflow-y: auto;
        }
        
        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid #334155;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.25rem;
            font-weight: 700;
            color: #3b82f6;
            text-decoration: none;
        }
        
        .nav-menu {
            padding: 1.5rem 0;
        }
        
        .nav-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.5rem;
            color: #94a3b8;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        
        .nav-item:hover, .nav-item.active {
            background-color: #1e293b;
            color: #3b82f6;
            border-left-color: #3b82f6;
        }
        
        .nav-icon {
            width: 20px;
            height: 20px;
            font-size: 1.25rem;
        }
        
        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }
        
        .header {
            background: #1e293b;
            border-bottom: 1px solid #334155;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #e2e8f0;
        }
        
        .content {
            padding: 2rem;
        }
        
        .card {
            background: linear-gradient(135deg, #1e293b, #0f172a);
            border: 1px solid #334155;
            border-radius: 1rem;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }
        
        .card-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #e2e8f0;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .form-grid {
            display: grid;
            gap: 1.5rem;
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .form-label {
            color: #e2e8f0;
            font-weight: 500;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .form-input, .form-select, .form-textarea {
            background: #0f172a;
            border: 1px solid #334155;
            border-radius: 0.5rem;
            padding: 0.75rem;
            color: #e2e8f0;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        .form-textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .form-error {
            color: #ef4444;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 0.5rem;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1rem;
            margin-right: 0.5rem;
            margin-bottom: 0.5rem;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #64748b, #475569);
            color: white;
        }
        
        .btn-success {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }
        
        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
        }
        
        .form-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
            flex-wrap: wrap;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #334155;
        }
        
        .coords-grid {
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            gap: 1rem;
            align-items: end;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
        }
        
        .stat-card {
            background: rgba(30, 41, 59, 0.5);
            border: 1px solid #334155;
            border-radius: 0.5rem;
            padding: 1rem;
            text-align: center;
        }
        
        .stat-icon {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }
        
        .stat-number {
            font-size: 1.25rem;
            font-weight: 600;
            color: #e2e8f0;
            margin-bottom: 0.25rem;
        }
        
        .stat-label {
            color: #94a3b8;
            font-size: 0.875rem;
        }
        
        .tips-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1rem;
        }
        
        .tip-card {
            padding: 1.5rem;
            border-radius: 0.5rem;
            color: white;
        }
        
        .tip-card h4 {
            margin: 0 0 0.5rem 0;
            color: white;
            font-size: 1rem;
        }
        
        .tip-card p {
            margin: 0;
            opacity: 0.9;
            font-size: 0.875rem;
            line-height: 1.5;
        }
        
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 1rem;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            background: rgba(59, 130, 246, 0.2);
            color: #3b82f6;
            border: 1px solid #3b82f6;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            border: 1px solid;
        }
        
        .alert-warning {
            background: rgba(245, 158, 11, 0.1);
            border-color: #f59e0b;
            color: #fbbf24;
        }
        
        .select-option {
            background: #0f172a;
            color: #e2e8f0;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <a href="/dashboard" class="logo">
                <span>🌱</span>
                <span>EcoManage</span>
            </a>
        </div>
        
        <nav class="nav-menu">
            <a href="/dashboard" class="nav-item">
                <span class="nav-icon">🏠</span>
                <span>Tableau de bord</span>
            </a>
            <a href="/messages" class="nav-item">
                <span class="nav-icon">💬</span>
                <span>Messages</span>
            </a>
            <a href="/collections" class="nav-item">
                <span class="nav-icon">📋</span>
                <span>Collectes</span>
            </a>
            @php
                $user = auth()->user();
                $userRoles = $user->roles->pluck('name')->toArray();
                $isAdmin = in_array('admin', $userRoles);
                $isCollector = in_array('collector', $userRoles);
            @endphp
            @if($isAdmin || $isCollector)
                <a href="/admin/waste-reports" class="nav-item">
                    <span class="nav-icon">📊</span>
                    <span>Signalements</span>
                </a>
            @else
                <a href="/waste-reports" class="nav-item active">
                    <span class="nav-icon">📊</span>
                    <span>Mes Signalements</span>
                </a>
            @endif
            <a href="/profile" class="nav-item">
                <span class="nav-icon">👤</span>
                <span>Mon Profil</span>
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h1 class="header-title">✏️ Modifier Signalement #{{ $wasteReport->id }}</h1>
            <div>
                @if($isAdmin)
                    <span class="status-badge" style="background: rgba(239, 68, 68, 0.2); color: #ef4444; border: 1px solid #ef4444;">ADMIN</span>
                @endif
                <span class="status-badge">
                    @switch($wasteReport->status)
                        @case('pending') En attente @break
                        @case('assigned') Assigné @break
                        @case('completed') Terminé @break
                        @default {{ ucfirst($wasteReport->status) }}
                    @endswitch
                </span>
            </div>
        </div>
        
        <div class="content">
            @if($wasteReport->status !== 'pending')
                <div class="alert alert-warning">
                    ⚠️ <strong>Attention :</strong> Ce signalement a déjà été traité. Les modifications peuvent affecter la collecte assignée.
                </div>
            @endif

            <!-- Actions de retour -->
            <div style="margin-bottom: 2rem;">
                <a href="/waste-reports/{{ $wasteReport->id }}" class="btn btn-secondary">
                    ↩️ Retour au Signalement
                </a>
                @if($isAdmin || $isCollector)
                    <a href="/admin/waste-reports" class="btn btn-secondary">
                        📊 Tous les Signalements
                    </a>
                @endif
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
