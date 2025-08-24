@extends('layouts.modern')

@section('title', 'Détail Collecte - EcoManage')
@section('page-title', 'Détail de la Collecte')

@section('content')
<div class="page-header">
    <h2 class="page-title">🚛 Collecte #{{ $collection->id }}</h2>
    <p class="page-subtitle">Suivi et informations détaillées de la collecte</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div class="card">
        <h3 class="card-title">📋 Infos Collecte</h3>
        <ul class="infos-list">
            <li><strong>Statut :</strong> <span class="status-badge status-{{ $collection->status }}">{{ ucfirst(str_replace('_', ' ', $collection->status)) }}</span></li>
            <li><strong>Date création :</strong> {{ $collection->created_at->format('d/m/Y H:i') }}</li>
            @if($collection->scheduled_date)
                <li><strong>Date programmée :</strong> {{ $collection->scheduled_date->format('d/m/Y H:i') }}</li>
            @endif
            @if($collection->notes)
                <li><strong>Notes :</strong> {{ $collection->notes }}</li>
            @endif
            @if($collection->collected_quantity)
                <li><strong>Quantité collectée :</strong> {{ $collection->collected_quantity }} kg</li>
            @endif
        </ul>
    </div>
    <div class="card">
        <h3 class="card-title">👤 Collecteur</h3>
        <ul class="infos-list">
            <li><strong>Assignée par :</strong> {{ $collection->assignedBy->name ?? '-' }}</li>
            <li><strong>Collecteur :</strong> {{ $collection->collector->name ?? '-' }}</li>
            <li><strong>Email :</strong> {{ $collection->collector->email ?? '-' }}</li>
            @if($collection->collector && $collection->collector->phone)
                <li><strong>Téléphone :</strong> {{ $collection->collector->phone }}</li>
            @endif
        </ul>
    </div>
</div>

<div class="card mb-6">
    <h3 class="card-title">🗂️ Signalement associé</h3>
    @if($collection->wasteReport)
        <ul class="infos-list">
            <li><strong>Titre :</strong> {{ $collection->wasteReport->title ?? '-' }}</li>
            <li><strong>Type :</strong> {{ $collection->wasteReport->waste_type ?? '-' }}</li>
            <li><strong>Quantité :</strong> {{ $collection->wasteReport->quantity ?? '-' }} kg</li>
            <li><strong>Urgence :</strong> {{ $collection->wasteReport->urgency ?? '-' }}</li>
            <li><strong>Signalé par :</strong> {{ $collection->wasteReport->user->name ?? '-' }}</li>
            <li><strong>Adresse :</strong> {{ $collection->wasteReport->address ?? '-' }}</li>
            @if($collection->wasteReport->description)
                <li><strong>Description :</strong> {{ $collection->wasteReport->description }}</li>
            @endif
        </ul>
    @else
        <div style="color: #94a3b8;">Aucun signalement associé à cette collecte.</div>
    @endif
</div>

<div class="card mb-6">
    <h3 class="card-title">📍 Localisation</h3>
    @if($collection->wasteReport && $collection->wasteReport->latitude && $collection->wasteReport->longitude)
        <div><strong>Adresse :</strong> {{ $collection->wasteReport->address ?? '-' }}</div>
        <div><strong>Coordonnées GPS :</strong> Lat: {{ $collection->wasteReport->latitude }}, Lng: {{ $collection->wasteReport->longitude }}</div>
        <div style="margin-top: 1rem; display: flex; gap: 1rem;">
            <a href="https://www.google.com/maps?q={{ $collection->wasteReport->latitude }},{{ $collection->wasteReport->longitude }}" target="_blank" class="btn btn-success">🗺️ Google Maps</a>
            <a href="https://maps.apple.com/?q={{ $collection->wasteReport->latitude }},{{ $collection->wasteReport->longitude }}" target="_blank" class="btn btn-primary">🍎 Apple Maps</a>
        </div>
    @else
        <div style="color: #94a3b8;">Aucune information de localisation disponible.</div>
    @endif
</div>

<div class="card mb-6">
    <h3 class="card-title">📊 Chronologie</h3>
    <ul class="infos-list">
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

<div style="margin-top: 2rem;">
    <a href="{{ route('collections.index') }}" class="btn btn-secondary">← Retour à la liste des collectes</a>
</div>
@endsection
