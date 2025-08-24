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
        .layout { display: flex; min-height: 100vh; }
        .sidebar {
            width: 250px;
            background: linear-gradient(135deg, #1e293b, #0f172a);
            border-right: 1px solid #334155;
            display: flex;
            flex-direction: column;
            padding: 2.5rem 1.5rem; /* plus d'espace autour de la sidebar */
        }
    .logo { text-align: center; margin-bottom: 2.5rem; }
        .logo-text {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
        }
        .logo-subtitle { color: #94a3b8; font-size: 0.9rem; }
    .sidebar-nav { display: flex; flex-direction: column; gap: 1.5rem; margin-top: 2.25rem; }
        .sidebar-link {
            color: #e2e8f0;
            text-decoration: none;
            font-size: 1rem;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            transition: background 0.2s, color 0.2s;
        }
        .sidebar-link.active, .sidebar-link:hover {
            background: #1e293b;
            color: #3b82f6;
        }
        .main { flex: 1; display: flex; flex-direction: column; }
        .header {
            background: #1e293b;
            border-bottom: 1px solid #334155;
            padding: 1.75rem 2.5rem 1.25rem 2.5rem; /* plus d'espace au header */
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .header-title {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .user-menu { display: flex; align-items: center; gap: 1rem; }
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
        .logout-btn {
            background: #ef4444;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            text-decoration: none;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        .logout-btn:hover { background: #dc2626; }
        .main-content {
            flex: 1;
            padding: 2.5rem; /* espace interne pour éviter que le contenu colle au header/sidebar */
        }
        .page-content {
            padding: 2.5rem;
        }

        /* Espace entre sidebar et main */
        .layout { display: flex; min-height: 100vh; column-gap: 1.5rem; }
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
        .btn, .btn-primary, .btn-secondary, .btn-success, .btn-warning, .btn-danger {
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
            margin-bottom: 0.5rem;
        }
        .btn:hover, .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.4);
        }
        .btn-secondary { background: linear-gradient(135deg, #64748b, #475569); }
        .btn-success { background: linear-gradient(135deg, #10b981, #059669); }
        .btn-warning { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .btn-danger { background: linear-gradient(135deg, #ef4444, #dc2626); }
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
        /* Responsive */
        @media (max-width: 1024px) {
            .sidebar { width: 100px; padding: 1rem 0.5rem; }
            .logo-text { font-size: 1rem; }
        }
        @media (max-width: 768px) {
            .sidebar { position: fixed; left: 0; top: 0; height: 100vh; z-index: 100; transform: translateX(-100%); transition: transform 0.3s; }
            .main-content { margin-left: 0; }
            .header { padding: 1rem; }
        }
        .mobile-menu-btn { display: none; background: #3b82f6; color: white; border: none; padding: 0.5rem; border-radius: 0.5rem; cursor: pointer; }
        @media (max-width: 768px) { .mobile-menu-btn { display: block; } }
    </style>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
    <!-- Tailwind CSS CDN for utility classes used in views (development convenience) -->
    <script src="https://cdn.tailwindcss.com"></script>
    @stack('styles')
</head>
<body>
    @php
        // Considérer plusieurs routes publiques (login, register, password, verification) comme pages invitées
        $isGuestRoute = request()->routeIs('login')
            || request()->routeIs('register')
            || request()->routeIs('password.request')
            || request()->routeIs('password.email')
            || request()->routeIs('password.reset')
            || request()->routeIs('verification.notice')
            || request()->routeIs('verification.verify')
            || request()->is('login')
            || request()->is('register')
            || request()->is('password*')
            || request()->is('verification*');
    @endphp

    @if(Auth::check() && !$isGuestRoute)
    <div class="layout">
        <aside class="sidebar" id="sidebar">
            <div class="logo">
                <span class="logo-text">🌱 EcoManage</span>
                <span class="logo-subtitle">Gestion des Déchets</span>
            </div>
            <nav class="sidebar-nav">
                <a href="{{ route('dashboard') }}" class="sidebar-link{{ request()->routeIs('dashboard') ? ' active' : '' }}">Tableau de bord</a>

                {{-- Les collecteurs voient 'Collectes' au lieu de 'Signalements' --}}
                @if(auth()->user()->hasRole('collector'))
                    <a href="{{ route('collections.index') }}" class="sidebar-link{{ request()->is('collections*') ? ' active' : '' }}">Collectes</a>
                @else
                    <a href="{{ route('waste-reports.index') }}" class="sidebar-link{{ request()->is('waste-reports*') ? ' active' : '' }}">Signalements</a>
                @endif

                {{-- Pour les admins afficher Collections et Utilisateurs --}}
                @if(auth()->user()->hasRole('admin'))
                    <a href="{{ route('collections.index') }}" class="sidebar-link{{ request()->is('collections*') ? ' active' : '' }}">Collectes</a>
                    <a href="{{ route('users.index') }}" class="sidebar-link{{ request()->is('users*') ? ' active' : '' }}">Utilisateurs</a>
                @else
                    {{-- si ce n'est pas un collecteur, afficher le lien Collections quand la permission existe (éviter duplication pour les collecteurs) --}}
                    @unless(auth()->user()->hasRole('collector'))
                        @can('voir collections')
                            <a href="{{ route('collections.index') }}" class="sidebar-link{{ request()->is('collections*') ? ' active' : '' }}">Collectes</a>
                        @endcan
                    @endunless
                @endif

                <a href="{{ route('messages.index') }}" class="sidebar-link{{ request()->is('messages*') ? ' active' : '' }}">Messages</a>
                <a href="{{ route('profile.edit') }}" class="sidebar-link{{ request()->is('profile*') ? ' active' : '' }}">Profil</a>
            </nav>
        </aside>
        <div class="main">
            <header class="header">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <button class="mobile-menu-btn" onclick="toggleSidebar()">☰</button>
                    <h1 class="header-title">@yield('page-title', 'EcoManage')</h1>
                </div>
                <div class="user-menu">
                    <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                    <span>{{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="logout-btn">Déconnexion</button>
                    </form>
                </div>
            </header>
            <main class="main-content">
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
    @else
    <div style="min-height:100vh;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
        <div class="login-container">
            <div class="login-logo">
                <span class="login-logo-text">🌱 EcoManage</span>
                <span class="login-logo-subtitle">Système de Gestion des Déchets</span>
            </div>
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
            {{ $slot }}
            <div class="divider" style="text-align:center;margin:1.5rem 0;position:relative;color:#64748b;font-size:0.875rem;">
                <span style="background:linear-gradient(135deg, #1e293b, #0f172a);padding:0 1rem;position:relative;z-index:2;">ou utilisez les comptes de test</span>
            </div>
            <div class="test-accounts" style="background:#0f172a;border:1px solid #334155;border-radius:0.5rem;padding:1rem;margin-top:1rem;">
                <h4 style="color:#3b82f6;font-size:0.875rem;font-weight:600;margin-bottom:0.75rem;">Comptes de test</h4>
                <div class="test-account" style="display:flex;justify-content:space-between;align-items:center;padding:0.5rem;margin-bottom:0.5rem;background:#1e293b;border-radius:0.25rem;font-size:0.75rem;">
                    <span class="test-account-info">admin@example.com</span>
                    <span class="test-account-role" style="color:#94a3b8;font-style:italic;">Admin</span>
                </div>
                <div class="test-account" style="display:flex;justify-content:space-between;align-items:center;padding:0.5rem;margin-bottom:0.5rem;background:#1e293b;border-radius:0.25rem;font-size:0.75rem;">
                    <span class="test-account-info">collector@example.com</span>
                    <span class="test-account-role" style="color:#94a3b8;font-style:italic;">Collecteur</span>
                </div>
                <div class="test-account" style="display:flex;justify-content:space-between;align-items:center;padding:0.5rem;margin-bottom:0.5rem;background:#1e293b;border-radius:0.25rem;font-size:0.75rem;">
                    <span class="test-account-info">user@example.com</span>
                    <span class="test-account-role" style="color:#94a3b8;font-style:italic;">Utilisateur</span>
                </div>
                <div class="text-center mt-2 text-slate-400">Mot de passe : <span class="font-bold">password</span></div>
            </div>
        </div>
    </div>
    @endif
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.style.transform = sidebar.style.transform === 'translateX(0px)' ? 'translateX(-100%)' : 'translateX(0px)';
        }
        document.addEventListener('DOMContentLoaded', function() {
            if (window.innerWidth <= 768) {
                document.querySelectorAll('.sidebar-link').forEach(item => {
                    item.addEventListener('click', () => {
                        setTimeout(() => {
                            document.getElementById('sidebar').style.transform = 'translateX(-100%)';
                        }, 100);
                    });
                });
            }
        });
    </script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    @stack('scripts')
</body>
</html>
