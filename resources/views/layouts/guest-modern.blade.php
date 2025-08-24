<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EcoManage')</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, sans-serif; background: linear-gradient(135deg,#0f172a 0%,#1e293b 100%); color:#e2e8f0; min-height:100vh; }
        .guest-wrapper { display:flex; align-items:center; justify-content:center; min-height:100vh; padding:2rem; }
        .guest-card { width:100%; max-width:540px; background: linear-gradient(135deg,#0f172a,#111827); border:1px solid #334155; border-radius:12px; padding:2rem; }
        .brand { text-align:center; margin-bottom:1rem; }
        .brand .logo { font-size:1.6rem; font-weight:800; background:linear-gradient(135deg,#3b82f6,#1d4ed8); -webkit-background-clip:text; background-clip:text; -webkit-text-fill-color:transparent; }
        .brand .subtitle { color:#94a3b8; margin-top:0.25rem; }
        .form-group { margin-bottom:1rem; }
        .form-label { display:block; margin-bottom:0.35rem; color:#cbd5e1; }
        .form-input { width:100%; padding:0.65rem 0.85rem; border-radius:8px; border:1px solid #334155; background:rgba(255,255,255,0.02); color:#e2e8f0; }
        .btn { display:inline-block; background:linear-gradient(135deg,#3b82f6,#1d4ed8); color:white; padding:0.65rem 1rem; border-radius:8px; border:none; cursor:pointer; font-weight:700; }
        .muted { color:#94a3b8; font-size:0.95rem; }
        .links { margin-top:1rem; display:flex; justify-content:space-between; align-items:center; }
        .small-link { color:#3b82f6; text-decoration:none; }
        .error-message{ background:#fee2e2; color:#dc2626; padding:0.75rem; border-radius:0.5rem; margin-bottom:1rem; }
    </style>
    @stack('styles')
</head>
<body>
    <div class="guest-wrapper">
        <div class="guest-card">
            <div class="brand">
                <div class="logo">🌱 EcoManage</div>
                <div class="subtitle">Système de gestion des déchets</div>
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

            @yield('content')
            <div style="margin-top:1rem; text-align:center; color:#94a3b8; font-size:0.95rem;">Besoin d'un compte ? <a href="{{ route('register') }}" class="small-link">S'enregistrer</a></div>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
