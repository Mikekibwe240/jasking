@extends('layouts.modern')

@section('title', 'Gestion des Collections - EcoManage')
@section('page-title', 'Collections')

@section('content')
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

<div class="page-header">
    <h2 class="page-title">🚛 Gestion des Collections</h2>
    <p class="page-subtitle">Suivez et gérez toutes les collections de déchets</p>
</div>

<style>
    /* Modern cards & table for collections page */
    .stats-row { display:flex; gap:1rem; flex-wrap:wrap; margin-bottom:1rem; }
    .stat-card { flex:1 1 200px; background:linear-gradient(135deg,#0b1220,#0f172a); border:1px solid #21303d; border-radius:12px; padding:1.25rem; color:#e2e8f0; box-shadow:0 8px 20px rgba(2,6,23,0.6);} 
    .stat-number { font-size:1.9rem; font-weight:800; }
    .stat-label { color:#94a3b8; }

    .table-modern { width:100%; border-collapse:separate; border-spacing:0; background:transparent; }
    .table-modern thead th { background:linear-gradient(90deg,#06293b,#0ea5e9); color:#fff; padding:0.9rem 1rem; text-align:left; font-weight:700; }
    .table-modern tbody tr { border-bottom:1px solid rgba(51,65,85,0.35); }
    .table-modern tbody td { padding:0.9rem 1rem; vertical-align:middle; color:#e2e8f0; }
    .table-row-hover { transition: transform 0.12s ease, background 0.12s ease; }
    .table-row-hover:hover { transform: translateY(-3px); background: linear-gradient(90deg, rgba(2,6,23,0.35), rgba(2,6,23,0.18)); }
    /* Clickable row styling */
    .clickable-row { cursor: pointer; }

    .status-badge { display:inline-block; padding:0.35rem 0.75rem; border-radius:999px; font-weight:700; font-size:0.85rem; }
    .status-assigned { background:rgba(139,92,246,0.08); color:#8b5cf6; border:1px solid rgba(139,92,246,0.12); }
    .status-in-progress { background:rgba(59,130,246,0.08); color:#3b82f6; border:1px solid rgba(59,130,246,0.12); }
    .status-completed { background:rgba(16,185,129,0.08); color:#10b981; border:1px solid rgba(16,185,129,0.12); }

    .actions { display:flex; gap:0.5rem; }
    .btn { border-radius:8px; padding:0.5rem 0.75rem; font-weight:700; font-size:0.9rem; border:none; cursor:pointer; }
    .btn-warning { background:linear-gradient(135deg,#f59e0b,#d97706); color:white; }
    .btn-success { background:linear-gradient(135deg,#10b981,#059669); color:white; }
    .btn-secondary { background:linear-gradient(135deg,#64748b,#475569); color:white; }

    @media (max-width:900px) {
        .stats-row { flex-direction:column; }
        .form-select { width:100%; }
    }

    /* Style du select filtre */
    .form-select { background: linear-gradient(180deg,#0b1220,#071123); color:#e2e8f0; padding:0.45rem 0.6rem; border-radius:8px; border:1px solid rgba(255,255,255,0.06); font-weight:700; }
    .form-select option { background:#0b1220; color:#e2e8f0; }
</style>

<!-- Actions -->
<div class="mb-6">
    @php
        $userRoles = Auth::user()->roles->pluck('name')->toArray();
        $isAdmin = in_array('admin', $userRoles);
    @endphp
    
    <div style="display:flex;justify-content:space-between;align-items:center;gap:0.75rem;flex-wrap:wrap;margin-bottom:0.8rem;">
        <div style="display:flex;gap:0.6rem;align-items:center;">
            @if($isAdmin)
                <a href="{{ route('collections.create') }}" class="btn btn-primary">➕ Nouvelle Assignation</a>
            @endif
            <input id="collections-search" type="search" placeholder="Rechercher adresse ou utilisateur..." value="{{ request('q') }}" style="background:#071126;color:#e2e8f0;padding:0.45rem 0.6rem;border-radius:8px;border:1px solid rgba(255,255,255,0.04);min-width:260px;" />
            <button id="collections-search-btn" class="btn btn-secondary">Rechercher</button>
        </div>
        <div style="display:flex;gap:0.6rem;align-items:center;">
            <select id="collections-status-filter" class="form-select" style="min-width:180px;">
                <option value="">Tous les statuts</option>
                <option value="assigned" {{ request('status') === 'assigned' ? 'selected' : '' }}>Assignées</option>
                <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>En cours</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Terminées</option>
            </select>
        </div>
    </div>
</div>

<!-- Statistiques rapides -->
<div class="stats-row" style="margin-bottom:1.5rem;">
    <div class="stat-card">
        <div class="stat-number" style="color:#3b82f6">{{ $collections->total() }}</div>
        <div class="stat-label">Total</div>
    </div>
    <div class="stat-card">
        <div class="stat-number" style="color:#f59e0b">{{ $collections->where('status', 'assigned')->count() }}</div>
        <div class="stat-label">Assignées</div>
    </div>
    <div class="stat-card">
        <div class="stat-number" style="color:#8b5cf6">{{ $collections->where('status', 'in_progress')->count() }}</div>
        <div class="stat-label">En cours</div>
    </div>
    <div class="stat-card">
        <div class="stat-number" style="color:#10b981">{{ $collections->where('status', 'completed')->count() }}</div>
        <div class="stat-label">Terminées</div>
    </div>
</div>

<!-- Liste des collections -->
<div class="card">
    <h3 class="card-title">🚛 Collections</h3>
    
    @if($collections->count() > 0)
        <div style="overflow-x:auto;">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th style="min-width:320px;">Signalement</th>
                        <th style="min-width:160px;">Collecteur</th>
                        <th style="min-width:140px;">Date programmée</th>
                        <th style="min-width:140px;">Statut</th>
                        <th style="min-width:200px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($collections as $collection)
                    <tr class="table-row-hover clickable-row" data-href="{{ route('collections.show', $collection) }}" tabindex="0">
                        <td>
                            <div style="display:flex;flex-direction:column;gap:0.25rem;">
                                <div style="font-weight:700;color:#e2e8f0;">{{ Str::limit($collection->wasteReport->address, 80) }}</div>
                                <div style="color:#94a3b8;font-size:0.9rem;">{{ $collection->wasteReport->quantity }} sac(s) · Par {{ $collection->wasteReport->user->name }}</div>
                            </div>
                        </td>
                        <td>
                            <div style="color:#e2e8f0;">{{ $collection->collector->name ?? '-' }}</div>
                            <div style="color:#94a3b8;font-size:0.85rem;">{{ $collection->collector->email ?? '' }}</div>
                        </td>
                        <td>
                            @if($collection->scheduled_date)
                                <div style="color:#e2e8f0;">{{ \Carbon\Carbon::parse($collection->scheduled_date)->format('d/m/Y') }}</div>
                                <div style="color:#94a3b8;font-size:0.85rem;">{{ \Carbon\Carbon::parse($collection->scheduled_date)->format('H:i') }}</div>
                            @else
                                <span style="color:#94a3b8;">Non programmée</span>
                            @endif
                        </td>
                        <td>
                            @if($collection->status === 'assigned')
                                <span class="status-badge status-assigned">Assignée</span>
                            @elseif($collection->status === 'in_progress')
                                <span class="status-badge status-in-progress">En cours</span>
                            @elseif($collection->status === 'completed')
                                <span class="status-badge status-completed">Terminée</span>
                            @endif
                        </td>
                        <td>
                            @if($collection->status !== 'completed')
                                <div class="actions">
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
                            @else
                                <span style="color:#10b981;font-weight:700;">✅ Terminée</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="pagination">
            {{ $collections->links() }}
        </div>
    @else
        <div class="text-center" style="padding: 3rem; color: #94a3b8;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">🚛</div>
            <h3 style="color: #e2e8f0; margin-bottom: 0.5rem;">Aucune collection</h3>
            <p>Il n'y a pas encore de collections assignées.</p>
            @if($isAdmin)
                <a href="{{ route('collections.create') }}" class="btn btn-primary" style="margin-top: 1rem;">
                    Créer la première collection
                </a>
            @endif
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function filterCollections(status) {
        const url = new URL(window.location);
        if (status) {
            url.searchParams.set('status', status);
        } else {
            url.searchParams.delete('status');
        }
        window.location = url;
    }
</script>
<script>
    document.addEventListener('DOMContentLoaded', function(){
        const searchBtn = document.getElementById('collections-search-btn');
        const searchInput = document.getElementById('collections-search');
        const statusFilter = document.getElementById('collections-status-filter');

        function apply() {
            const url = new URL(window.location);
            const q = searchInput && searchInput.value && searchInput.value.trim();
            if (q) url.searchParams.set('q', q); else url.searchParams.delete('q');
            if (statusFilter && statusFilter.value) url.searchParams.set('status', statusFilter.value); else url.searchParams.delete('status');
            window.location = url;
        }

        if (searchBtn) searchBtn.addEventListener('click', apply);
        if (searchInput) searchInput.addEventListener('keydown', function(e){ if (e.key === 'Enter') apply(); });
        if (statusFilter) statusFilter.addEventListener('change', apply);
    });
</script>
<script>
    // Confirmation before changing collection status (Démarrer / Terminer)
    document.addEventListener('DOMContentLoaded', function(){
        // find all forms that update status (they contain input[name="status"]) on this page
        document.querySelectorAll('form').forEach(function(form){
            const statusInput = form.querySelector('input[name="status"]');
            if (!statusInput) return;

            form.addEventListener('submit', function(e){
                // determine action label
                const val = statusInput.value;
                let message = 'Confirmer cette action ?';
                if (val === 'in_progress') {
                    message = 'Confirmer le démarrage de la collecte ?';
                } else if (val === 'completed') {
                    message = 'Confirmer la validation de la collecte comme terminée ?';
                }

                if (!confirm(message)) {
                    e.preventDefault();
                    return false;
                }
                // otherwise allow form to submit
            });
        });
    });
</script>
<script>
    // Make table rows clickable but avoid intercepting clicks on buttons/forms inside the row
    document.addEventListener('DOMContentLoaded', function(){
        document.querySelectorAll('tr.clickable-row').forEach(function(row){
            const href = row.getAttribute('data-href');
            if (!href) return;

            // Click handler: ignore clicks originating from buttons, inputs, links or forms
            row.addEventListener('click', function(e){
                const tag = e.target.tagName.toLowerCase();
                if (['button','a','input','select','textarea','label'].includes(tag) || e.target.closest('form')) {
                    return; // let the inner control handle it
                }
                window.location = href;
            });

            // Keyboard accessibility: Enter or Space triggers navigation, unless focused on interactive element
            row.addEventListener('keydown', function(e){
                if (e.key === 'Enter' || e.key === ' ') {
                    const activeTag = document.activeElement && document.activeElement.tagName ? document.activeElement.tagName.toLowerCase() : null;
                    if (['button','a','input','select','textarea'].includes(activeTag)) return;
                    e.preventDefault();
                    window.location = href;
                }
            });

            // style cursor for clickable row
            row.classList.add('clickable-row');
        });
    });
</script>
@endpush
