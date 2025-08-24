<!DOCTYPE html>
<html>
<head>
    <title>Mes Signalements - Gestion des Déchets</title>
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
            max-width: 1200px; 
            margin: 20px auto; 
            padding: 0 20px;
        }
        .page-header {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .page-title {
            font-size: 28px;
            font-weight: bold;
            color: #1f2937;
            margin: 0;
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
        .btn-success { 
            background-color: #10b981; 
            color: white; 
        }
        .btn-danger { 
            background-color: #ef4444; 
            color: white; 
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            text-align: center;
        }
        .stat-number {
            font-size: 36px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .stat-label {
            color: #6b7280;
            font-size: 14px;
        }
        .stat-pending { color: #f59e0b; }
        .stat-assigned { color: #3b82f6; }
        .stat-collected { color: #10b981; }
        .stat-total { color: #1f2937; }
        
        .reports-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .reports-header {
            background: #f8fafc;
            padding: 20px;
            border-bottom: 1px solid #e5e7eb;
        }
        .reports-title {
            font-size: 20px;
            font-weight: bold;
            color: #1f2937;
            margin: 0;
        }
        .reports-grid {
            display: grid;
            gap: 1px;
            background: #e5e7eb;
        }
        .report-item {
            background: white;
            padding: 20px;
            display: grid;
            grid-template-columns: 1fr auto auto;
            gap: 20px;
            align-items: center;
        }
        .report-info h3 {
            margin: 0 0 5px 0;
            color: #1f2937;
            font-size: 16px;
            font-weight: 600;
        }
        .report-meta {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 5px;
        }
        .report-address {
            color: #374151;
            font-size: 14px;
        }
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-pending {
            background-color: #fef3c7;
            color: #92400e;
        }
        .status-assigned {
            background-color: #dbeafe;
            color: #1e40af;
        }
        .status-collected {
            background-color: #d1fae5;
            color: #065f46;
        }
        .status-cancelled {
            background-color: #fee2e2;
            color: #dc2626;
        }
        .report-actions {
            display: flex;
            gap: 10px;
        }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6b7280;
        }
        .empty-state-icon {
            font-size: 48px;
            margin-bottom: 16px;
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
    </style>
</head>
<body>
    <div class="header">
        <h1>🗑️ Gestion des Déchets</h1>
    </div>

    <div class="container">
        <a href="{{ route('dashboard') }}" class="back-link">← Retour au tableau de bord</a>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="page-header">
            <h1 class="page-title">📋 Mes Signalements</h1>
            <a href="{{ route('waste-reports.create') }}" class="btn btn-primary">+ Nouveau Signalement</a>
        </div>

        <!-- Statistiques -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number stat-total">{{ $reports->total() }}</div>
                <div class="stat-label">Total signalements</div>
            </div>
            <div class="stat-card">
                <div class="stat-number stat-pending">{{ $reports->where('status', 'pending')->count() }}</div>
                <div class="stat-label">En attente</div>
            </div>
            <div class="stat-card">
                <div class="stat-number stat-assigned">{{ $reports->where('status', 'assigned')->count() }}</div>
                <div class="stat-label">Assignés</div>
            </div>
            <div class="stat-card">
                <div class="stat-number stat-collected">{{ $reports->where('status', 'collected')->count() }}</div>
                <div class="stat-label">Collectés</div>
            </div>
        </div>

        <!-- Liste des signalements -->
        <div class="reports-card">
            <div class="reports-header">
                <h2 class="reports-title">Historique des signalements</h2>
            </div>
            
            @if($reports->count() > 0)
                <div class="reports-grid">
                    @foreach($reports as $report)
                        <div class="report-item">
                            <div class="report-info">
                                <h3>{{ $report->title ?? 'Signalement #' . $report->id }}</h3>
                                <div class="report-meta">
                                    📅 {{ $report->created_at->format('d/m/Y à H:i') }} • 
                                    📦 {{ $report->quantity }} sac(s)
                                    @if($report->waste_type)
                                        • 🗂️ {{ ucfirst($report->waste_type) }}
                                    @endif
                                </div>
                                <div class="report-address">📍 {{ $report->address }}</div>
                            </div>
                            
                            <div>
                                <span class="status-badge status-{{ $report->status }}">
                                    @switch($report->status)
                                        @case('pending')
                                            En attente
                                            @break
                                        @case('assigned')
                                            Assigné
                                            @break
                                        @case('collected')
                                            Collecté
                                            @break
                                        @case('cancelled')
                                            Annulé
                                            @break
                                        @default
                                            {{ $report->status }}
                                    @endswitch
                                </span>
                            </div>
                            
                            <div class="report-actions">
                                <a href="{{ route('waste-reports.show', $report) }}" class="btn btn-secondary" style="font-size: 12px; padding: 6px 12px;">Voir</a>
                                @if($report->status === 'pending')
                                    <a href="{{ route('waste-reports.edit', $report) }}" class="btn btn-primary" style="font-size: 12px; padding: 6px 12px;">Modifier</a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <!-- Pagination -->
                @if($reports->hasPages())
                    <div style="padding: 20px; text-align: center; background: #f8fafc;">
                        {{ $reports->links() }}
                    </div>
                @endif
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">📭</div>
                    <h3>Aucun signalement</h3>
                    <p>Vous n'avez pas encore créé de signalement.</p>
                    <a href="{{ route('waste-reports.create') }}" class="btn btn-primary">Créer mon premier signalement</a>
                </div>
            @endif
        </div>
    </div>
</body>
</html>
