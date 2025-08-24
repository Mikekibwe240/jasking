<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Gestion des Déchets</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f5f5f5; }
        .header { background-color: #3b82f6; color: white; padding: 1rem; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .welcome { background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .cards-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .card h3 { margin: 0 0 15px 0; color: #1f2937; }
        .card p { color: #6b7280; margin-bottom: 15px; }
        .btn { padding: 10px 20px; background-color: #3b82f6; color: white; text-decoration: none; border-radius: 5px; display: inline-block; margin-right: 10px; margin-bottom: 10px; }
        .btn:hover { background-color: #2563eb; }
        .btn-success { background-color: #10b981; }
        .btn-success:hover { background-color: #059669; }
        .btn-warning { background-color: #f59e0b; }
        .btn-warning:hover { background-color: #d97706; }
        .btn-danger { background-color: #ef4444; }
        .btn-danger:hover { background-color: #dc2626; }
        .stats { display: flex; justify-content: space-between; margin-bottom: 20px; }
        .stat { text-align: center; }
        .stat-number { font-size: 2rem; font-weight: bold; color: #3b82f6; }
        .stat-label { color: #6b7280; }
        .logout { float: right; background-color: #ef4444; }
        .logout:hover { background-color: #dc2626; }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h1 style="margin: 0; display: inline-block;">🗑️ Gestion des Déchets</h1>
            <form method="POST" action="{{ route('logout') }}" style="display: inline-block;">
                @csrf
                <button type="submit" class="btn logout">Déconnexion</button>
            </form>
        </div>
    </div>

    <div class="container">
        <div class="welcome">
            <h2>Bienvenue, {{ Auth::user()->name }} !</h2>
            
            @if($dashboardData['userRole'] === 'admin')
                <p>Voici votre tableau de bord administrateur pour la gestion des déchets.</p>
                <div class="stats">
                    <div class="stat">
                        <div class="stat-number">{{ $dashboardData['stats']['total_users'] ?? 0 }}</div>
                        <div class="stat-label">Utilisateurs</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number">{{ $dashboardData['stats']['total_reports'] ?? 0 }}</div>
                        <div class="stat-label">Signalements</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number">{{ $dashboardData['stats']['total_collections'] ?? 0 }}</div>
                        <div class="stat-label">Collections</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number">{{ $dashboardData['stats']['pending_reports'] ?? 0 }}</div>
                        <div class="stat-label">En attente</div>
                    </div>
                </div>
            @elseif($dashboardData['userRole'] === 'collector')
                <p>Voici votre espace collecteur pour gérer vos missions de collecte.</p>
            @else
                <p>Voici votre espace personnel pour signaler et suivre vos déchets.</p>
            @endif
        </div>

        <div class="cards-grid">
            @if($dashboardData['userRole'] === 'admin')
                <!-- Card Administration pour les admins -->
                <div class="card">
                    <h3>⚙️ Administration</h3>
                    <p>Gérez les collections et assignez les collecteurs.</p>
                    <a href="{{ route('collections.index') }}" class="btn">Toutes les Collections</a>
                    <a href="{{ route('collections.create') }}" class="btn btn-warning">Assigner Collection</a>
                </div>
                
                <!-- Card Utilisateurs pour les admins -->
                <div class="card">
                    <h3>👥 Gestion Utilisateurs</h3>
                    <p>Gérez les comptes utilisateurs et leurs rôles.</p>
                    <a href="#" class="btn">Gérer Utilisateurs</a>
                </div>
            @elseif($dashboardData['userRole'] === 'collector')
                <!-- Card Collections pour les collecteurs -->
                <div class="card">
                    <h3>🚛 Mes Collections</h3>
                    <p>Gérez vos collectes assignées et mettez à jour leur statut.</p>
                    <a href="{{ route('collections.index') }}?collector={{ Auth::id() }}" class="btn">Mes Collections</a>
                </div>
                
                <!-- Card Urgences pour les collecteurs -->
                <div class="card">
                    <h3>🚨 Collections Urgentes</h3>
                    <p>Collections qui nécessitent une attention immédiate.</p>
                    <a href="{{ route('collections.index') }}?urgent=1&collector={{ Auth::id() }}" class="btn btn-danger">Voir Urgences</a>
                </div>
            @else
                <!-- Card Signalement pour les utilisateurs -->
                <div class="card">
                    <h3>📋 Signaler des Déchets</h3>
                    <p>Signalez des déchets abandonnés dans votre quartier.</p>
                    <a href="{{ route('waste-reports.create') }}" class="btn">Nouveau Signalement</a>
                    <a href="{{ route('waste-reports.index') }}" class="btn btn-success">Mes Signalements</a>
                </div>
                
                <!-- Card Historique pour les utilisateurs -->
                <div class="card">
                    <h3>📊 Mon Historique</h3>
                    <p>Consultez l'historique de vos signalements et collections.</p>
                    <a href="{{ route('waste-reports.index') }}" class="btn">Voir Historique</a>
                </div>
            @endif

            <!-- Card Messages pour tous -->
            <div class="card">
                <h3>💬 Messages</h3>
                <p>Communiquez avec l'équipe et les autres utilisateurs.</p>
                <a href="{{ route('messages.index') }}" class="btn">Voir Messages</a>
                <a href="{{ route('messages.create') }}" class="btn btn-success">Nouveau Message</a>
            </div>

            <!-- Card Profil pour tous -->
            <div class="card">
                <h3>👤 Mon Profil</h3>
                <p>Modifiez vos informations personnelles et paramètres.</p>
                <a href="{{ route('profile.edit') }}" class="btn">Modifier Profil</a>
            </div>
        </div>

        <!-- Activité récente -->
        <div class="card" style="margin-top: 20px;">
            <h3>📊 Activité Récente</h3>
            @if(isset($dashboardData['recent_activity']) && count($dashboardData['recent_activity']) > 0)
                <ul>
                    @foreach($dashboardData['recent_activity'] as $activity)
                        <li>{{ $activity }}</li>
                    @endforeach
                </ul>
            @else
                <p>Aucune activité récente.</p>
            @endif
        </div>
    </div>
</body>
</html>
