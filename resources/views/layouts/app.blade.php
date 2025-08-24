<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EcoManage')</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #e2e8f0;
            min-height: 100vh;
        }
        .layout {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 240px;
            background: linear-gradient(135deg, #1e293b, #0f172a);
            border-right: 1px solid #334155;
            display: flex;
            flex-direction: column;
            padding: 2rem 1.5rem 1.5rem 1.5rem;
            position: relative;
        }
        .sidebar .logo {
            font-size: 1.7rem;
            font-weight: 800;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
        }
        .sidebar .subtitle {
            color: #94a3b8;
            font-size: 1rem;
            margin-bottom: 2.5rem;
        }
        .sidebar nav {
            flex: 1;
        }
        .sidebar nav a {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: #e2e8f0;
            text-decoration: none;
            font-size: 1.08rem;
            font-weight: 500;
            padding: 0.7rem 1rem;
            border-radius: 0.5rem;
            margin-bottom: 0.3rem;
            transition: background 0.2s, color 0.2s;
        }
        .sidebar nav a.active, .sidebar nav a:hover {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: #fff;
        }
        .sidebar .logout {
            margin-top: 2rem;
        }
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .header {
            height: 64px;
            background: linear-gradient(135deg, #1e293b, #334155);
            display: flex;
            align-items: center;
            padding: 0 2rem;
            border-bottom: 1px solid #334155;
            font-size: 1.1rem;
            font-weight: 600;
            color: #e2e8f0;
            letter-spacing: 0.02em;
        }
        .main-inner {
            flex: 1;
            padding: 2.5rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }
        .card {
            background: linear-gradient(135deg, #1e293b, #0f172a);
            border: 1px solid #334155;
            border-radius: 1rem;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .card-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #3b82f6;
        }
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 0.5rem;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }
        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.4);
        }
        .error-message {
            background: #fee2e2;
            color: #dc2626;
            padding: 0.75rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            font-size: 0.875rem;
            border-left: 4px solid #dc2626;
        }
        .success-message {
            background: #dcfce7;
            color: #166534;
            padding: 0.75rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            font-size: 0.875rem;
            border-left: 4px solid #166534;
        }
        @media (max-width: 900px) {
            .layout { flex-direction: column; }
            .sidebar { width: 100%; flex-direction: row; border-right: none; border-bottom: 1px solid #334155; padding: 1rem; }
            .sidebar nav { display: flex; flex-direction: row; gap: 0.5rem; }
            .main-content { padding: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="layout">
        <aside class="sidebar">
            <div class="logo">🌱 EcoManage</div>
            <div class="subtitle">Gestion des Déchets</div>
            <nav>
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">🏠 Tableau de bord</a>

                @role('user')
                    <a href="{{ route('waste-reports.index') }}" class="{{ request()->routeIs('waste-reports.*') ? 'active' : '' }}">🗑️ Mes signalements</a>
                    <a href="{{ route('waste-reports.create') }}" class="{{ request()->routeIs('waste-reports.create') ? 'active' : '' }}">➕ Nouveau signalement</a>
                @endrole

                @role('collector')
                    <a href="{{ route('collections.index') }}" class="{{ request()->routeIs('collections.*') ? 'active' : '' }}">🚚 Mes collectes</a>
                @endrole

                @role('admin')
                    <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">👥 Utilisateurs</a>
                    <a href="{{ route('waste-reports.index') }}" class="{{ request()->routeIs('waste-reports.*') ? 'active' : '' }}">🗑️ Signalements</a>
                    <a href="{{ route('collections.index') }}" class="{{ request()->routeIs('collections.*') ? 'active' : '' }}">🚚 Collectes</a>
                @endrole

                <a href="{{ route('messages.index') }}" class="{{ request()->routeIs('messages.*') ? 'active' : '' }}">💬 Messagerie</a>
                <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.edit') ? 'active' : '' }}">👤 Mon profil</a>
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="logout">
                @csrf
                <button type="submit" class="btn" style="width:100%;margin-top:1rem;">Se déconnecter</button>
            </form>
        </aside>
        <div class="main-content">
            <header class="header">
                <span>@yield('page-title', 'Tableau de bord')</span>
            </header>
            <main class="main-inner">
                @if (session('status'))
                    <div class="success-message">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="error-message">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
