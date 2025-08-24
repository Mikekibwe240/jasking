@extends('layouts.modern')

@section('title', 'Détail Collecte - EcoManage')
@section('page-title', 'Détail de la Collecte')

@section('content')
<div class="page-header" style="display:flex;align-items:center;justify-content:space-between;gap:1rem;">
    <div>
        <h2 class="page-title" style="margin:0;">🚛 Collecte #{{ $collection->id }}</h2>
        <p class="page-subtitle" style="margin:4px 0 0 0; color:#9aa7b8;">Suivi et informations détaillées de la collecte</p>
    </div>
    <div style="text-align:right;">
        <a href="{{ route('collections.index') }}" class="btn btn-secondary" style="margin-right:0.5rem;">← Retour</a>
        @if($collection->status === 'assigned')
            <form action="{{ route('collections.updateStatus', $collection) }}" method="POST" style="display:inline;">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="in_progress" />
                <button type="submit" class="btn btn-warning">Démarrer</button>
            </form>
        @endif
        @if($collection->status === 'in_progress')
            <form action="{{ route('collections.updateStatus', $collection) }}" method="POST" style="display:inline;">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="completed" />
                <button type="submit" class="btn btn-success">Terminer</button>
            </form>
        @endif
    </div>
</div>

<style>
    .detail-grid { display:grid; grid-template-columns: 1fr 380px; gap:1.25rem; max-width:1200px; margin-top:0.75rem; }
    @media (max-width:1000px){ .detail-grid { grid-template-columns: 1fr; } }
    .panel { background: linear-gradient(180deg,#071123,#071726); border:1px solid rgba(255,255,255,0.03); padding:1.25rem; border-radius:14px; color:#e6eef6; box-shadow: 0 6px 18px rgba(2,6,23,0.5); }
    .panel + .panel { margin-top:0.75rem; }
    .panel h4 { margin:0 0 0.5rem 0; font-size:1.05rem; }
    .meta { color:#9aa7b8; font-size:0.95rem; }
    .map-embed { width:100%; height:320px; border-radius:10px; border:1px solid rgba(255,255,255,0.04); overflow:hidden; }
    .action-bar { display:flex; gap:0.5rem; justify-content:flex-end; margin-bottom:1rem; }
    .muted { color:#94a3b8; }
    .label-small { font-size:0.85rem; color:#9aa7b8; }
</style>

<!-- Actions are shown in the header; duplicate block removed -->

<div class="detail-grid">
    <div>
        <div class="panel mb-4">
            <h4>📋 Infos Collecte</h4>
            <div style="display:flex;gap:1.25rem;align-items:center;justify-content:space-between;">
                <div>
                    <div style="font-weight:800; font-size:1.25rem;">Statut
                        <div style="display:inline-block; margin-left:0.6rem;"> <span class="status-badge status-{{ $collection->status }}">{{ ucfirst(str_replace('_', ' ', $collection->status)) }}</span></div>
                    </div>
                    <div class="meta">Créée : {{ $collection->created_at->format('d/m/Y H:i') }}</div>
                </div>
                <div class="meta" style="text-align:right;">
                    @if($collection->scheduled_date)
                        <div>Programmée : {{ $collection->scheduled_date->format('d/m/Y H:i') }}</div>
                    @else
                        <div class="muted">Non programmée</div>
                    @endif
                    @if($collection->collected_quantity)
                        <div>Collecté : {{ $collection->collected_quantity }} kg</div>
                    @endif
                </div>
            </div>

            @if($collection->notes)
                <hr style="border-color: rgba(255,255,255,0.04); margin:0.75rem 0;" />
                <div style="white-space:pre-wrap;">{{ $collection->notes }}</div>
            @endif
        </div>

        <div class="panel mb-4">
            <h4>🗂️ Signalement associé</h4>
            @if($collection->wasteReport)
                <div style="font-weight:800; font-size:1rem;">{{ $collection->wasteReport->title ?? Str::limit($collection->wasteReport->address, 60) }}</div>
                <div class="meta">Par {{ $collection->wasteReport->user->name ?? '-' }} · {{ $collection->wasteReport->quantity ?? '-' }} sac(s)</div>
                <div style="margin-top:0.6rem;">Type : <strong>{{ $collection->wasteReport->waste_type ?? '-' }}</strong></div>
                @if($collection->wasteReport->description)
                    <div style="margin-top:0.6rem; color:#cbd5e1;">{{ Str::limit($collection->wasteReport->description, 600) }}</div>
                @endif
            @else
                <div class="muted">Aucun signalement associé à cette collecte.</div>
            @endif
        </div>

        <div class="panel">
            <h4>� Chronologie</h4>
            <ul style="margin:0; padding-left:1rem;">
                <li>✅ <strong>Créée :</strong> {{ $collection->created_at->format('d/m/Y H:i') }}</li>
                @if($collection->assigned_at)
                    <li>📦 <strong>Assignée :</strong> {{ $collection->assigned_at->format('d/m/Y H:i') }}</li>
                @endif
                @if($collection->accepted_at)
                    <li>👍 <strong>Acceptée :</strong> {{ $collection->accepted_at->format('d/m/Y H:i') }}</li>
                @endif
                @if($collection->started_at)
                    <li>🚚 <strong>En cours :</strong> {{ $collection->started_at->format('d/m/Y H:i') }}</li>
                @endif
                @if($collection->completed_at)
                    <li>🏁 <strong>Terminée :</strong> {{ $collection->completed_at->format('d/m/Y H:i') }}</li>
                @endif
            </ul>
        </div>
    </div>

    <div>
        <div class="panel mb-4">
            <h4>👤 Collecteur</h4>
            <div style="font-weight:800; font-size:1rem;">{{ $collection->collector->name ?? '-' }}</div>
            <div class="meta">{{ $collection->collector->email ?? '-' }}</div>
            @if($collection->collector && $collection->collector->phone)
                <div class="meta">Tel: {{ $collection->collector->phone }}</div>
            @endif
            <div style="margin-top:0.6rem;">
                Assignée par : <strong>{{ $collection->assignedBy->name ?? '-' }}</strong>
            </div>
        </div>

        <div class="panel mb-4">
            <h4>📍 Localisation</h4>
            @if($collection->wasteReport && $collection->wasteReport->latitude && $collection->wasteReport->longitude)
                <div class="map-embed">
                    <iframe width="100%" height="100%" frameborder="0" style="border:0"
                        src="https://www.google.com/maps?q={{ $collection->wasteReport->latitude }},{{ $collection->wasteReport->longitude }}&output=embed" allowfullscreen>
                    </iframe>
                </div>
                <div class="meta" style="margin-top:0.6rem;">Adresse : {{ $collection->wasteReport->address ?? '-' }}</div>
            @else
                <div class="muted">Aucune information de localisation disponible.</div>
            @endif
        </div>

        <div class="panel">
            <h4>📎 Actions rapides</h4>
            <div style="display:flex; gap:0.6rem; flex-direction:column;">
                <a href="mailto:{{ $collection->collector->email ?? '' }}" class="btn btn-secondary">✉️ Contacter le collecteur</a>
                <a href="https://www.google.com/maps?q={{ $collection->wasteReport->latitude }},{{ $collection->wasteReport->longitude }}" target="_blank" class="btn btn-primary">🗺️ Ouvrir dans Maps</a>
            </div>
        </div>
    </div>
</div>

@endsection
