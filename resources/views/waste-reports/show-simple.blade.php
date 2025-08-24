<!DOCTYPE html>
<html>
<head>
    <title>Détails du Signalement - Gestion des Déchets</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0; 
            padding: 0; 
            background-color: #f5f5f5;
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
            max-width: 900px; 
            margin: 20px auto; 
            padding: 0 20px;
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
        .main-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            overflow: hidden;
            margin-bottom: 20px;
        }
        .card-header {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .card-title {
            font-size: 28px;
            font-weight: bold;
            margin: 0 0 10px 0;
        }
        .card-subtitle {
            opacity: 0.9;
            font-size: 16px;
        }
        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            margin-top: 15px;
        }
        .status-pending {
            background-color: rgba(245, 158, 11, 0.2);
            color: #92400e;
            border: 2px solid rgba(245, 158, 11, 0.3);
        }
        .status-assigned {
            background-color: rgba(59, 130, 246, 0.2);
            color: #1e40af;
            border: 2px solid rgba(59, 130, 246, 0.3);
        }
        .status-collected {
            background-color: rgba(16, 185, 129, 0.2);
            color: #065f46;
            border: 2px solid rgba(16, 185, 129, 0.3);
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            padding: 30px;
        }
        .info-section {
            background: #f8fafc;
            border-radius: 8px;
            padding: 20px;
        }
        .info-title {
            font-size: 18px;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .info-item {
            margin-bottom: 12px;
        }
        .info-label {
            font-weight: 600;
            color: #4b5563;
            font-size: 14px;
        }
        .info-value {
            color: #1f2937;
            font-size: 16px;
            margin-top: 2px;
        }
        .photo-section {
            grid-column: 1 / -1;
            text-align: center;
        }
        .photo-container {
            max-width: 400px;
            margin: 0 auto;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .photo-container img {
            width: 100%;
            height: auto;
            display: block;
        }
        .no-photo {
            background: #f3f4f6;
            border: 2px dashed #d1d5db;
            border-radius: 12px;
            padding: 40px;
            color: #6b7280;
            font-style: italic;
        }
        .actions {
            padding: 20px 30px;
            background: #f8fafc;
            text-align: center;
            border-top: 1px solid #e5e7eb;
        }
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin: 0 5px;
        }
        .btn-primary {
            background-color: #3b82f6;
            color: white;
        }
        .btn-primary:hover {
            background-color: #2563eb;
            transform: translateY(-1px);
        }
        .btn-secondary {
            background-color: #6b7280;
            color: white;
        }
        .btn-secondary:hover {
            background-color: #4b5563;
        }
        .btn-warning {
            background-color: #f59e0b;
            color: white;
        }
        .btn-warning:hover {
            background-color: #d97706;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
        }
        .alert-success {
            background-color: #d1fae5;
            border: 1px solid #10b981;
            color: #065f46;
        }
        .timeline {
            grid-column: 1 / -1;
            margin-top: 20px;
        }
        .timeline-title {
            font-size: 18px;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 15px;
        }
        .timeline-item {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
            padding: 10px;
            background: white;
            border-radius: 6px;
            border-left: 4px solid #3b82f6;
        }
        @media (max-width: 768px) {
            .info-grid {
                grid-template-columns: 1fr;
                gap: 20px;
                padding: 20px;
            }
            .container {
                padding: 0 10px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🗑️ Gestion des Déchets</h1>
    </div>

    <div class="container">
        <a href="{{ route('waste-reports.index') }}" class="back-link">← Retour à mes signalements</a>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="main-card">
            <div class="card-header">
                <h1 class="card-title">📍 {{ $wasteReport->title ?? 'Signalement #' . $wasteReport->id }}</h1>
                <p class="card-subtitle">
                    Signalé par {{ $wasteReport->user->name ?? 'Utilisateur' }} le {{ $wasteReport->created_at->format('d/m/Y à H:i') }}
                </p>
                <div class="status-badge status-{{ $wasteReport->status }}">
                    @switch($wasteReport->status)
                        @case('pending')
                            ⏳ En attente de collecte
                            @break
                        @case('assigned')
                            👤 Assigné à un collecteur
                            @break
                        @case('collected')
                            ✅ Collecté avec succès
                            @break
                        @case('cancelled')
                            ❌ Annulé
                            @break
                        @default
                            📋 {{ ucfirst($wasteReport->status) }}
                    @endswitch
                </div>
            </div>

            <div class="info-grid">
                <!-- Informations sur l'emplacement -->
                <div class="info-section">
                    <h3 class="info-title">📍 Localisation</h3>
                    <div class="info-item">
                        <div class="info-label">Adresse</div>
                        <div class="info-value">{{ $wasteReport->address ?? 'Non spécifiée' }}</div>
                    </div>
                    @if($wasteReport->latitude && $wasteReport->longitude)
                        <div class="info-item">
                            <div class="info-label">Coordonnées GPS</div>
                            <div class="info-value">
                                {{ number_format($wasteReport->latitude, 6) }}, {{ number_format($wasteReport->longitude, 6) }}
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Informations sur les déchets -->
                <div class="info-section">
                    <h3 class="info-title">🗑️ Détails des Déchets</h3>
                    <div class="info-item">
                        <div class="info-label">Quantité estimée</div>
                        <div class="info-value">{{ $wasteReport->quantity }} sac(s) de déchets</div>
                    </div>
                    @if($wasteReport->waste_type)
                        <div class="info-item">
                            <div class="info-label">Type de déchets</div>
                            <div class="info-value">{{ ucfirst($wasteReport->waste_type) }}</div>
                        </div>
                    @endif
                    @if($wasteReport->description)
                        <div class="info-item">
                            <div class="info-label">Description</div>
                            <div class="info-value">{{ $wasteReport->description }}</div>
                        </div>
                    @endif
                </div>

                <!-- Photo si disponible -->
                @if($wasteReport->photo)
                    <div class="photo-section">
                        <h3 class="info-title">📷 Photo du Signalement</h3>
                        <div class="photo-container">
                            <img src="{{ Storage::url($wasteReport->photo) }}" alt="Photo du signalement" loading="lazy">
                        </div>
                    </div>
                @else
                    <div class="photo-section">
                        <h3 class="info-title">📷 Photo</h3>
                        <div class="no-photo">
                            📷 Aucune photo fournie pour ce signalement
                        </div>
                    </div>
                @endif

                <!-- Chronologie -->
                @if($wasteReport->status !== 'pending')
                    <div class="timeline">
                        <h3 class="timeline-title">📅 Historique</h3>
                        <div class="timeline-item">
                            <strong>📝 Signalement créé</strong> - {{ $wasteReport->created_at->format('d/m/Y à H:i') }}
                        </div>
                        @if($wasteReport->status === 'assigned' || $wasteReport->status === 'collected')
                            <div class="timeline-item">
                                <strong>👤 Assigné pour collecte</strong> - 
                                {{ $wasteReport->updated_at->format('d/m/Y à H:i') }}
                            </div>
                        @endif
                        @if($wasteReport->status === 'collected')
                            <div class="timeline-item">
                                <strong>✅ Collecte terminée</strong> - 
                                {{ $wasteReport->collected_at ? $wasteReport->collected_at->format('d/m/Y à H:i') : 'Date non spécifiée' }}
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            <div class="actions">
                <a href="{{ route('waste-reports.index') }}" class="btn btn-secondary">← Retour à la liste</a>
                @if($wasteReport->user_id === Auth::id() && $wasteReport->status === 'pending')
                    <a href="{{ route('waste-reports.edit', $wasteReport) }}" class="btn btn-warning">✏️ Modifier</a>
                @endif
                @if(Auth::user()->hasRole('admin'))
                    <a href="{{ route('collections.create') }}?report={{ $wasteReport->id }}" class="btn btn-primary">👤 Assigner Collecteur</a>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
