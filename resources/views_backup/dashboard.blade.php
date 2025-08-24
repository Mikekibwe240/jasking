@extends('layouts.modern')



@section('content')
    <h1 style="font-size:2rem;font-weight:800;margin-bottom:2rem;background:linear-gradient(135deg,#3b82f6,#1d4ed8);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;text-align:center;">Tableau de bord</h1>




@extends('layouts.modern')

@section('title', 'Tableau de bord')
@section('page-title', 'Tableau de bord Administrateur')

@section('content')
<div class="page-header">
    <h2 class="page-title">🗑️ Tableau de bord Administrateur</h2>
    <p class="page-subtitle">Vue d’ensemble et gestion du système de déchets</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <div class="card">
        <div class="card-title">📋 Signaler des Déchets</div>
        <div>Signalez des déchets abandonnés dans votre quartier facilement.</div>
        <div style="margin-top:1rem;display:flex;gap:0.5rem;">
            <a href="{{ route('waste-reports.create') }}" class="btn btn-primary">Nouveau Signalement</a>
            <a href="{{ route('waste-reports.index') }}" class="btn btn-success">Mes Signalements</a>
        </div>
    </div>
    <div class="card">
        <div class="card-title">📊 Mon Historique</div>
        <div>Consultez l'historique de vos signalements et collectes.</div>
        <div style="margin-top:1rem;">
            <a href="{{ route('waste-reports.index') }}" class="btn btn-primary">Voir Historique</a>
        </div>
    </div>
    <div class="card">
        <div class="card-title">💬 Messages</div>
        <div>Communiquez avec l’équipe et les autres utilisateurs du système.</div>
        <div style="margin-top:1rem;display:flex;gap:0.5rem;">
            <a href="{{ route('messages.index') }}" class="btn btn-primary">Voir Messages</a>
            <a href="{{ route('messages.create') }}" class="btn btn-success">Nouveau Message</a>
        </div>
    </div>
    <div class="card">
        <div class="card-title">👤 Mon Profil</div>
        <div>Modifiez vos informations personnelles et paramètres du compte.</div>
        <div style="margin-top:1rem;">
            <a href="{{ route('profile.edit') }}" class="btn btn-primary">Modifier Profil</a>
        </div>
    </div>
</div>
<div class="card">
    <h3 class="card-title">📊 Activité récente</h3>
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Événement</th>
                    <th>Détails</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>22/08/2025</td>
                    <td>Signalement</td>
                    <td>Nouveau signalement de Justin Kilufia - afff</td>
                </tr>
                <tr>
                    <td>22/08/2025</td>
                    <td>Signalement</td>
                    <td>Nouveau signalement de Justin Kilufia - Av. Des Rosiers Q/Bel-air</td>
                </tr>
                <tr>
                    <td>21/08/2025</td>
                    <td>Signalement</td>
                    <td>Nouveau signalement de Utilisateur Simple -</td>
                </tr>
                <tr>
                    <td>21/08/2025</td>
                    <td>Collection</td>
                    <td>Collection assignée à Collecteur Test - 34 Av Des etoiles Q/Gambela</td>
                </tr>
                <tr>
                    <td>21/08/2025</td>
                    <td>Collection</td>
                    <td>Collection assignée à Collecteur Test - afff</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
