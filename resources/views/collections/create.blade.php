@extends('layouts.modern')

@section('title', 'Assigner un Signalement - EcoManage')
@section('page-title', 'Nouvelle Assignment')

@section('content')
<div class="page-header">
    <h2 class="page-title">🎯 Assigner un Signalement</h2>
    <p class="page-subtitle">Assignez un signalement en attente à un collecteur</p>
</div>

@if(session('success'))
    <div class="success-message">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="error-message">
        <ul style="margin:0; padding-left:1.2em;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if($pendingReports->count() > 0 && $collectors->count() > 0)
    <div class="form-container">
        <div class="card">
            <h3 class="card-title">📋 Nouvelle Assignment</h3>
            
            <form action="{{ route('collections.store') }}" method="POST" class="form-container">
                @csrf
                
            <div class="form-group">
                <label for="waste_report_id" class="form-label">
                    📍 Signalement à assigner *
                </label>
                <select name="waste_report_id" id="waste_report_id" class="form-select" required>
                    <option value="">Sélectionnez un signalement</option>
                    @foreach($pendingReports as $report)
                        <option value="{{ $report->id }}" {{ old('waste_report_id') == $report->id ? 'selected' : '' }}>
                            #{{ $report->id }} - {{ $report->address }} ({{ $report->quantity }} kg) - {{ $report->user->name }}
                        </option>
                    @endforeach
                </select>
                @error('waste_report_id')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="collector_id" class="form-label">
                    👤 Collecteur *
                </label>
                <select name="collector_id" id="collector_id" class="form-select" required>
                    <option value="">Sélectionnez un collecteur</option>
                    @foreach($collectors as $collector)
                        <option value="{{ $collector->id }}" {{ old('collector_id') == $collector->id ? 'selected' : '' }}>
                            {{ $collector->name }} ({{ $collector->email }})
                        </option>
                    @endforeach
                </select>
                @error('collector_id')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="scheduled_date" class="form-label">
                    📅 Date et heure programmées *
                </label>
                <input type="datetime-local" 
                       id="scheduled_date" 
                       name="scheduled_date" 
                       value="{{ old('scheduled_date') }}"
                       class="form-input"
                       min="{{ now()->format('Y-m-d\TH:i') }}"
                       required>
                @error('scheduled_date')
                    <div class="form-error">{{ $message }}</div>
                @enderror
                <p class="form-help">La date doit être dans le futur</p>
            </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        ✅ Assigner le Signalement
                    </button>
                    <a href="{{ route('collections.index') }}" class="btn btn-secondary">
                        ↩️ Annuler
                    </a>
                </div>
            </form>
        </div>

        <!-- Conseils -->
        <div class="card" style="margin-top:1rem;">
            <h3 class="card-title">💡 Conseils</h3>
            <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px,1fr)); gap:0.75rem;">
                <div style="background: linear-gradient(135deg, #3b82f6, #1d4ed8); padding:1rem; border-radius:0.5rem; color:white;">
                    <h4 style="margin:0 0 0.5rem 0;">📋 Vérifiez le signalement</h4>
                    <p style="margin:0; opacity:0.95;">Assurez-vous que le signalement contient toutes les informations nécessaires.</p>
                </div>
                <div style="background: linear-gradient(135deg, #10b981, #059669); padding:1rem; border-radius:0.5rem; color:white;">
                    <h4 style="margin:0 0 0.5rem 0;">👤 Choix du collecteur</h4>
                    <p style="margin:0; opacity:0.95;">Choisissez un collecteur disponible proche du signalement.</p>
                </div>
            </div>
        </div>

        <!-- Signalements en attente -->
        <div class="card" style="margin-top:1rem;">
        <h3 class="card-title">📋 Signalements en Attente ({{ $pendingReports->count() }})</h3>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 1rem;">
            @foreach($pendingReports as $report)
                <div style="background: linear-gradient(135deg, #1e293b, #334155); border: 1px solid #475569; border-radius: 0.5rem; padding: 1.5rem;">
                    <h4 style="color: #e2e8f0; margin: 0 0 1rem 0; font-size: 1.125rem;">
                        📍 Signalement #{{ $report->id }}
                    </h4>
                    
                    <div style="margin-bottom: 1rem;">
                        <p style="margin: 0.5rem 0; color: #cbd5e1;">
                            <strong style="color: #e2e8f0;">👤 Utilisateur :</strong> {{ $report->user->name }}
                        </p>
                        <p style="margin: 0.5rem 0; color: #cbd5e1;">
                            <strong style="color: #e2e8f0;">📍 Adresse :</strong> {{ $report->address }}
                        </p>
                        <p style="margin: 0.5rem 0; color: #cbd5e1;">
                            <strong style="color: #e2e8f0;">🗑️ Type :</strong> {{ ucfirst($report->waste_type) }}
                        </p>
                        <p style="margin: 0.5rem 0; color: #cbd5e1;">
                            <strong style="color: #e2e8f0;">⚖️ Quantité :</strong> {{ $report->quantity }} kg
                        </p>
                        @if($report->urgency)
                            <p style="margin: 0.5rem 0; color: #cbd5e1;">
                                <strong style="color: #e2e8f0;">🚨 Urgence :</strong> 
                                @switch($report->urgency)
                                    @case('low')
                                        <span style="color: #10b981;">🟢 Faible</span>
                                        @break
                                    @case('medium')
                                        <span style="color: #f59e0b;">🟡 Moyenne</span>
                                        @break
                                    @case('high')
                                        <span style="color: #f97316;">🟠 Élevée</span>
                                        @break
                                    @case('urgent')
                                        <span style="color: #ef4444;">🔴 Urgente</span>
                                        @break
                                    @default
                                        <span style="color: #94a3b8;">{{ ucfirst($report->urgency) }}</span>
                                @endswitch
                            </p>
                        @endif
                    </div>
                    
                    <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #475569; color: #94a3b8; font-size: 0.875rem;">
                        📅 Créé le {{ $report->created_at->format('d/m/Y à H:i') }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>

@else
    <div class="card text-center">
        @if($pendingReports->count() == 0)
            <div style="padding: 3rem; color: #94a3b8;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">📭</div>
                <h3 style="color: #e2e8f0; margin-bottom: 0.5rem;">Aucun signalement en attente</h3>
                <p>Tous les signalements ont été assignés ou il n'y en a pas encore.</p>
                <a href="{{ route('waste-reports.index') }}" class="btn btn-primary" style="margin-top: 1rem;">
                    📋 Voir les signalements
                </a>
            </div>
        @elseif($collectors->count() == 0)
            <div style="padding: 3rem; color: #94a3b8;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">👥</div>
                <h3 style="color: #e2e8f0; margin-bottom: 0.5rem;">Aucun collecteur disponible</h3>
                <p>Vous devez d'abord créer des comptes collecteurs.</p>
                <a href="{{ route('dashboard') }}" class="btn btn-primary" style="margin-top: 1rem;">
                    🏠 Retour au dashboard
                </a>
            </div>
        @endif
    </div>
@endif
@endsection

@push('scripts')
<script>
    // Auto-select de la première option après changement
    document.getElementById('waste_report_id')?.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value) {
            console.log('Signalement sélectionné:', selectedOption.text);
        }
    });

    // Validation de date
    document.getElementById('scheduled_date')?.addEventListener('change', function() {
        const selectedDate = new Date(this.value);
        const now = new Date();
        
        if (selectedDate <= now) {
            alert('La date programmée doit être dans le futur');
            this.value = '';
        }
    });
</script>
@endpush
