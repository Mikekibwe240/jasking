<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
    <title>Signalement #{{ $wasteReport->id }} - EcoManage</title>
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
        
        .btn-warning {
            background: linear-gradient(135deg, #f59e0b, #d97706);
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
        
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 1rem;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        
        .status-pending {
            background: rgba(245, 158, 11, 0.2);
            color: #f59e0b;
            border: 1px solid #f59e0b;
        }
        
        .status-assigned {
            background: rgba(139, 92, 246, 0.2);
            color: #8b5cf6;
            border: 1px solid #8b5cf6;
        }
        
        .status-completed {
            background: rgba(16, 185, 129, 0.2);
            color: #10b981;
            border: 1px solid #10b981;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }
        
        .info-section {
            background: rgba(30, 41, 59, 0.5);
            border: 1px solid #334155;
            border-radius: 0.5rem;
            padding: 1.5rem;
        }
        
        .info-title {
            color: #e2e8f0;
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .info-item {
            margin-bottom: 1rem;
        }
        
        .info-label {
            color: #94a3b8;
            font-size: 0.875rem;
            display: block;
            margin-bottom: 0.25rem;
        }
        
        .info-value {
            color: #e2e8f0;
            margin: 0;
            font-weight: 500;
        }
        
        .user-avatar {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2rem;
        }
        
        .timeline {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        .timeline-item {
            background: rgba(30, 41, 59, 0.5);
            border: 1px solid #334155;
            border-radius: 0.5rem;
            padding: 1rem;
            border-left: 4px solid;
        }
        
        .timeline-created { border-left-color: #10b981; }
        .timeline-assigned { border-left-color: #3b82f6; }
        .timeline-updated { border-left-color: #f59e0b; }
        .timeline-completed { border-left-color: #059669; }
        
        .admin-actions {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid #ef4444;
            border-radius: 0.5rem;
            padding: 1rem;
            margin-top: 1rem;
        }
        
        .admin-actions h4 {
            color: #ef4444;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .map-placeholder {
            background: #374151;
            border-radius: 0.5rem;
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 1rem;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            border: 1px solid;
        }
        
        .alert-info {
            background: rgba(59, 130, 246, 0.1);
            border-color: #3b82f6;
            color: #93c5fd;
        }
        
        .alert-warning {
            background: rgba(245, 158, 11, 0.1);
            border-color: #f59e0b;
            color: #fbbf24;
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
            <h1 class="header-title">🗂️ Signalement #{{ $wasteReport->id }}</h1>
            <div>
                @if($isAdmin)
                    <span class="status-badge" style="background: rgba(239, 68, 68, 0.2); color: #ef4444; border: 1px solid #ef4444;">ADMIN</span>
                @elseif($isCollector)
                    <span class="status-badge" style="background: rgba(139, 92, 246, 0.2); color: #8b5cf6; border: 1px solid #8b5cf6;">COLLECTEUR</span>
                @endif
                <span class="status-badge status-{{ $wasteReport->status }}">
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
            <!-- Actions de retour -->
            <div style="margin-bottom: 2rem;">
                @if($isAdmin || $isCollector)
                    <a href="/admin/waste-reports" class="btn btn-secondary">
                        ↩️ Retour aux Signalements
                    </a>
                @else
                    <a href="/waste-reports" class="btn btn-secondary">
                        ↩️ Mes Signalements
                    </a>
                @endif
                
                @if($wasteReport->collection)
                    <a href="/collections/{{ $wasteReport->collection->id }}" class="btn btn-primary">
                        🚛 Voir Collection
                    </a>
                @endif
            </div>

            <!-- Actions Admin -->
            @if($isAdmin)
                <div class="admin-actions">
                    <h4>⚙️ Actions Administrateur</h4>
                    <div>
                        @if(!$wasteReport->collection)
                            <a href="/collections/create?waste_report_id={{ $wasteReport->id }}" class="btn btn-success">
                                ➕ Assigner une Collecte
                            </a>
                        @endif
                        
                        @if($wasteReport->status !== 'completed')
                            <form method="POST" action="/waste-reports/{{ $wasteReport->id }}/update-status" style="display: inline;">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="completed">
                                <button type="submit" class="btn btn-success" onclick="return confirm('Marquer ce signalement comme terminé ?')">
                                    ✅ Marquer Terminé
                                </button>
                            </form>
                        @endif
                        
                        <a href="/waste-reports/{{ $wasteReport->id }}/edit" class="btn btn-warning">
                            ✏️ Modifier
                        </a>
                        
                        <form method="POST" action="/waste-reports/{{ $wasteReport->id }}" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce signalement ?')">
                                🗑️ Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            <!-- Informations principales -->
            <div class="info-grid">
                <!-- Détails du signalement -->
                <div class="info-section">
                    <h3 class="info-title">🗑️ Détails des Déchets</h3>
                    
                    <div class="info-item">
                        <label class="info-label">Quantité Estimée</label>
                        <p class="info-value">{{ $wasteReport->quantity }}</p>
                    </div>
                    
                    @if($wasteReport->description)
                    <div class="info-item">
                        <label class="info-label">Description</label>
                        <p class="info-value" style="line-height: 1.6;">{{ $wasteReport->description }}</p>
                    </div>
                    @endif
                    
                    <div class="info-item">
                        <label class="info-label">Date de Signalement</label>
                        <p class="info-value">{{ $wasteReport->created_at->format('d/m/Y à H:i') }}</p>
                    </div>
                    
                    @if($wasteReport->urgency)
                    <div class="info-item">
                        <label class="info-label">Niveau d'Urgence</label>
                        <span class="status-badge status-{{ $wasteReport->urgency }}">
                            {{ ucfirst($wasteReport->urgency) }}
                        </span>
                    </div>
                    @endif
                </div>
                
                <!-- Informations utilisateur -->
                <div class="info-section">
                    <h3 class="info-title">👤 Signalé par</h3>
                    
                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                        <div class="user-avatar">
                            {{ strtoupper(substr($wasteReport->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <h4 style="color: #e2e8f0; margin: 0 0 0.25rem 0;">{{ $wasteReport->user->name }}</h4>
                            <p style="color: #94a3b8; margin: 0; font-size: 0.875rem;">{{ $wasteReport->user->email }}</p>
                        </div>
                    </div>
                    
                    @if($isAdmin || $isCollector)
                        @if($wasteReport->user->phone)
                        <div class="info-item">
                            <label class="info-label">Téléphone</label>
                            <p class="info-value">{{ $wasteReport->user->phone }}</p>
                        </div>
                        @endif
                        
                        @if($wasteReport->user->address)
                        <div class="info-item">
                            <label class="info-label">Adresse de l'utilisateur</label>
                            <p class="info-value">{{ $wasteReport->user->address }}</p>
                        </div>
                        @endif
                        
                        <a href="/messages/create?reply_to={{ $wasteReport->user->id }}&subject=Signalement #{{ $wasteReport->id }}" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">
                            💬 Contacter l'Utilisateur
                        </a>
                    @else
                        <div class="alert alert-info">
                            <strong>💡 Votre signalement :</strong> Vous pouvez suivre l'évolution de votre signalement et communiquer avec l'équipe via la messagerie.
                        </div>
                    @endif
                </div>
            </div>

            <!-- Localisation -->
            <div class="card">
                <div class="card-title">📍 Localisation</div>
                
                @if($wasteReport->address)
                <div class="info-item">
                    <label class="info-label">Adresse</label>
                    <p class="info-value">{{ $wasteReport->address }}</p>
                </div>
                @endif
                
                @if($wasteReport->latitude && $wasteReport->longitude)
                <div class="info-item">
                    <label class="info-label">Coordonnées GPS</label>
                    <p class="info-value">Lat: {{ number_format($wasteReport->latitude, 6) }}, Lng: {{ number_format($wasteReport->longitude, 6) }}</p>
                </div>
                
                <div style="display: flex; gap: 1rem; flex-wrap: wrap; margin-top: 1rem;">
                    <a href="https://www.google.com/maps?q={{ $wasteReport->latitude }},{{ $wasteReport->longitude }}" 
                       target="_blank" class="btn btn-success">
                        🗺️ Google Maps
                    </a>
                    <a href="https://maps.apple.com/?q={{ $wasteReport->latitude }},{{ $wasteReport->longitude }}" 
                       target="_blank" class="btn btn-primary">
                        🍎 Apple Maps
                    </a>
                </div>
                
                <div class="map-placeholder">
                    <p style="color: #9ca3af; margin: 0;">🗺️ Carte interactive (à implémenter)</p>
                </div>
                @else
                <div class="alert alert-warning">
                    ⚠️ Aucune information de localisation disponible
                </div>
                @endif
            </div>

            <!-- Collection associée -->
            @if($wasteReport->collection)
            <div class="card">
                <div class="card-title">🚛 Collecte Associée</div>
                
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                    <div>
                        <h4 style="color: #e2e8f0; margin: 0 0 0.5rem 0;">Collecte #{{ $wasteReport->collection->id }}</h4>
                        <p style="color: #94a3b8; margin: 0; font-size: 0.875rem;">
                            Assignée à: {{ $wasteReport->collection->collector->name }}
                        </p>
                    </div>
                    <span class="status-badge status-{{ $wasteReport->collection->status }}">
                        @switch($wasteReport->collection->status)
                            @case('pending') En attente @break
                            @case('assigned') Assigné @break
                            @case('in_progress') En cours @break
                            @case('completed') Terminé @break
                            @default {{ ucfirst($wasteReport->collection->status) }}
                        @endswitch
                    </span>
                </div>
                
                @if($wasteReport->collection->scheduled_date)
                <div class="info-item">
                    <label class="info-label">Date Programmée</label>
                    <p class="info-value">{{ $wasteReport->collection->scheduled_date->format('d/m/Y à H:i') }}</p>
                </div>
                @endif
                
                @if($wasteReport->collection->notes)
                <div class="info-item">
                    <label class="info-label">Notes</label>
                    <p class="info-value" style="line-height: 1.6;">{{ $wasteReport->collection->notes }}</p>
                </div>
                @endif
                
                <a href="/collections/{{ $wasteReport->collection->id }}" class="btn btn-primary">
                    👀 Voir Détails de la Collecte
                </a>
            </div>
            @else
                @if($isAdmin)
                    <div class="card">
                        <div class="card-title">🚛 Collecte</div>
                        <div class="alert alert-warning">
                            ⚠️ Aucune collecte n'a encore été assignée à ce signalement.
                        </div>
                        <a href="/collections/create?waste_report_id={{ $wasteReport->id }}" class="btn btn-success">
                            ➕ Assigner une Collecte
                        </a>
                    </div>
                @endif
            @endif

            <!-- Historique -->
            <div class="card">
                <div class="card-title">📊 Historique</div>
                
                <div class="timeline">
                    <div class="timeline-item timeline-created">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="color: #e2e8f0; font-weight: 500;">✅ Signalement créé</span>
                            <span style="color: #94a3b8; font-size: 0.875rem;">{{ $wasteReport->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>
                    
                    @if($wasteReport->collection)
                    <div class="timeline-item timeline-assigned">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="color: #e2e8f0; font-weight: 500;">🚛 Collecte assignée à {{ $wasteReport->collection->collector->name }}</span>
                            <span style="color: #94a3b8; font-size: 0.875rem;">{{ $wasteReport->collection->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>
                    
                    @if($wasteReport->collection->status === 'completed')
                    <div class="timeline-item timeline-completed">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="color: #e2e8f0; font-weight: 500;">✅ Collecte terminée</span>
                            <span style="color: #94a3b8; font-size: 0.875rem;">{{ $wasteReport->collection->completed_at ? $wasteReport->collection->completed_at->format('d/m/Y H:i') : 'Date non disponible' }}</span>
                        </div>
                    </div>
                    @endif
                    @endif
                    
                    @if($wasteReport->updated_at != $wasteReport->created_at)
                    <div class="timeline-item timeline-updated">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="color: #e2e8f0; font-weight: 500;">✏️ Dernière modification</span>
                            <span style="color: #94a3b8; font-size: 0.875rem;">{{ $wasteReport->updated_at->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</body>
</html>
