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

<!-- Actions -->
<div class="mb-6">
    @php
        $userRoles = Auth::user()->roles->pluck('name')->toArray();
        $isAdmin = in_array('admin', $userRoles);
    @endphp
    
    @if($isAdmin)
        <a href="{{ route('collections.create') }}" class="btn btn-primary">
            ➕ Nouvelle Assignment
        </a>
    @endif
    
    <!-- Filtres -->
    <div style="float: right;">
        <select onchange="filterCollections(this.value)" class="form-select" style="width: auto; display: inline-block;">
            <option value="">Tous les statuts</option>
            <option value="assigned" {{ request('status') === 'assigned' ? 'selected' : '' }}>Assignées</option>
            <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>En cours</option>
            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Terminées</option>
        </select>
    </div>
    <div style="clear: both;"></div>
</div>

<!-- Statistiques rapides -->
<div class="grid grid-cols-4 mb-6">
    <div class="card text-center">
        <div style="font-size: 2rem; font-weight: 700; color: #3b82f6; margin-bottom: 0.5rem;">
            {{ $collections->total() }}
        </div>
        <div style="color: #94a3b8;">Total</div>
    </div>
    <div class="card text-center">
        <div style="font-size: 2rem; font-weight: 700; color: #f59e0b; margin-bottom: 0.5rem;">
            {{ $collections->where('status', 'assigned')->count() }}
        </div>
        <div style="color: #94a3b8;">Assignées</div>
    </div>
    <div class="card text-center">
        <div style="font-size: 2rem; font-weight: 700; color: #8b5cf6; margin-bottom: 0.5rem;">
            {{ $collections->where('status', 'in_progress')->count() }}
        </div>
        <div style="color: #94a3b8;">En cours</div>
    </div>
    <div class="card text-center">
        <div style="font-size: 2rem; font-weight: 700; color: #10b981; margin-bottom: 0.5rem;">
            {{ $collections->where('status', 'completed')->count() }}
        </div>
        <div style="color: #94a3b8;">Terminées</div>
    </div>
</div>

<!-- Liste des collections -->
<div class="card">
    <h3 class="card-title">🚛 Collections</h3>
    
    @if($collections->count() > 0)
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Signalement</th>
                        <th>Collecteur</th>
                        <th>Date programmée</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($collections as $collection)
                    <tr>
                        <td>
                            <div>
                                <div style="font-weight: 600; color: #e2e8f0;">{{ $collection->wasteReport->address }}</div>
                                <div style="color: #94a3b8; font-size: 0.875rem;">
                                    {{ $collection->wasteReport->quantity }} sac(s) - 
                                    Par {{ $collection->wasteReport->user->name }}
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="color: #e2e8f0;">{{ $collection->collector->name }}</div>
                        </td>
                        <td>
                            @if($collection->scheduled_date)
                                <div style="color: #e2e8f0;">{{ \Carbon\Carbon::parse($collection->scheduled_date)->format('d/m/Y') }}</div>
                                <div style="color: #94a3b8; font-size: 0.875rem;">{{ \Carbon\Carbon::parse($collection->scheduled_date)->format('H:i') }}</div>
                            @else
                                <span style="color: #94a3b8;">Non programmée</span>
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
                                <div style="display: flex; gap: 0.5rem;">
                                    @if($collection->status === 'assigned')
                                        <form action="{{ route('collections.updateStatus', $collection) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="in_progress">
                                            <button type="submit" class="btn btn-warning" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                                                Démarrer
                                            </button>
                                        </form>
                                    @endif
                                    
                                    @if($collection->status === 'in_progress')
                                        <form action="{{ route('collections.updateStatus', $collection) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="completed">
                                            <button type="submit" class="btn btn-success" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                                                Terminer
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @else
                                <span style="color: #10b981; font-weight: 600;">✅ Terminée</span>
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
@endpush
