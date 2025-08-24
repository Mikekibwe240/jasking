<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
    <title>Mon Profil - EcoManage</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        :root {
            --sidebar-width: 280px;
        }
        
        body { 
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; 
            background-color: #0f172a; 
            color: #e2e8f0;
            line-height: 1.6;
        }
        
        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            border-right: 1px solid #334155;
            z-index: 50;
            overflow-y: auto;
        }
        
        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid #334155;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.25rem;
            font-weight: 700;
            color: #3b82f6;
            text-decoration: none;
        }
        
        .nav-menu {
            padding: 1.5rem 0;
        }
        
        .nav-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.5rem;
            color: #94a3b8;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        
        .nav-item:hover, .nav-item.active {
            background-color: #1e293b;
            color: #3b82f6;
            border-left-color: #3b82f6;
        }
        
        .nav-icon {
            width: 20px;
            height: 20px;
            font-size: 1.25rem;
        }
        
        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }
        
        .header {
            background: #1e293b;
            border-bottom: 1px solid #334155;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #e2e8f0;
        }
        
        .content {
            padding: 2rem;
        }
        
        .card {
            background: linear-gradient(135deg, #1e293b, #0f172a);
            border: 1px solid #334155;
            border-radius: 1rem;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }
        
        .card-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #e2e8f0;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            display: block;
            color: #e2e8f0;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }
        
        .form-input, .form-select, .form-textarea {
            width: 100%;
            padding: 0.75rem 1rem;
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 0.5rem;
            color: #e2e8f0;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        .form-textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 0.5rem;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1rem;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
            transform: translateY(-1px);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #64748b, #475569);
            color: white;
        }
        
        .btn-secondary:hover {
            background: linear-gradient(135deg, #475569, #334155);
            transform: translateY(-1px);
        }
        
        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }
        
        .form-error {
            color: #ef4444;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid #10b981;
            color: #10b981;
        }
        
        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid #ef4444;
            color: #ef4444;
        }
        
        .user-avatar {
            display: flex;
            align-items: center;
            gap: 2rem;
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: #1e293b;
            border-radius: 0.5rem;
            border: 1px solid #334155;
        }
        
        .avatar {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 2rem;
        }
        
        .user-info h4 {
            color: #e2e8f0;
            margin: 0 0 0.5rem 0;
            font-size: 1.5rem;
        }
        
        .user-info p {
            color: #94a3b8;
            margin: 0 0 0.25rem 0;
        }
        
        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            background: #3b82f6;
            color: white;
            border-radius: 1rem;
            font-size: 0.875rem;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <a href="/dashboard" class="logo">
                <span>🌱</span>
                <span>EcoManage</span>
            </a>
        </div>
        
        <nav class="nav-menu">
            <a href="/dashboard" class="nav-item">
                <span class="nav-icon">🏠</span>
                <span>Tableau de bord</span>
            </a>
            <a href="/messages" class="nav-item">
                <span class="nav-icon">💬</span>
                <span>Messages</span>
            </a>
            <a href="/collections" class="nav-item">
                <span class="nav-icon">📋</span>
                <span>Collectes</span>
            </a>
            <a href="/admin/waste-reports" class="nav-item">
                <span class="nav-icon">📊</span>
                <span>Signalements</span>
            </a>
            <a href="/profile" class="nav-item active">
                <span class="nav-icon">👤</span>
                <span>Mon Profil</span>
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h1 class="header-title">👤 Mon Profil</h1>
        </div>
        
        <div class="content">
            @if(session('success'))
                <div class="alert alert-success">
                    ✅ {{ session('success') }}
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-error">
                    ❌ {{ session('error') }}
                </div>
            @endif
            
            @if($errors->updatePassword->any())
                <div class="alert alert-error">
                    ❌ Erreur lors de la mise à jour du mot de passe:
                    <ul style="margin: 0.5rem 0 0 1rem;">
                        @foreach($errors->updatePassword->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <!-- Informations du Profil -->
            <div class="card">
                <h3 class="card-title">📋 Informations Personnelles</h3>
                
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PATCH')
                    
                    <!-- Avatar et informations de base -->
                    <div class="user-avatar">
                        <div class="avatar">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div class="user-info">
                            <h4>{{ auth()->user()->name }}</h4>
                            <p>{{ auth()->user()->email }}</p>
                            <p>
                                <span class="status-badge">
                                    {{ ucfirst(auth()->user()->roles->first()->name ?? 'Utilisateur') }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <!-- Nom -->
                    <div class="form-group">
                        <label for="name" class="form-label">👤 Nom Complet</label>
                        <input type="text" name="name" id="name" class="form-input" 
                               value="{{ old('name', auth()->user()->name) }}" required>
                        @error('name')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label for="email" class="form-label">📧 Adresse Email</label>
                        <input type="email" name="email" id="email" class="form-input" 
                               value="{{ old('email', auth()->user()->email) }}" required>
                        @error('email')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Téléphone -->
                    <div class="form-group">
                        <label for="phone" class="form-label">📱 Téléphone</label>
                        <input type="tel" name="phone" id="phone" class="form-input" 
                               value="{{ old('phone', auth()->user()->phone) }}" 
                               placeholder="+243 900 000 000">
                        @error('phone')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Adresse -->
                    <div class="form-group">
                        <label for="address" class="form-label">🏠 Adresse</label>
                        <textarea name="address" id="address" rows="3" class="form-textarea" 
                                  placeholder="Votre adresse complète">{{ old('address', auth()->user()->address) }}</textarea>
                        @error('address')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Actions -->
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            💾 Sauvegarder les Modifications
                        </button>
                        <a href="/dashboard" class="btn btn-secondary">
                            ↩️ Retour au Dashboard
                        </a>
                    </div>
                </form>
            </div>
            
            <!-- Changer le Mot de Passe -->
            <div class="card">
                <h3 class="card-title">🔒 Changer le Mot de Passe</h3>
                
                <form action="{{ route('password.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <!-- Mot de passe actuel -->
                    <div class="form-group">
                        <label for="current_password" class="form-label">🔐 Mot de Passe Actuel</label>
                        <input type="password" name="current_password" id="current_password" class="form-input" required>
                        @error('current_password', 'updatePassword')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Nouveau mot de passe -->
                    <div class="form-group">
                        <label for="password" class="form-label">🔑 Nouveau Mot de Passe</label>
                        <input type="password" name="password" id="password" class="form-input" required>
                        @error('password', 'updatePassword')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Confirmation du nouveau mot de passe -->
                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">🔑 Confirmer le Nouveau Mot de Passe</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-input" required>
                        @error('password_confirmation', 'updatePassword')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Actions -->
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            🔒 Changer le Mot de Passe
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
