
@extends('layouts.modern')

@section('title', 'Mes signalements - EcoManage')
@section('page-title', 'Mes signalements')

@section('content')
<div class="card">
    <div class="card-title">🗑️ Historique de mes signalements</div>
    <div style="margin-bottom:1.2rem;color:#94a3b8;">Retrouvez ici tous vos signalements, leur statut et les actions possibles.</div>
    <div style="overflow-x:auto;">
        <table style="width:100%;background:linear-gradient(135deg,#1e293b,#0f172a);border-radius:1rem;box-shadow:0 2px 12px 0 rgba(31,41,55,0.10);border-collapse:separate;border-spacing:0;">
            <thead>
                <tr style="background:#0ea5e9;color:#fff;">
                    <th style="padding:0.9rem 1rem;text-align:left;border-top-left-radius:1rem;">Date</th>
                    <th style="padding:0.9rem 1rem;text-align:left;">Adresse</th>
                    <th style="padding:0.9rem 1rem;text-align:left;">Quantité</th>
                    <th style="padding:0.9rem 1rem;text-align:left;">Statut</th>
                    <th style="padding:0.9rem 1rem;text-align:left;">Collecte</th>
                    <th style="padding:0.9rem 1rem;text-align:left;border-top-right-radius:1rem;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reports as $report)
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
                            @if($report->collection)
                                {{ $report->collection->collector->name ?? '-' }}
                            @else
                                <span style="color:#94a3b8;">Non assignée</span>
                            @endif
                        </td>
                        <td style="padding:0.8rem 1rem;">
                            <a href="{{ route('waste-reports.show', $report) }}" style="color:#2563eb;font-weight:700;text-decoration:underline;">Détails</a>
                            <form action="{{ route('waste-reports.destroy', $report) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Supprimer ce signalement ?')" style="color:#dc2626;background:none;border:none;font-weight:700;margin-left:1rem;">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding:1.2rem;text-align:center;color:#94a3b8;">Aucun signalement trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
