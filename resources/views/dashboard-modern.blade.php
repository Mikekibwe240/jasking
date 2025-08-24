@extends('layouts.modern')

@section('title', 'Dashboard - EcoManage')
@section('page-title', 'Dashboard')

@section('content')
<!-- Welcome Section -->
<div class="page-header">
    <h2 class="page-title">
        @if($dashboardData['userRole'] === 'admin')
            Tableau de bord Administrateur
        @elseif($dashboardData['userRole'] === 'collector')
            Espace Collecteur
        @else
            Espace Personnel
        @endif
    </h2>
    <p class="page-subtitle">
        @if($dashboardData['userRole'] === 'admin')
            Gérez efficacement le système de gestion des déchets
        @elseif($dashboardData['userRole'] === 'collector')
            Gérez vos missions de collecte en temps réel
        @else
            Signalez et suivez vos déchets facilement
        @endif
    </p>
</div>

<!-- Stats Grid (Admin only) -->
@if($dashboardData['userRole'] === 'admin')
<div class="grid grid-cols-4">
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <div style="font-size: 2rem; font-weight: 700; color: #e2e8f0; margin-bottom: 0.25rem;">
                    {{ $dashboardData['stats']['total_users'] ?? 0 }}
                </div>
                <div style="color: #94a3b8; font-size: 0.875rem;">Utilisateurs</div>
            </div>
            <div style="width: 48px; height: 48px; border-radius: 0.75rem; background: linear-gradient(135deg, #3b82f6, #1d4ed8); display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">👥</div>
        </div>
    </div>
    
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <div style="font-size: 2rem; font-weight: 700; color: #e2e8f0; margin-bottom: 0.25rem;">
                    {{ $dashboardData['stats']['total_reports'] ?? 0 }}
                </div>
                <div style="color: #94a3b8; font-size: 0.875rem;">Signalements</div>
            </div>
            <div style="width: 48px; height: 48px; border-radius: 0.75rem; background: linear-gradient(135deg, #10b981, #059669); display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">📋</div>
        </div>
    </div>
    
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <div style="font-size: 2rem; font-weight: 700; color: #e2e8f0; margin-bottom: 0.25rem;">
                    {{ $dashboardData['stats']['total_collections'] ?? 0 }}
                </div>
                <div style="color: #94a3b8; font-size: 0.875rem;">Collections</div>
            </div>
            <div style="width: 48px; height: 48px; border-radius: 0.75rem; background: linear-gradient(135deg, #f59e0b, #d97706); display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">🚛</div>
        </div>
    </div>
    
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <div style="font-size: 2rem; font-weight: 700; color: #e2e8f0; margin-bottom: 0.25rem;">
                    {{ $dashboardData['stats']['pending_reports'] ?? 0 }}
                </div>
                <div style="color: #94a3b8; font-size: 0.875rem;">En attente</div>
            </div>
            <div style="width: 48px; height: 48px; border-radius: 0.75rem; background: linear-gradient(135deg, #ef4444, #dc2626); display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">⏳</div>
        </div>
    </div>
</div>
@endif

<!-- Action Cards -->
<div class="grid @if($dashboardData['userRole'] === 'admin') grid-cols-3 @else grid-cols-2 @endif">
    @if($dashboardData['userRole'] === 'admin')
        <!-- Admin Cards -->
        <div class="card">
            <h3 class="card-title">
                <span>📊</span>
                Tous les Signalements
            </h3>
            <p style="color: #94a3b8; margin-bottom: 1.5rem; line-height: 1.5;">Consultez et gérez tous les signalements de déchets du système.</p>
            <div>
                <a href="/admin/waste-reports" class="btn btn-primary">Voir Tous les Signalements</a>
                <a href="{{ route('collections.create') }}" class="btn btn-warning">Assigner Collection</a>
            </div>
        </div>
        
        <div class="card">
            <h3 class="card-title">
                <span>⚙️</span>
                Administration
            </h3>
            <p style="color: #94a3b8; margin-bottom: 1.5rem; line-height: 1.5;">Gérez les collections et assignez les collecteurs efficacement.</p>
            <div>
                <a href="{{ route('collections.index') }}" class="btn btn-primary">Toutes les Collections</a>
                <a href="{{ route('collections.create') }}" class="btn btn-warning">Assigner Collection</a>
            </div>
        </div>
        
        <div class="card">
            <h3 class="card-title">
                <span>👥</span>
                Gestion Utilisateurs
            </h3>
            <p style="color: #94a3b8; margin-bottom: 1.5rem; line-height: 1.5;">Gérez les comptes utilisateurs et leurs rôles dans le système.</p>
            <div>
                <a href="/users" class="btn btn-primary">Gérer Utilisateurs</a>
            </div>
        </div>

    @elseif($dashboardData['userRole'] === 'collector')
        <!-- Collector Cards -->
        <div class="card">
            <h3 class="card-title">
                <span>📊</span>
                Tous les Signalements
            </h3>
            <p style="color: #94a3b8; margin-bottom: 1.5rem; line-height: 1.5;">Consultez tous les signalements pour planifier vos collectes.</p>
            <div>
                <a href="/admin/waste-reports" class="btn btn-primary">Voir Tous les Signalements</a>
            </div>
        </div>
        
        <div class="card">
            <h3 class="card-title">
                <span>🚛</span>
                Mes Collections
            </h3>
            <p style="color: #94a3b8; margin-bottom: 1.5rem; line-height: 1.5;">Gérez vos collectes assignées et mettez à jour leur statut.</p>
            <div>
                <a href="{{ route('collections.index') }}?collector={{ Auth::id() }}" class="btn btn-primary">Mes Collections</a>
            </div>
        </div>
        
        <div class="card">
            <h3 class="card-title">
                <span>🚨</span>
                Collections Urgentes
            </h3>
            <p style="color: #94a3b8; margin-bottom: 1.5rem; line-height: 1.5;">Collections qui nécessitent une attention immédiate.</p>
            <div>
                <a href="{{ route('collections.index') }}?urgent=1&collector={{ Auth::id() }}" class="btn btn-danger">Voir Urgences</a>
            </div>
        </div>

    @else
        <!-- User Cards -->
        <div class="card">
            <h3 class="card-title">
                <span>📋</span>
                Signaler des Déchets
            </h3>
            <p style="color: #94a3b8; margin-bottom: 1.5rem; line-height: 1.5;">Signalez des déchets abandonnés dans votre quartier facilement.</p>
            <div>
                <a href="{{ route('waste-reports.create') }}" class="btn btn-primary">Nouveau Signalement</a>
                <a href="{{ route('waste-reports.index') }}" class="btn btn-success">Mes Signalements</a>
            </div>
        </div>
        
        <div class="card">
            <h3 class="card-title">
                <span>📊</span>
                Mon Historique
            </h3>
            <p style="color: #94a3b8; margin-bottom: 1.5rem; line-height: 1.5;">Consultez l'historique de vos signalements et collections.</p>
            <div>
                <a href="{{ route('waste-reports.index') }}" class="btn btn-primary">Voir Historique</a>
            </div>
        </div>
    @endif

    <!-- Common Cards -->
    <div class="card">
        <h3 class="card-title">
            <span>💬</span>
            Messages
        </h3>
        <p style="color: #94a3b8; margin-bottom: 1.5rem; line-height: 1.5;">Communiquez avec l'équipe et les autres utilisateurs du système.</p>
        <div>
            <a href="{{ route('messages.index') }}" class="btn btn-primary">Voir Messages</a>
            <a href="{{ route('messages.create') }}" class="btn btn-success">Nouveau Message</a>
        </div>
    </div>

    <div class="card">
        <h3 class="card-title">
            <span>👤</span>
            Mon Profil
        </h3>
        <p style="color: #94a3b8; margin-bottom: 1.5rem; line-height: 1.5;">Modifiez vos informations personnelles et paramètres du compte.</p>
        <div>
            <a href="{{ route('profile.edit') }}" class="btn btn-primary">Modifier Profil</a>
        </div>
    </div>
</div>

<!-- Activity Section -->
<div class="card">
    <h3 class="card-title">
        <span>📊</span>
        Activité Récente
    </h3>
    @if(isset($dashboardData['recent_activity']) && count($dashboardData['recent_activity']) > 0)
        <ul style="list-style: none;">
            @foreach($dashboardData['recent_activity'] as $activity)
                <li style="padding: 0.75rem 0; border-bottom: 1px solid #334155; color: #94a3b8;">{{ $activity }}</li>
            @endforeach
        </ul>
    @else
        <p style="color: #94a3b8;">Aucune activité récente à afficher.</p>
    @endif
</div>
@endsection
