@extends('layouts.modern')

@section('title', 'Détails du Signalement - EcoManage')
@section('page-title', 'Détails du Signalement')

@section('content')
<div class="page-header">
    <h2 class="page-title">🗂️ Signalement #{{ $wasteReport->id }}</h2>
    <p class="page-subtitle">Détails complets du signalement de déchets</p>
</div>

{{-- Flash messages --}}
@if(session('success'))
    <div class="alert alert-success" id="flash-success">✅ {{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-error" id="flash-error">⚠️ {{ session('error') }}</div>
@endif

<!-- Actions -->
<div class="mb-6">
    <a href="{{ route('waste-reports.index') }}" class="btn btn-secondary">
        ↩️ Retour à la Liste
    </a>
    
    @can('update', $wasteReport)
        <a href="{{ route('waste-reports.edit', $wasteReport) }}" class="btn btn-primary">
            ✏️ Modifier
        </a>
    @endcan
    
    @role('admin')
        @if(!$wasteReport->collection)
            <a href="{{ route('collections.create') }}?waste_report_id={{ $wasteReport->id }}" class="btn btn-success">
                🚛 Assigner une Collecte
            </a>
        @endif
    @endrole
</div>

<!-- Informations Principales -->
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1.5rem;">
        <h3 class="card-title">📋 Informations du Signalement</h3>
        <span class="status-badge status-{{ $wasteReport->status }}">
            {{ ucfirst(str_replace('_', ' ', $wasteReport->status)) }}
        </span>
    </div>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
        <!-- Détails du Signalement -->
        <div>
            <h4 style="color: #e2e8f0; margin-bottom: 1rem; font-size: 1.1rem;">🗑️ Détails des Déchets</h4>
            
            <div style="background: #1e293b; border: 1px solid #334155; border-radius: 0.5rem; padding: 1.5rem;">
                <div style="margin-bottom: 1rem;">
                    <label style="color: #94a3b8; font-size: 0.875rem; display: block; margin-bottom: 0.25rem;">Type de Déchets</label>
                    <p style="color: #e2e8f0; margin: 0; font-weight: 500;">{{ $wasteReport->waste_type }}</p>
                </div>
                
                <div style="margin-bottom: 1rem;">
                    <label style="color: #94a3b8; font-size: 0.875rem; display: block; margin-bottom: 0.25rem;">Quantité Estimée</label>
                    <p style="color: #e2e8f0; margin: 0; font-weight: 500;">{{ $wasteReport->quantity }} kg</p>
                </div>
                
                @if($wasteReport->description)
                <div style="margin-bottom: 1rem;">
                    <label style="color: #94a3b8; font-size: 0.875rem; display: block; margin-bottom: 0.25rem;">Description</label>
                    <p style="color: #e2e8f0; margin: 0; line-height: 1.6;">{{ $wasteReport->description }}</p>
                </div>
                @endif
                
                <div style="margin-bottom: 1rem;">
                    <label style="color: #94a3b8; font-size: 0.875rem; display: block; margin-bottom: 0.25rem;">Date de Signalement</label>
                    <p style="color: #e2e8f0; margin: 0; font-weight: 500;">{{ $wasteReport->created_at->format('d/m/Y à H:i') }}</p>
                </div>
                
                @if($wasteReport->urgency)
                <div>
                    <label style="color: #94a3b8; font-size: 0.875rem; display: block; margin-bottom: 0.25rem;">Niveau d'Urgence</label>
                    <span class="status-badge status-{{ $wasteReport->urgency }}">
                        {{ ucfirst($wasteReport->urgency) }}
                    </span>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Informations sur l'Utilisateur -->
        <div>
            <h4 style="color: #e2e8f0; margin-bottom: 1rem; font-size: 1.1rem;">👤 Signalé par</h4>
            
            <div style="background: #1e293b; border: 1px solid #334155; border-radius: 0.5rem; padding: 1.5rem;">
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                    <div style="width: 48px; height: 48px; background: linear-gradient(135deg, #3b82f6, #1d4ed8); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 1.2rem;">
                        {{ strtoupper(substr($wasteReport->user->name, 0, 1)) }}
                    </div>
                    <div>
                        <h5 style="color: #e2e8f0; margin: 0 0 0.25rem 0;">{{ $wasteReport->user->name }}</h5>
                        <p style="color: #94a3b8; margin: 0; font-size: 0.875rem;">{{ $wasteReport->user->email }}</p>
                    </div>
                </div>
                
                @if($wasteReport->user->phone)
                <div style="margin-bottom: 1rem;">
                    <label style="color: #94a3b8; font-size: 0.875rem; display: block; margin-bottom: 0.25rem;">Téléphone</label>
                    <p style="color: #e2e8f0; margin: 0;">{{ $wasteReport->user->phone }}</p>
                </div>
                @endif
                
                @role('admin|collector')
                <a href="{{ route('messages.create') }}?reply_to={{ $wasteReport->user->id }}&subject=Signalement #{{ $wasteReport->id }}" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">
                    💬 Contacter
                </a>
                @endrole
            </div>
        </div>
    </div>
</div>

<!-- Localisation -->
<div class="card">
    <h3 class="card-title">📍 Localisation</h3>

    <style>
        .wr-panel { background: linear-gradient(180deg,#071123,#071726); border:1px solid rgba(255,255,255,0.03); padding:1.15rem; border-radius:10px; color:#e6eef6; }
        .wr-map { width:100%; height:280px; border-radius:8px; border:1px solid rgba(255,255,255,0.04); overflow:hidden; }
        .wr-meta { color:#9aa7b8; font-size:0.95rem; }
        .wr-actions { margin-top:0.8rem; display:flex; gap:0.6rem; }
    </style>

    <div class="wr-panel">
        @if($wasteReport->address)
            <div style="margin-bottom:0.8rem;">
                <div class="label-small">Adresse</div>
                <div style="font-weight:700; color:#e6eef6;">{{ $wasteReport->address }}</div>
            </div>
        @endif

        @if($wasteReport->latitude && $wasteReport->longitude)
            <div style="margin-bottom:0.6rem;">
                <div class="label-small">Coordonnées GPS</div>
                <div class="wr-meta">Lat: {{ $wasteReport->latitude }}, Lng: {{ $wasteReport->longitude }}</div>
            </div>

            <div class="wr-map">
                <iframe width="100%" height="100%" frameborder="0" style="border:0"
                    src="https://www.google.com/maps?q={{ $wasteReport->latitude }},{{ $wasteReport->longitude }}&output=embed" allowfullscreen>
                </iframe>
            </div>

            <div class="wr-actions">
                <a href="https://www.google.com/maps?q={{ $wasteReport->latitude }},{{ $wasteReport->longitude }}" target="_blank" class="btn btn-success">🗺️ Google Maps</a>
                <a href="https://maps.apple.com/?q={{ $wasteReport->latitude }},{{ $wasteReport->longitude }}" target="_blank" class="btn btn-primary">🍎 Apple Maps</a>
            </div>
        @else
            <div class="wr-meta">Aucune information de localisation disponible.</div>
        @endif
    </div>
</div>

<!-- Collecte Associée -->
@if($wasteReport->collection)
<div class="card">
    <h3 class="card-title">🚛 Collecte Associée</h3>
    
    <div style="background: #1e293b; border: 1px solid #334155; border-radius: 0.5rem; padding: 1.5rem;">
        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
            <div>
                <h4 style="color: #e2e8f0; margin: 0 0 0.5rem 0;">Collecte #{{ $wasteReport->collection->id }}</h4>
                <p style="color: #94a3b8; margin: 0; font-size: 0.875rem;">
                    Assignée à: {{ $wasteReport->collection->collector->name }}
                </p>
            </div>
            <span class="status-badge status-{{ $wasteReport->collection->status }}">
                {{ ucfirst(str_replace('_', ' ', $wasteReport->collection->status)) }}
            </span>
        </div>
        
        @if($wasteReport->collection->scheduled_date)
        <div style="margin-bottom: 1rem;">
            <label style="color: #94a3b8; font-size: 0.875rem; display: block; margin-bottom: 0.25rem;">Date Programmée</label>
            <p style="color: #e2e8f0; margin: 0;">{{ $wasteReport->collection->scheduled_date->format('d/m/Y à H:i') }}</p>
        </div>
        @endif
        
        @if($wasteReport->collection->notes)
        <div style="margin-bottom: 1rem;">
            <label style="color: #94a3b8; font-size: 0.875rem; display: block; margin-bottom: 0.25rem;">Notes</label>
            <p style="color: #e2e8f0; margin: 0; line-height: 1.6;">{{ $wasteReport->collection->notes }}</p>
        </div>
        @endif
        
        <a href="{{ route('collections.show', $wasteReport->collection) }}" class="btn btn-primary">
            👀 Voir Détails de la Collecte
        </a>
    </div>
</div>
@endif

<!-- Historique -->
<div class="card">
    <h3 class="card-title">📊 Historique du Signalement</h3>
    
    <div style="display: flex; flex-direction: column; gap: 1rem;">
        <div style="background: #1e293b; border: 1px solid #334155; border-radius: 0.5rem; padding: 1rem; border-left: 4px solid #10b981;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <span style="color: #e2e8f0; font-weight: 500;">✅ Signalement créé</span>
                <span style="color: #94a3b8; font-size: 0.875rem;">{{ $wasteReport->created_at->format('d/m/Y H:i') }}</span>
            </div>
        </div>
        
        @if($wasteReport->collection)
        <div style="background: #1e293b; border: 1px solid #334155; border-radius: 0.5rem; padding: 1rem; border-left: 4px solid #3b82f6;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <span style="color: #e2e8f0; font-weight: 500;">🚛 Collecte assignée</span>
                <span style="color: #94a3b8; font-size: 0.875rem;">{{ $wasteReport->collection->created_at->format('d/m/Y H:i') }}</span>
            </div>
        </div>
        @endif
        
        @if($wasteReport->updated_at != $wasteReport->created_at)
        <div style="background: #1e293b; border: 1px solid #334155; border-radius: 0.5rem; padding: 1rem; border-left: 4px solid #f59e0b;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <span style="color: #e2e8f0; font-weight: 500;">✏️ Dernière modification</span>
                <span style="color: #94a3b8; font-size: 0.875rem;">{{ $wasteReport->updated_at->format('d/m/Y H:i') }}</span>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
