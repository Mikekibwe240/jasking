@extends('layouts.modern')

@section('title', 'Gestion des Utilisateurs')
@section('page-title', 'Utilisateurs')

@section('content')
<div class="page-header">
    <h2 class="page-title">👥 Gestion des Utilisateurs</h2>
    <a href="{{ route('users.create') }}" class="btn btn-primary" style="float:right;">➕ Nouvel Utilisateur</a>
</div>

@if(session('success'))
    <div class="success-message">{{ session('success') }}</div>
@endif

<div class="card">
    <style>
        .users-stats { display:flex; gap:0.75rem; margin-bottom:1rem; }
        .users-card { flex:1; background:linear-gradient(135deg,#06121a,#0b2230); border-radius:10px; padding:0.9rem; color:#e6eef6; border:1px solid rgba(255,255,255,0.03); }
        .users-card h4 { margin:0; font-size:1.1rem; }
        .table-modern { width:100%; border-collapse:separate; border-spacing:0; }
        .table-modern thead th { background:linear-gradient(90deg,#06293b,#0ea5e9); color:#fff; padding:0.9rem 1rem; text-align:left; }
        .table-modern tbody td { padding:0.75rem 1rem; border-bottom:1px solid rgba(255,255,255,0.03); color:#e6eef6; }
        .clickable-row { cursor:pointer; transition:background 0.12s ease; }
        .clickable-row:hover { background: rgba(255,255,255,0.02); }
    /* Actions dropdown styling */
    .action-btn { background: transparent; border: 1px solid transparent; color: #cbd5e1; font-size:18px; cursor:pointer; padding:6px 8px; border-radius:6px; }
    .action-btn:hover { background: rgba(255,255,255,0.02); color:#fff; }
    .action-menu a.btn, .action-menu button.btn { display:block; text-align:left; padding:0.5rem 0.6rem; color:#e6eef6; text-decoration:none; border-radius:6px; background:transparent; border:none; width:100%; }
    .action-menu a.btn:hover, .action-menu button.btn:hover { background: rgba(255,255,255,0.02); }
    .action-menu .btn-danger { color:#fecaca; }
    .action-menu .btn-danger:hover { background: rgba(255,59,48,0.06); }
    .action-menu { display:none; position:absolute; right:0; top:34px; background:linear-gradient(180deg,#071123,#071726); border:1px solid rgba(255,255,255,0.03); padding:0.5rem; border-radius:8px; min-width:160px; z-index:40; box-shadow:0 8px 20px rgba(2,6,23,0.6); }
    </style>

    <div class="users-stats">
        <div class="users-card">
            <div style="font-weight:800; font-size:1.5rem">{{ $users->total() }}</div>
            <div class="label-small">Total d'utilisateurs</div>
        </div>
        <div class="users-card">
            <div style="font-weight:800; font-size:1.5rem">{{ \App\Models\User::role('collector')->count() }}</div>
            <div class="label-small">Collecteurs</div>
        </div>
        <div class="users-card">
            <div style="font-weight:800; font-size:1.5rem">{{ \App\Models\User::role('admin')->count() }}</div>
            <div class="label-small">Administrateurs</div>
        </div>
    </div>

    <div style="overflow-x:auto;">
        <table class="table-modern">
            <thead>
                <tr>
                    <th style="min-width:320px;">Nom</th>
                    <th style="min-width:40px;">État</th>
                    <th style="min-width:220px;">Email</th>
                    <th style="min-width:220px;">Rôle(s)</th>
                    <th style="width:72px; text-align:center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr class="clickable-row" data-href="{{ route('users.edit', $user) }}" tabindex="0">
                        <td>
                            <div style="font-weight:700;">{{ $user->name }}</div>
                            <div class="meta" style="font-size:0.85rem;">Inscrit le {{ $user->created_at->format('d/m/Y') }}</div>
                        </td>
                        <td style="text-align:center;">
                            @if( ($user->is_active && $user->email_verified_at) || auth()->id() === $user->id )
                                <span title="{{ auth()->id() === $user->id ? 'Vous' : 'Actif' }}" style="display:inline-block;width:12px;height:12px;border-radius:50%;background:#10b981;box-shadow:0 0 6px rgba(16,185,129,0.2);"></span>
                            @else
                                <span title="Inactif" style="display:inline-block;width:12px;height:12px;border-radius:50%;background:#94a3b8;"></span>
                            @endif
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->roles->pluck('name')->join(', ') }}</td>
                        <td style="text-align:center; position:relative;">
                            <div class="actions-dropdown" style="display:inline-block; position:relative;">
                                <button type="button" class="action-btn" aria-expanded="false" title="Actions" style="background:transparent;border:none;color:#cbd5e1;font-size:18px;cursor:pointer;padding:6px 8px;border-radius:6px;">⋯</button>
                                <div class="action-menu">
                                    <a href="{{ route('users.edit', $user) }}" class="btn">✏️ Éditer</a>
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" style="margin:0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">🗑️ Supprimer</button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="margin-top:1rem;">{{ $users->links() }}</div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function(){
        document.querySelectorAll('tr.clickable-row').forEach(function(row){
            const href = row.getAttribute('data-href');
            if (!href) return;

            row.addEventListener('click', function(e){
                const tag = e.target.tagName.toLowerCase();
                if (['button','a','input','select','textarea','label'].includes(tag) || e.target.closest('form')) return;
                window.location = href;
            });

            row.addEventListener('keydown', function(e){
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    window.location = href;
                }
            });
        });

        // Actions dropdown handling
        document.querySelectorAll('.actions-dropdown').forEach(function(wrapper){
            const btn = wrapper.querySelector('.action-btn');
            const menu = wrapper.querySelector('.action-menu');

            btn.addEventListener('click', function(e){
                e.stopPropagation();
                // toggle
                const isOpen = menu.style.display === 'block';
                document.querySelectorAll('.action-menu').forEach(m => m.style.display = 'none');
                if (!isOpen) menu.style.display = 'block';
            });

            // prevent row click when interacting with menu
            wrapper.addEventListener('click', function(e){
                e.stopPropagation();
            });
        });

        // close menus on outside click
        document.addEventListener('click', function(){
            document.querySelectorAll('.action-menu').forEach(m => m.style.display = 'none');
        });
    });
</script>
@endpush
