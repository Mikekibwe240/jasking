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
            <h3 class="card-title">📋 Nouvelle Assignation</h3>

            <form action="{{ route('collections.store') }}" method="POST" class="form-grid">
                @csrf

                <style>
                    .form-grid { display:grid; grid-template-columns: 1fr 320px; gap:1.25rem; align-items:start; }
                    .form-column { background:transparent; }
                    .field { margin-bottom:1rem; }
                    .form-label { display:block; margin-bottom:0.4rem; color:#cbd5e1; font-weight:700; }
                    .form-input, .form-select { width:100%; padding:0.6rem 0.75rem; border-radius:0.5rem; border:1px solid #334155; background:#0f172a; color:#e2e8f0; }
                    .form-help { font-size:0.85rem; color:#94a3b8; margin-top:0.35rem; }
                    .form-actions { display:flex; gap:0.75rem; margin-top:0.75rem; }
                    @media (max-width:900px){ .form-grid{ grid-template-columns:1fr; } }
                </style>

                <div class="form-column">
                    {{-- Waste report selection or selected summary --}}
                    <div class="field">
                        <label class="form-label">📍 Signalement à assigner *</label>
                        @if(!empty($selectedWasteReport))
                            <div style="background:linear-gradient(135deg,#06121a,#0b2030);padding:1rem;border-radius:0.5rem;border:1px solid #24313f;color:#e2e8f0;">
                                <strong>#{{ $selectedWasteReport->id }} - {{ $selectedWasteReport->address }}</strong>
                                <div style="font-size:0.9rem;color:#94a3b8;margin-top:0.5rem;">{{ Str::limit($selectedWasteReport->description ?? '', 120) }}</div>
                                <div style="margin-top:0.6rem;color:#94a3b8;font-size:0.85rem;">Par : {{ $selectedWasteReport->user->name }} — Quantité : {{ $selectedWasteReport->quantity }}</div>
                            </div>
                            <input type="hidden" name="waste_report_id" value="{{ $selectedWasteReport->id }}" />
                        @else
                            <select name="waste_report_id" id="waste_report_id" class="form-select" required>
                                <option value="">Sélectionnez un signalement</option>
                                @foreach($pendingReports as $report)
                                    <option value="{{ $report->id }}" {{ old('waste_report_id') == $report->id || (isset($selectedWasteReportId) && $selectedWasteReportId == $report->id) ? 'selected' : '' }}>
                                        #{{ $report->id }} — {{ Str::limit($report->address, 60) }} · {{ $report->user->name }} · {{ $report->quantity }}kg
                                    </option>
                                @endforeach
                            </select>
                        @endif
                        @error('waste_report_id')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="field">
                        <label for="collector_id" class="form-label">👤 Collecteur *</label>
                        <select name="collector_id" id="collector_id" class="form-select" required>
                            <option value="">Sélectionnez un collecteur</option>
                            @foreach($collectors as $collector)
                                <option value="{{ $collector->id }}" {{ old('collector_id') == $collector->id ? 'selected' : '' }}>{{ $collector->name }} — {{ $collector->email }}</option>
                            @endforeach
                        </select>
                        @error('collector_id')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="field">
                        <label for="scheduled_date" class="form-label">📅 Date et heure programmées *</label>
                        <input type="datetime-local" id="scheduled_date" name="scheduled_date" value="{{ old('scheduled_date') }}" class="form-input" min="{{ now()->format('Y-m-d\TH:i') }}" required />
                        <div class="form-help">Choisissez une date ultérieure. Format local.</div>
                        @error('scheduled_date')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="field">
                        <label for="notes" class="form-label">📝 Notes (optionnel)</label>
                        <textarea name="notes" id="notes" class="form-input" rows="3">{{ old('notes') }}</textarea>
                        <div class="form-help">Ajoutez des informations complémentaires pour le collecteur.</div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">✅ Assigner</button>
                        <a href="{{ route('collections.index') }}" class="btn btn-secondary">↩️ Annuler</a>
                    </div>
                </div>

                <aside class="form-column">
                    <div style="position:sticky; top:1rem;">
                        <div class="card" style="padding:1rem;">
                            <h4 style="margin:0 0 0.5rem 0; color:#3b82f6;">ℹ️ Récapitulatif</h4>
                            <p style="color:#94a3b8; font-size:0.95rem;">Ici vous pouvez revoir le signalement sélectionné et choisir le collecteur ainsi que la date.</p>
                            <hr style="border-color:#23313f; margin:0.75rem 0;" />
                            <div style="color:#cbd5e1; font-size:0.95rem;">
                                <strong>Total signalements en attente:</strong> {{ $pendingReports->count() }}
                            </div>
                            <div style="color:#cbd5e1; font-size:0.95rem; margin-top:0.5rem;">
                                <strong>Collecteurs disponibles:</strong> {{ $collectors->count() }}
                            </div>
                            <div style="margin-top:1rem;">
                                <a href="{{ route('waste-reports.index') }}" class="btn btn-primary" style="width:100%;">📋 Voir signalements</a>
                            </div>
                        </div>
                    </div>
                </aside>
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
