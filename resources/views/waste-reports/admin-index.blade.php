<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
    <title>Tous les Signalements - EcoManage</title>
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
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #1e293b, #0f172a);
            border: 1px solid #334155;
            border-radius: 1rem;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: #94a3b8;
            font-size: 0.875rem;
            font-weight: 500;
        }
        
        .stat-total { color: #3b82f6; }
        .stat-pending { color: #f59e0b; }
        .stat-assigned { color: #8b5cf6; }
        .stat-collected { color: #10b981; }
        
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
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
            transform: translateY(-1px);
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
        
        .report-item {
            background: rgba(30, 41, 59, 0.5);
            border: 1px solid #334155;
            border-radius: 0.5rem;
            padding: 1.5rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }
        
        .report-item:hover {
            background: rgba(30, 41, 59, 0.8);
            border-color: #3b82f6;
        }
        
        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }
        
        .report-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #e2e8f0;
            margin: 0 0 0.5rem 0;
        }
        
        .report-meta {
            color: #94a3b8;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }
        
        .report-user {
            color: #3b82f6;
            font-weight: 500;
        }
        
        .report-description {
            color: #cbd5e1;
            margin-bottom: 1rem;
            line-height: 1.5;
        }
        
        .report-address {
            color: #94a3b8;
            font-size: 0.875rem;
            margin-bottom: 1rem;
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
        
        .report-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
        }
        
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: #64748b;
        }
        
        .empty-state-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }
        
        .empty-state h3 {
            color: #e2e8f0;
            margin-bottom: 0.5rem;
        }
        
        .empty-state p {
            margin-bottom: 2rem;
        }
        
        .search-filters {
            background: rgba(30, 41, 59, 0.5);
            border: 1px solid #334155;
            border-radius: 0.5rem;
            padding: 1rem;
            margin-bottom: 1.5rem;
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        
        .form-input, .form-select {
            padding: 0.5rem;
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 0.5rem;
            color: #e2e8f0;
            font-size: 0.875rem;
        }
        
        .form-input:focus, .form-select:focus {
            outline: none;
            border-color: #3b82f6;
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
            <a href="/admin/waste-reports" class="nav-item active">
                <span class="nav-icon">📊</span>
                <span>Signalements</span>
            </a>
            <a href="/profile" class="nav-item">
                <span class="nav-icon">👤</span>
                <span>Mon Profil</span>
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h1 class="header-title">📊 Tous les Signalements</h1>
            @if(auth()->user()->hasRole('admin'))
            <a href="/collections/create" class="btn btn-warning">
                ➕ Assigner Collection
            </a>
            @endif
        </div>
        
        <div class="content">
            <!-- Filtres de recherche -->
            <form method="GET" class="search-filters">
                <input type="text" name="search" placeholder="Rechercher..." value="{{ request('search') }}" class="form-input" style="flex: 1;">
                <select name="status" class="form-select">
                    <option value="">Tous les statuts</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>En attente</option>
                    <option value="assigned" {{ request('status') === 'assigned' ? 'selected' : '' }}>Assigné</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Terminé</option>
                </select>
                <button type="submit" class="btn btn-primary" style="padding: 0.5rem 1rem;">🔍 Filtrer</button>
                <a href="/admin/waste-reports" class="btn btn-success" style="padding: 0.5rem 1rem;">🔄 Réinitialiser</a>
            </form>
            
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
                    <div class="stat-number stat-collected">{{ $reports->where('status', 'completed')->count() }}</div>
                    <div class="stat-label">Collectés</div>
                </div>
            </div>
            
            <!-- Liste des signalements -->
            <div class="card">
                <div class="card-title">📋 Tous les signalements par ordre chronologique</div>

                @if($reports->count() > 0)
                    @if(auth()->user()->hasRole('admin'))
                        <form id="bulk-assign-form" method="POST" action="{{ route('collections.bulkAssign') }}">
                            @csrf
                            <div style="display:flex; gap:1rem; align-items:center; margin-bottom:1rem;">
                                <label style="display:flex; align-items:center; gap:0.5rem; color:#cbd5e1;">
                                    <input type="checkbox" id="select-all" />
                                    Tout sélectionner
                                </label>

                                <select name="collector_id" class="form-select" required>
                                    <option value="">Sélectionner un collecteur</option>
                                    @foreach($collectors as $collector)
                                        <option value="{{ $collector->id }}">{{ $collector->name }}</option>
                                    @endforeach
                                </select>

                                <input type="datetime-local" name="scheduled_date" class="form-input" style="max-width:260px;" />

                                <button type="submit" class="btn btn-warning">➕ Assigner la sélection</button>
                            </div>
                    @endif

                    @foreach($reports as $report)
                        <div class="report-item">
                            <div class="report-header">
                                <div style="display:flex; gap:0.75rem; align-items:flex-start;">
                                    @if(auth()->user()->hasRole('admin'))
                                        <input type="checkbox" name="report_ids[]" value="{{ $report->id }}" class="report-checkbox" style="margin-top:6px;" />
                                    @endif
                                    <div>
                                        <h3 class="report-title">{{ $report->title }}</h3>
                                        <div class="report-meta">
                                            👤 <span class="report-user">{{ $report->user->name }}</span>
                                            | 📅 {{ $report->created_at->format('d/m/Y à H:i') }}
                                            | ⚖️ {{ $report->quantity }}
                                        </div>
                                        @if($report->collection && $report->collection->collector)
                                            <div class="report-meta">
                                                🚛 Assigné à: <span class="report-user">{{ $report->collection->collector->name }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <span class="status-badge status-{{ $report->status }}">
                                    @switch($report->status)
                                        @case('pending')
                                            En attente
                                            @break
                                        @case('assigned')
                                            Assigné
                                            @break
                                        @case('completed')
                                            Terminé
                                            @break
                                        @default
                                            {{ ucfirst($report->status) }}
                                    @endswitch
                                </span>
                            </div>

                            @if($report->description)
                                <div class="report-description">
                                    {{ $report->description }}
                                </div>
                            @endif

                            @if($report->address)
                                <div class="report-address">
                                    📍 {{ $report->address }}
                                </div>
                            @endif

                            <div class="report-actions">
                                <a href="/waste-reports/{{ $report->id }}" class="btn btn-primary" style="font-size: 0.875rem; padding: 0.5rem 1rem;">
                                    👁️ Voir Détails
                                </a>
                                @if($report->status === 'pending' && auth()->user()->hasRole('admin'))
                                    <a href="/collections/create?waste_report_id={{ $report->id }}" class="btn btn-warning" style="font-size: 0.875rem; padding: 0.5rem 1rem;">
                                        ➕ Assigner Collection
                                    </a>
                                @endif
                                @if($report->collection)
                                    <a href="/collections/{{ $report->collection->id }}" class="btn btn-success" style="font-size: 0.875rem; padding: 0.5rem 1rem;">
                                        📋 Voir Collection
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach

                    @if(auth()->user()->hasRole('admin'))
                        </form>
                    @endif

                    <!-- Pagination -->
                    @if($reports->hasPages())
                        <div style="margin-top: 2rem; display: flex; justify-content: center;">
                            {{ $reports->links() }}
                        </div>
                    @endif
                @else
                    <div class="empty-state">
                        <div class="empty-state-icon">📭</div>
                        <h3>Aucun signalement trouvé</h3>
                        <p>Aucun signalement ne correspond aux critères de recherche.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
<script>
    (function(){
        const selectAll = document.getElementById('select-all');
        if (selectAll) {
            selectAll.addEventListener('change', function() {
                const checked = this.checked;
                document.querySelectorAll('.report-checkbox').forEach(cb => cb.checked = checked);
            });
        }

        const form = document.getElementById('bulk-assign-form');
        if (form) {
            form.addEventListener('submit', function(e){
                const any = Array.from(document.querySelectorAll('.report-checkbox')).some(cb => cb.checked);
                const collector = form.querySelector('[name="collector_id"]').value;
                if (!any) {
                    e.preventDefault();
                    alert('Veuillez sélectionner au moins un signalement à assigner.');
                    return;
                }
                if (!collector) {
                    e.preventDefault();
                    alert('Veuillez sélectionner un collecteur.');
                    return;
                }
            });
        }
    })();
</script>
</html>
