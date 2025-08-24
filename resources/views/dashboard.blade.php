@extends('layouts.modern')

@section('content')
    @if(($dashboardData['userRole'] ?? '') === 'user')
        <!-- Tableau de bord utilisateur -->
        <div class="max-w-6xl mx-auto py-8">
            <h1 class="text-3xl font-extrabold mb-8 text-blue-500">👋 Bonjour {{ Auth::user()->name }} !</h1>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(270px,1fr));gap:2rem;">
                <!-- Bloc signalement rapide -->
                <div style="background:linear-gradient(135deg,#3b82f6 10%,#1e293b 100%);color:#fff;border-radius:1.25rem;box-shadow:0 4px 24px 0 rgba(59,130,246,0.10);padding:2rem 1.5rem;display:flex;flex-direction:column;justify-content:space-between;min-height:180px;">
                    <div>
                        <div style="font-size:1.2rem;font-weight:700;margin-bottom:0.5rem;">Nouveau signalement</div>
                        <p style="color:#dbeafe;font-size:1rem;margin-bottom:1.2rem;">Signalez rapidement un dépôt de déchets dans votre quartier.</p>
                    </div>
                    <a href="{{ route('waste-reports.create') }}" style="background:#fff;color:#2563eb;font-weight:700;padding:0.7rem 1.2rem;border-radius:0.5rem;text-align:center;text-decoration:none;transition:background 0.2s;">Signaler un déchet</a>
                </div>
                <!-- Bloc historique des signalements -->
                <div style="background:linear-gradient(135deg,#10b981 10%,#1e293b 100%);color:#fff;border-radius:1.25rem;box-shadow:0 4px 24px 0 rgba(16,185,129,0.10);padding:2rem 1.5rem;display:flex;flex-direction:column;justify-content:space-between;min-height:180px;">
                    <div>
                        <div style="font-size:1.2rem;font-weight:700;margin-bottom:0.5rem;">Historique de vos signalements</div>
                        <p style="color:#d1fae5;font-size:1rem;margin-bottom:1.2rem;">Consultez la liste et le statut de vos signalements.</p>
                    </div>
                    <a href="{{ route('waste-reports.index') }}" style="background:#fff;color:#059669;font-weight:700;padding:0.7rem 1.2rem;border-radius:0.5rem;text-align:center;text-decoration:none;transition:background 0.2s;">Voir l'historique</a>
                </div>
                <!-- Bloc profil utilisateur -->
                <div style="background:linear-gradient(135deg,#8b5cf6 10%,#1e293b 100%);color:#fff;border-radius:1.25rem;box-shadow:0 4px 24px 0 rgba(139,92,246,0.10);padding:2rem 1.5rem;display:flex;flex-direction:column;justify-content:space-between;min-height:180px;">
                    <div>
                        <div style="font-size:1.2rem;font-weight:700;margin-bottom:0.5rem;">Mon profil</div>
                        <p style="color:#ede9fe;font-size:1rem;margin-bottom:1.2rem;">Modifiez vos informations personnelles et votre mot de passe.</p>
                    </div>
                    <a href="{{ route('profile.edit') }}" style="background:#fff;color:#7c3aed;font-weight:700;padding:0.7rem 1.2rem;border-radius:0.5rem;text-align:center;text-decoration:none;transition:background 0.2s;">Modifier mon profil</a>
                </div>
                <!-- Bloc messagerie -->
                <div style="background:linear-gradient(135deg,#ec4899 10%,#1e293b 100%);color:#fff;border-radius:1.25rem;box-shadow:0 4px 24px 0 rgba(236,72,153,0.10);padding:2rem 1.5rem;display:flex;flex-direction:column;justify-content:space-between;min-height:180px;">
                    <div>
                        <div style="font-size:1.2rem;font-weight:700;margin-bottom:0.5rem;">Messagerie</div>
                        <p style="color:#fbcfe8;font-size:1rem;margin-bottom:1.2rem;">Discutez avec l'administration ou d'autres utilisateurs.</p>
                    </div>
                    <a href="{{ route('messages.index') }}" style="background:#fff;color:#db2777;font-weight:700;padding:0.7rem 1.2rem;border-radius:0.5rem;text-align:center;text-decoration:none;transition:background 0.2s;">Accéder au chat</a>
                </div>
            </div>
            <!-- Bloc Statut des signalements -->
            <div style="margin-top:3rem;">
                <h2 style="font-size:1.4rem;font-weight:800;margin-bottom:1.2rem;color:#38bdf8;">Statut de vos signalements récents</h2>
                <div style="overflow-x:auto;">
                    <table style="width:100%;background:linear-gradient(135deg,#1e293b,#0f172a);border-radius:1rem;box-shadow:0 2px 12px 0 rgba(31,41,55,0.10);border-collapse:separate;border-spacing:0;">
                        <thead>
                            <tr style="background:#0ea5e9;color:#fff;">
                                <th style="padding:0.9rem 1rem;text-align:left;border-top-left-radius:1rem;">Date</th>
                                <th style="padding:0.9rem 1rem;text-align:left;">Adresse</th>
                                <th style="padding:0.9rem 1rem;text-align:left;">Quantité</th>
                                <th style="padding:0.9rem 1rem;text-align:left;">Statut</th>
                                <th style="padding:0.9rem 1rem;text-align:left;border-top-right-radius:1rem;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dashboardData['my_reports'] ?? [] as $report)
                                <tr style="border-bottom:1px solid #334155;">
                                    <td style="padding:0.8rem 1rem;">{{ $report->created_at->format('d/m/Y') }}</td>
                                    <td style="padding:0.8rem 1rem;">{{ $report->address }}</td>
                                    <td style="padding:0.8rem 1rem;">{{ $report->quantity ?? '-' }}</td>
                                    <td style="padding:0.8rem 1rem;">
                                        <span style="display:inline-block;padding:0.4rem 1rem;border-radius:0.7rem;font-size:0.95rem;font-weight:600;background:#facc15;color:#92400e;">
                                            {{ ucfirst(__($report->collection->status ?? 'en attente')) }}
                                        </span>
                                    </td>
                                    <td style="padding:0.8rem 1rem;">
                                        <a href="{{ route('waste-reports.show', $report) }}" style="color:#2563eb;font-weight:700;text-decoration:underline;">Détails</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="padding:1.2rem;text-align:center;color:#94a3b8;">Aucun signalement trouvé.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @elseif(($dashboardData['userRole'] ?? '') === 'admin')
        <!-- Tableau de bord administrateur -->
        <div class="max-w-7xl mx-auto py-8">
            <h1 class="text-3xl font-extrabold mb-10 text-blue-500">👑 Administration - Bonjour {{ Auth::user()->name }} !</h1>
            <!-- Statistiques principales -->
            <div style="display:flex;flex-wrap:wrap;gap:2rem;margin-bottom:2.5rem;">
                <div style="flex:1 1 220px;min-width:220px;background:linear-gradient(135deg,#0ea5e9 10%,#1e293b 100%);color:#fff;border-radius:1.25rem;padding:2rem 1.5rem;box-shadow:0 4px 24px 0 rgba(14,165,233,0.10);">
                    <div style="font-size:1.1rem;font-weight:700;">Utilisateurs inscrits</div>
                    <div style="font-size:2.2rem;font-weight:900;margin:0.7rem 0 0.2rem 0;">{{ $dashboardData['stats']['users'] ?? 0 }}</div>
                </div>
                <div style="flex:1 1 220px;min-width:220px;background:linear-gradient(135deg,#10b981 10%,#1e293b 100%);color:#fff;border-radius:1.25rem;padding:2rem 1.5rem;box-shadow:0 4px 24px 0 rgba(16,185,129,0.10);">
                    <div style="font-size:1.1rem;font-weight:700;">Signalements</div>
                    <div style="font-size:2.2rem;font-weight:900;margin:0.7rem 0 0.2rem 0;">{{ $dashboardData['stats']['waste_reports'] ?? 0 }}</div>
                </div>
                <div style="flex:1 1 220px;min-width:220px;background:linear-gradient(135deg,#facc15 10%,#1e293b 100%);color:#fff;border-radius:1.25rem;padding:2rem 1.5rem;box-shadow:0 4px 24px 0 rgba(250,204,21,0.10);">
                    <div style="font-size:1.1rem;font-weight:700;">Collectes</div>
                    <div style="font-size:2.2rem;font-weight:900;margin:0.7rem 0 0.2rem 0;">{{ $dashboardData['stats']['collections'] ?? 0 }}</div>
                </div>
                <div style="flex:1 1 220px;min-width:220px;background:linear-gradient(135deg,#6366f1 10%,#1e293b 100%);color:#fff;border-radius:1.25rem;padding:2rem 1.5rem;box-shadow:0 4px 24px 0 rgba(99,102,241,0.10);">
                    <div style="font-size:1.1rem;font-weight:700;">Collectes terminées</div>
                    <div style="font-size:2.2rem;font-weight:900;margin:0.7rem 0 0.2rem 0;">{{ $dashboardData['stats']['collections_completed'] ?? 0 }}</div>
                </div>
            </div>
            <!-- Collectes récentes -->
            <div style="margin-top:2rem;">
                <h2 style="font-size:1.3rem;font-weight:800;margin-bottom:1.2rem;color:#6366f1;">Collectes récentes</h2>
                <div style="overflow-x:auto;">
                    <table style="width:100%;background:linear-gradient(135deg,#1e293b,#0f172a);border-radius:1rem;box-shadow:0 2px 12px 0 rgba(31,41,55,0.10);border-collapse:separate;border-spacing:0;">
                        <thead>
                            <tr style="background:#6366f1;color:#fff;">
                                <th style="padding:0.9rem 1rem;text-align:left;border-top-left-radius:1rem;">Date</th>
                                <th style="padding:0.9rem 1rem;text-align:left;">Collecteur</th>
                                <th style="padding:0.9rem 1rem;text-align:left;">Adresse</th>
                                <th style="padding:0.9rem 1rem;text-align:left;">Statut</th>
                                <th style="padding:0.9rem 1rem;text-align:left;border-top-right-radius:1rem;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dashboardData['recent_collections'] ?? [] as $collection)
                                <tr style="border-bottom:1px solid #334155;">
                                    <td style="padding:0.8rem 1rem;">{{ $collection->created_at->format('d/m/Y') }}</td>
                                    <td style="padding:0.8rem 1rem;">{{ $collection->collector->name ?? '-' }}</td>
                                    <td style="padding:0.8rem 1rem;">{{ $collection->wasteReport->address ?? '-' }}</td>
                                    <td style="padding:0.8rem 1rem;">
                                        <span style="display:inline-block;padding:0.4rem 1rem;border-radius:0.7rem;font-size:0.95rem;font-weight:600;background:#38bdf8;color:#075985;">
                                            {{ ucfirst(__($collection->status ?? 'en attente')) }}
                                        </span>
                                    </td>
                                    <td style="padding:0.8rem 1rem;">
                                        <a href="{{ route('collections.show', $collection) }}" style="color:#2563eb;font-weight:700;text-decoration:underline;">Détails</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="padding:1.2rem;text-align:center;color:#94a3b8;">Aucune collecte trouvée.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @elseif(($dashboardData['userRole'] ?? '') === 'collector')
        <!-- Tableau de bord collecteur -->
        <div class="max-w-5xl mx-auto py-8">
            <h1 class="text-3xl font-extrabold mb-8 text-blue-500">🚚 Tableau de bord Collecteur</h1>
            <div style="margin-bottom:2rem;">
                <div style="font-size:1.2rem;font-weight:700;">Collectes qui vous sont assignées</div>
                <p style="color:#94a3b8;font-size:1rem;">Consultez et gérez vos collectes en cours.</p>
            </div>
            <div style="overflow-x:auto;">
                <table style="width:100%;background:linear-gradient(135deg,#1e293b,#0f172a);border-radius:1rem;box-shadow:0 2px 12px 0 rgba(31,41,55,0.10);border-collapse:separate;border-spacing:0;">
                    <thead>
                        <tr style="background:#38bdf8;color:#fff;">
                            <th style="padding:0.9rem 1rem;text-align:left;border-top-left-radius:1rem;">Date</th>
                            <th style="padding:0.9rem 1rem;text-align:left;">Adresse</th>
                            <th style="padding:0.9rem 1rem;text-align:left;">Statut</th>
                            <th style="padding:0.9rem 1rem;text-align:left;">Signalé par</th>
                            <th style="padding:0.9rem 1rem;text-align:left;border-top-right-radius:1rem;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dashboardData['my_collections'] ?? [] as $collection)
                            <tr style="border-bottom:1px solid #334155;">
                                <td style="padding:0.8rem 1rem;">{{ $collection->created_at->format('d/m/Y') }}</td>
                                <td style="padding:0.8rem 1rem;">{{ $collection->wasteReport->address ?? '-' }}</td>
                                <td style="padding:0.8rem 1rem;">
                                    <span style="display:inline-block;padding:0.4rem 1rem;border-radius:0.7rem;font-size:0.95rem;font-weight:600;background:#facc15;color:#92400e;">
                                        {{ ucfirst(__($collection->status ?? 'en attente')) }}
                                    </span>
                                </td>
                                <td style="padding:0.8rem 1rem;">{{ $collection->wasteReport->user->name ?? '-' }}</td>
                                <td style="padding:0.8rem 1rem;">
                                    <a href="{{ route('collections.show', $collection) }}" style="color:#2563eb;font-weight:700;text-decoration:underline;">Détails</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="padding:1.2rem;text-align:center;color:#94a3b8;">Aucune collecte assignée.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
