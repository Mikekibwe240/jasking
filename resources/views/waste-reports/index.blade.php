
@extends('layouts.modern')

@section('title', 'Signalements - EcoManage')
@php
    $roleTitle = auth()->user()->hasRole('admin') ? 'Tous les signalements' : (auth()->user()->hasRole('collector') ? 'Signalements assignés' : 'Mes signalements');
@endphp
@section('page-title', $roleTitle)

@section('content')
<div class="card">
    @if(auth()->user()->hasRole('admin'))
        <div class="card-title">� Tous les signalements</div>
        <div style="margin-bottom:1.2rem;color:#94a3b8;">Vue administrateur : consultez et gérez l'ensemble des signalements.</div>
    @else
        <div class="card-title">�🗑️ Historique de mes signalements</div>
        <div style="margin-bottom:1.2rem;color:#94a3b8;">Retrouvez ici tous vos signalements, leur statut et les actions possibles.</div>
    @endif
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.8rem;gap:0.75rem;flex-wrap:wrap;">
        <div style="display:flex;gap:0.6rem;align-items:center;">
            <input id="search" type="search" placeholder="Rechercher une adresse ou nom..." value="{{ request('q') }}" style="background:#071126;color:#e2e8f0;padding:0.5rem 0.6rem;border-radius:8px;border:1px solid rgba(255,255,255,0.04);min-width:260px;"/>
            <button id="search-btn" class="btn btn-secondary">Rechercher</button>
        </div>
        <div style="display:flex;gap:0.6rem;align-items:center;">
            <select id="status-filter" class="form-select" style="min-width:180px;">
                <option value="">Tous les statuts</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>En attente</option>
                <option value="assigned" {{ request('status') === 'assigned' ? 'selected' : '' }}>Assignée</option>
                <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>En cours</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Terminée</option>
            </select>
            @if(auth()->user()->hasRole('admin'))
                <a href="{{ route('waste-reports.create') }}" class="btn btn-secondary">➕ Nouveau</a>
            @endif
        </div>
    </div>
    <div style="overflow-x:auto;">
    <table class="table-modern">
            <thead>
                <tr>
                    <th style="min-width:320px;">Signalement</th>
                    <th style="min-width:140px;">Date</th>
                    <th style="min-width:120px;">Quantité</th>
                    <th style="min-width:140px;">Statut</th>
                    <th style="min-width:160px;">Collecte</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reports as $report)
                    @php
                        $status = $report->collection->status ?? ($report->status ?? 'pending');
                        $statusLabels = [
                            'pending' => 'En attente',
                            'assigned' => 'Assignée',
                            'in_progress' => 'En cours',
                            'completed' => 'Terminée',
                        ];
                        $badgeClass = ($status === 'in_progress') ? 'status-in-progress' : (($status === 'completed') ? 'status-completed' : 'status-assigned');
                    @endphp
                    <tr class="table-row-hover clickable-row" data-href="{{ route('waste-reports.show', $report) }}" tabindex="0">
                        <td>
                            <div style="display:flex;flex-direction:column;gap:0.25rem;">
                                <div style="font-weight:700;color:#e2e8f0;">{{ Str::limit($report->address, 60) }}</div>
                                <div style="color:#94a3b8;font-size:0.9rem;">{{ $report->user->name ?? '' }}</div>
                            </div>
                        </td>
                        <td>
                            <div style="color:#e2e8f0;">{{ $report->created_at->format('d/m/Y') }}</div>
                        </td>
                        <td>
                            <div style="color:#e2e8f0;">{{ $report->quantity ?? '-' }}</div>
                        </td>
                        <td>
                            <span class="status-badge {{ $badgeClass }}">{{ $statusLabels[$status] ?? ucfirst(str_replace('_',' ',$status)) }}</span>
                        </td>
                        <td>
                            @if($report->collection)
                                <div style="color:#e2e8f0;">{{ $report->collection->collector->name ?? '-' }}</div>
                            @else
                                <span style="color:#64748b;">Non assignée</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:1.6rem;text-align:center;color:#94a3b8;">Aucun signalement trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:1rem; display:flex; justify-content:space-between; align-items:center;">
        <div style="color:#94a3b8;font-size:0.95rem;">Affichage : {{ $reports->count() }} / {{ $reports->total() ?? $reports->count() }}</div>
        <div>
            @if(method_exists($reports, 'links'))
                {{ $reports->links() }}
            @endif
        </div>
    </div>
    <style>
        /* Table modern (consistent with Collections) */
        .table-modern { width:100%; border-collapse:separate; border-spacing:0; background:transparent; }
        .table-modern thead th { background:linear-gradient(90deg,#06293b,#0ea5e9); color:#fff; padding:0.9rem 1rem; text-align:left; font-weight:700; }
        .table-modern tbody tr { border-bottom:1px solid rgba(51,65,85,0.35); }
        .table-modern tbody td { padding:0.9rem 1rem; vertical-align:middle; color:#e2e8f0; }
        .table-row-hover { transition: transform 0.12s ease, background 0.12s ease; }
        .table-row-hover:hover { transform: translateY(-3px); background: linear-gradient(90deg, rgba(2,6,23,0.35), rgba(2,6,23,0.18)); }

        .clickable-row { cursor: pointer; }
        .clickable-row:focus { outline: 2px solid rgba(59,130,246,0.35); outline-offset: 2px; }
        .clickable-row a, .clickable-row button { cursor: auto; }

        .status-badge { display:inline-block; padding:0.35rem 0.75rem; border-radius:999px; font-weight:700; font-size:0.85rem; }
        .status-assigned { background:rgba(139,92,246,0.08); color:#8b5cf6; border:1px solid rgba(139,92,246,0.12); }
        .status-in-progress { background:rgba(59,130,246,0.08); color:#3b82f6; border:1px solid rgba(59,130,246,0.12); }
        .status-completed { background:rgba(16,185,129,0.08); color:#10b981; border:1px solid rgba(16,185,129,0.12); }

        /* Modern select: dark background, light text, visible options and custom arrow */
        .form-select {
            background: linear-gradient(180deg,#0b1220,#071123);
            color:#e2e8f0;
            padding:0.45rem 0.9rem 0.45rem 0.6rem;
            border-radius:8px;
            border:1px solid rgba(255,255,255,0.06);
            font-weight:700;
            min-height:38px;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-image: linear-gradient(45deg, transparent 50%, #e2e8f0 50%), linear-gradient(135deg, #e2e8f0 50%, transparent 50%);
            background-position: calc(100% - 12px) calc(50% - 4px), calc(100% - 6px) calc(50% - 4px);
            background-size: 6px 6px, 6px 6px;
            background-repeat: no-repeat;
        }
        /* Ensure option text is readable in most browsers */
        .form-select option, .form-select optgroup {
            background: #071126; /* dark option background */
            color: #e2e8f0; /* light text */
        }
        /* Focus state */
        .form-select:focus {
            outline: 2px solid rgba(59,130,246,0.25);
            outline-offset: 2px;
        }
        .btn { border-radius:8px; padding:0.45rem 0.65rem; font-weight:700; font-size:0.9rem; border:none; cursor:pointer; }
        .btn-secondary { background:linear-gradient(135deg,#64748b,#475569); color:white; }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.clickable-row').forEach(function(row) {
                row.addEventListener('click', function(e) {
                    // ignore clicks on interactive elements inside the row
                    if (e.target.closest('a') || e.target.closest('button') || e.target.closest('form')) return;
                    const href = this.getAttribute('data-href');
                    if (href) window.location = href;
                });
                row.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        const href = this.getAttribute('data-href');
                        if (href) window.location = href;
                    }
                });
            });

            // search and filter handlers
            const searchBtn = document.getElementById('search-btn');
            const searchInput = document.getElementById('search');
            const statusFilter = document.getElementById('status-filter');

            function applyFilters() {
                const url = new URL(window.location);
                const q = searchInput.value && searchInput.value.trim();
                if (q) url.searchParams.set('q', q); else url.searchParams.delete('q');
                if (statusFilter.value) url.searchParams.set('status', statusFilter.value); else url.searchParams.delete('status');
                window.location = url;
            }

            if (searchBtn) searchBtn.addEventListener('click', applyFilters);
            if (searchInput) searchInput.addEventListener('keydown', function(e){ if (e.key === 'Enter') applyFilters(); });
            if (statusFilter) statusFilter.addEventListener('change', applyFilters);
        });
    </script>
</div>
@endsection
