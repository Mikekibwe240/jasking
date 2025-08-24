@extends('layouts.modern')

@section('content')
    @php
        $role = $dashboardData['userRole'] ?? '' ;
        // Labels de statut en français
        $statusLabels = [
            'pending' => 'En attente',
            'assigned' => 'Assignée',
            'accepted' => 'Acceptée',
            'in_progress' => 'En cours',
            'completed' => 'Terminée',
        ];
    @endphp

    <div class="max-w-7xl mx-auto py-8">
        @if($role === 'user')
            <h1 class="text-3xl font-extrabold mb-6 text-blue-600">Bonjour {{ Auth::user()->name }} 👋</h1>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 mb-6">
                <div class="p-4 rounded-lg bg-gradient-to-br from-blue-500 to-slate-800 text-white">
                    <div class="font-semibold">Nouveau signalement</div>
                    <p class="text-sm mt-2 text-blue-100">Signalez un dépôt rapidement.</p>
                    <a href="{{ route('waste-reports.create') }}" class="inline-block mt-4 bg-white text-blue-600 font-bold px-3 py-2 rounded">Signaler</a>
                </div>

                <div class="p-4 rounded-lg bg-gradient-to-br from-green-500 to-slate-800 text-white">
                    <div class="font-semibold">Mes signalements</div>
                    <p class="text-sm mt-2 text-green-100">Consultez l'historique et le statut.</p>
                    <a href="{{ route('waste-reports.index') }}" class="inline-block mt-4 bg-white text-green-600 font-bold px-3 py-2 rounded">Voir</a>
                </div>

                <div class="p-4 rounded-lg bg-gradient-to-br from-purple-600 to-slate-800 text-white">
                    <div class="font-semibold">Mon profil</div>
                    <p class="text-sm mt-2 text-purple-100">Mettre à jour mes informations.</p>
                    <a href="{{ route('profile.edit') }}" class="inline-block mt-4 bg-white text-purple-700 font-bold px-3 py-2 rounded">Modifier</a>
                </div>
            </div>

            <h2 class="text-xl font-bold mb-3">Mes signalements récents</h2>
            <div class="card">
                @if(!empty($dashboardData['my_reports']) && count($dashboardData['my_reports']) > 0)
                    <div style="overflow-x:auto;">
                        <table class="table-modern">
                            <thead>
                                <tr>
                                    <th style="min-width:320px;">Signalement</th>
                                    <th style="min-width:140px;">Date</th>
                                    <th style="min-width:120px;">Quantité</th>
                                    <th style="min-width:140px;">Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($dashboardData['my_reports'] as $report)
                                    @php
                                        $status = $report->collection->status ?? ($report->status ?? 'pending');
                                        $badgeClass = ($status === 'in_progress') ? 'status-in-progress' : (($status === 'completed') ? 'status-completed' : 'status-assigned');
                                    @endphp
                                    <tr class="table-row-hover clickable-row" data-href="{{ route('waste-reports.show', $report) }}" tabindex="0">
                                        <td>
                                            <div style="display:flex;flex-direction:column;gap:0.25rem;">
                                                <div style="font-weight:700;color:#e2e8f0;">{{ Str::limit($report->address ?? '-', 80) }}</div>
                                                <div style="color:#94a3b8;font-size:0.9rem;">{{ $report->user->name ?? '' }}</div>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="color:#e2e8f0;">{{ optional($report->created_at)->format('d/m H:i') }}</div>
                                            <div style="color:#94a3b8;font-size:0.85rem;">{{ optional($report->created_at)->format('d/m/Y') }}</div>
                                        </td>
                                        <td>
                                            <div style="color:#e2e8f0;">{{ $report->quantity ?? '—' }}</div>
                                        </td>
                                        <td>
                                            <span class="status-badge {{ $badgeClass }}">{{ $statusLabels[$status] ?? ucfirst($status) }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center" style="padding:1.6rem;color:#94a3b8;">Aucun signalement trouvé.</div>
                @endif
            </div>

        @elseif($role === 'admin')
            <h1 class="text-3xl font-extrabold mb-4">Administration — Bonjour {{ Auth::user()->name }} 👑</h1>

            {{-- debug banner removed: was used to confirm the view was rendered during development --}}

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 mb-6">
                <div class="p-4 bg-gradient-to-br from-sky-500 to-slate-800 text-white rounded-lg">
                    <div class="text-sm font-semibold">Utilisateurs</div>
                    <div class="text-2xl font-bold">{{ $dashboardData['stats']['users'] ?? 0 }}</div>
                </div>
                <div class="p-4 bg-gradient-to-br from-green-500 to-slate-800 text-white rounded-lg">
                    <div class="text-sm font-semibold">Signalements</div>
                    <div class="text-2xl font-bold">{{ $dashboardData['stats']['waste_reports'] ?? 0 }}</div>
                </div>
                <div class="p-4 bg-gradient-to-br from-yellow-400 to-slate-800 text-white rounded-lg">
                    <div class="text-sm font-semibold">Collectes</div>
                    <div class="text-2xl font-bold">{{ $dashboardData['stats']['collections'] ?? 0 }}</div>
                </div>
                <div class="p-4 bg-gradient-to-br from-purple-600 to-slate-800 text-white rounded-lg">
                    <div class="text-sm font-semibold">Messages non lus</div>
                    <div class="text-2xl font-bold">{{ $dashboardData['stats']['messages_unread'] ?? $dashboardData['messages_unread'] ?? 0 }}</div>
                </div>
            </div>

            <!-- Signalements récents (admin) -->
            <h2 class="text-xl font-bold mb-3">Signalements récents</h2>
            <div class="card mb-6">
                @if(!empty($dashboardData['recent_reports']) && count($dashboardData['recent_reports']) > 0)
                    <div style="overflow-x:auto;">
                        <table class="table-modern">
                            <thead>
                                <tr>
                                    <th style="min-width:320px;">Signalement</th>
                                    <th style="min-width:140px;">Date</th>
                                    <th style="min-width:120px;">Utilisateur</th>
                                    <th style="min-width:120px;">Quantité</th>
                                    <th style="min-width:140px;">Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($dashboardData['recent_reports'] as $report)
                                    @php
                                        $rstatus = $report->collection->status ?? ($report->status ?? 'pending');
                                        $badgeClass = ($rstatus === 'in_progress') ? 'status-in-progress' : (($rstatus === 'completed') ? 'status-completed' : 'status-assigned');
                                    @endphp
                                    <tr class="table-row-hover clickable-row" data-href="{{ route('waste-reports.show', $report) }}" tabindex="0">
                                        <td>
                                            <div style="display:flex;flex-direction:column;gap:0.25rem;">
                                                <div style="font-weight:700;color:#e2e8f0;">{{ Str::limit($report->address ?? '-', 80) }}</div>
                                                <div style="color:#94a3b8;font-size:0.9rem;">{{ $report->user->name ?? '' }}</div>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="color:#e2e8f0;">{{ optional($report->created_at)->format('d/m H:i') }}</div>
                                            <div style="color:#94a3b8;font-size:0.85rem;">{{ optional($report->created_at)->format('d/m/Y') }}</div>
                                        </td>
                                        <td>
                                            <div style="color:#e2e8f0;">{{ $report->user->name ?? '—' }}</div>
                                        </td>
                                        <td>
                                            <div style="color:#e2e8f0;">{{ $report->quantity ?? '-' }}</div>
                                        </td>
                                        <td>
                                            <span class="status-badge {{ $badgeClass }}">{{ $statusLabels[$rstatus] ?? ucfirst(str_replace('_',' ',$rstatus)) }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center" style="padding:1rem;color:#94a3b8;">Aucun signalement récent.</div>
                @endif
            </div>

            <h2 class="text-xl font-bold mb-3">Collectes récentes</h2>
            <div class="card">
                @if(!empty($dashboardData['recent_collections']) && count($dashboardData['recent_collections']) > 0)
                    <div style="overflow-x:auto;">
                        <table class="table-modern">
                            <thead>
                                <tr>
                                    <th style="min-width:240px;">Date</th>
                                    <th style="min-width:200px;">Collecteur</th>
                                    <th style="min-width:320px;">Adresse</th>
                                    <th style="min-width:140px;">Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($dashboardData['recent_collections'] as $collection)
                                    @php $cstatus = $collection->status ?? 'pending';
                                        $badgeClass = ($cstatus === 'in_progress') ? 'status-in-progress' : (($cstatus === 'completed') ? 'status-completed' : 'status-assigned');
                                    @endphp
                                    <tr class="table-row-hover clickable-row" data-href="{{ route('collections.show', $collection) }}" tabindex="0">
                                        <td>
                                            <div style="color:#e2e8f0;">{{ $collection->created_at->format('d/m/Y') }}</div>
                                        </td>
                                        <td>
                                            <div style="color:#e2e8f0;">{{ $collection->collector->name ?? '-' }}</div>
                                        </td>
                                        <td>
                                            <div style="color:#e2e8f0;">{{ Str::limit($collection->wasteReport->address ?? '-', 100) }}</div>
                                        </td>
                                        <td>
                                            <span class="status-badge {{ $badgeClass }}">{{ $statusLabels[$cstatus] ?? ucfirst(str_replace('_',' ',$cstatus)) }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center" style="padding:1rem;color:#94a3b8;">Aucune collecte trouvée.</div>
                @endif
            </div>

            <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <a href="{{ route('users.index') }}" class="block p-3 rounded bg-slate-800 text-white">👥 Utilisateurs</a>
                <a href="{{ route('waste-reports.index') }}" class="block p-3 rounded bg-slate-800 text-white">🗂 Signalements</a>
                <a href="{{ route('collections.index') }}" class="block p-3 rounded bg-slate-800 text-white">🚚 Collectes</a>
                <a href="{{ route('messages.index') }}" class="block p-3 rounded bg-slate-800 text-white">💬 Messages</a>
            </div>

        @elseif($role === 'collector')
            <h1 class="text-3xl font-extrabold mb-4">Collecteur — Bonjour {{ Auth::user()->name }} 🚚</h1>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 mb-6">
                <div class="p-4 bg-gradient-to-br from-emerald-500 to-slate-800 text-white rounded-lg">
                    <div class="text-sm font-semibold">Assignées</div>
                    <div class="text-2xl font-bold">{{ $dashboardData['stats']['my_collections'] ?? 0 }}</div>
                    <div class="text-xs text-emerald-100 mt-1">Total des collectes qui vous sont assignées</div>
                </div>
                <div class="p-4 bg-gradient-to-br from-yellow-400 to-slate-800 text-white rounded-lg">
                    <div class="text-sm font-semibold">À venir (assignées)</div>
                    <div class="text-2xl font-bold">{{ $dashboardData['stats']['pending_collections'] ?? 0 }}</div>
                    <div class="text-xs text-yellow-100 mt-1">Collectes à planifier ou à réaliser</div>
                </div>
                <div class="p-4 bg-gradient-to-br from-indigo-600 to-slate-800 text-white rounded-lg">
                    <div class="text-sm font-semibold">En cours</div>
                    <div class="text-2xl font-bold">{{ $dashboardData['stats']['in_progress'] ?? 0 }}</div>
                    <div class="text-xs text-indigo-100 mt-1">Collectes en cours</div>
                </div>
                <div class="p-4 bg-gradient-to-br from-sky-500 to-slate-800 text-white rounded-lg">
                    <div class="text-sm font-semibold">Terminées</div>
                    <div class="text-2xl font-bold">{{ $dashboardData['stats']['completed'] ?? 0 }}</div>
                    <div class="text-xs text-sky-100 mt-1">Collectes clôturées</div>
                </div>
            </div>

            <div class="mb-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <a href="{{ route('collections.index') }}" class="block p-3 rounded bg-slate-800 text-white text-center">📋 Mes collectes</a>
                <a href="{{ route('messages.index') }}" class="block p-3 rounded bg-slate-800 text-white text-center">💬 Messagerie</a>
                <a href="{{ route('waste-reports.create') }}" class="block p-3 rounded bg-slate-800 text-white text-center">➕ Nouveau signalement</a>
                <a href="{{ route('profile.edit') }}" class="block p-3 rounded bg-slate-800 text-white text-center">⚙️ Mon profil</a>
            </div>

            <h2 class="text-xl font-bold mb-3">Collectes assignées</h2>
            <div class="card">
                <h3 class="card-title">🚛 Mes collectes assignées</h3>
                @if(($dashboardData['my_collections'] ?? collect())->count() > 0)
                    <div style="overflow-x:auto;">
                        <table class="table-modern">
                            <thead>
                                <tr>
                                    <th style="min-width:360px;">Signalement</th>
                                    <th style="min-width:160px;">Date / Planifiée</th>
                                    <th style="min-width:140px;">Quantité</th>
                                    <th style="min-width:140px;">Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($dashboardData['my_collections'] as $collection)
                                    @php
                                        $report = $collection->wasteReport ?? null;
                                        $scheduled = $collection->scheduled_date ?: $collection->created_at;
                                        $status = $collection->status ?? 'assigned';
                                        // map to small badge classes used on Collections page
                                        $badgeClass = '';
                                        if ($status === 'assigned') { $badgeClass = 'status-assigned'; }
                                        elseif ($status === 'accepted') { $badgeClass = 'status-assigned'; }
                                        elseif ($status === 'in_progress') { $badgeClass = 'status-in-progress'; }
                                        elseif ($status === 'completed') { $badgeClass = 'status-completed'; }
                                        else { $badgeClass = 'status-assigned'; }
                                    @endphp
                                    <tr class="table-row-hover clickable-row" data-href="{{ route('collections.show', $collection) }}" tabindex="0">
                                        <td>
                                            <div style="display:flex;flex-direction:column;gap:0.25rem;">
                                                <div style="font-weight:700;color:#e2e8f0;">{{ Str::limit($report->address ?? '-', 80) }}</div>
                                                <div style="color:#94a3b8;font-size:0.9rem;">{{ $report->user->name ?? '' }}</div>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="color:#e2e8f0;">{{ optional($scheduled)->format('d/m/Y H:i') }}</div>
                                            <div style="color:#94a3b8;font-size:0.85rem;">{{ \Carbon\Carbon::parse($scheduled)->diffForHumans() }}</div>
                                        </td>
                                        <td>
                                            <div style="color:#e2e8f0;">{{ $report->quantity ?? '—' }}</div>
                                        </td>
                                        <td>
                                            <span class="status-badge {{ $badgeClass }}">{{ $statusLabels[$status] ?? ucfirst(str_replace('_',' ',$status)) }}</span>
                                        </td>
                                        {{-- Détails column removed per request --}}
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="pagination mt-3">
                        {{-- No paginator here; dashboard collections are limited by controller --}}
                    </div>
                @else
                    <div class="text-center" style="padding: 1.5rem; color: #94a3b8;">
                        <div style="font-size: 2rem; margin-bottom: 0.5rem;">🚛</div>
                        <div style="color:#e2e8f0; font-weight:700;">Aucune collecte assignée</div>
                        <p>Vous n'avez pas encore de collectes assignées.</p>
                    </div>
                @endif
            </div>
        @endif
    </div>

    <style>
        /* Table modern shared styles (copied from Collections page) */
        .table-modern { width:100%; border-collapse:separate; border-spacing:0; background:transparent; }
        .table-modern thead th { background:linear-gradient(90deg,#06293b,#0ea5e9); color:#fff; padding:0.9rem 1rem; text-align:left; font-weight:700; }
        .table-modern tbody tr { border-bottom:1px solid rgba(51,65,85,0.35); }
        .table-modern tbody td { padding:0.9rem 1rem; vertical-align:middle; color:#e2e8f0; }
        .table-row-hover { transition: transform 0.12s ease, background 0.12s ease; }
        .table-row-hover:hover { transform: translateY(-3px); background: linear-gradient(90deg, rgba(2,6,23,0.35), rgba(2,6,23,0.18)); }

        /* Clickable row styling */
        .clickable-row { cursor: pointer; transition: background .12s ease, transform .06s ease; }
        .clickable-row:hover { background: rgba(255,255,255,0.02); transform: translateY(-1px); }
        .clickable-row:focus { outline: 2px solid rgba(99,102,241,0.35); outline-offset: 2px; }

        .status-badge { display:inline-block; padding:0.35rem 0.75rem; border-radius:999px; font-weight:700; font-size:0.85rem; }
        .status-assigned { background:rgba(139,92,246,0.08); color:#8b5cf6; border:1px solid rgba(139,92,246,0.12); }
        .status-in-progress { background:rgba(59,130,246,0.08); color:#3b82f6; border:1px solid rgba(59,130,246,0.12); }
        .status-completed { background:rgba(16,185,129,0.08); color:#10b981; border:1px solid rgba(16,185,129,0.12); }

        .btn { border-radius:8px; padding:0.45rem 0.65rem; font-weight:700; font-size:0.9rem; border:none; cursor:pointer; }
        .btn-secondary { background:linear-gradient(135deg,#64748b,#475569); color:white; }

        /* small helpers used across dashboard */
        .card { background:linear-gradient(180deg,#071123,#0b1220); padding:0.75rem; border-radius:10px; }
        .card-title { font-weight:800; color:#e2e8f0; margin-bottom:0.6rem; }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.clickable-row').forEach(function(row) {
                row.addEventListener('click', function(e){
                    if (e.target.closest('a') || e.target.closest('button') || e.target.closest('form')) return;
                    var href = this.getAttribute('data-href'); if (href) window.location = href;
                });
                row.addEventListener('keydown', function(e){ if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); var href = this.getAttribute('data-href'); if (href) window.location = href; } });
            });
        });
    </script>
@endsection
