<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
    <title>Nouveau Message - EcoManage</title>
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
            max-width: 600px;
            margin: 0 auto;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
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
            min-height: 120px;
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
            margin-bottom: 1rem;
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
            <a href="/messages" class="nav-item active">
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
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h1 class="header-title">✉️ Nouveau Message</h1>
        </div>
        
        <div class="content">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif
            
            <div class="card">
                <form action="{{ route('messages.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="form-group">
                        <label for="receiver_id" class="form-label">👤 Destinataire</label>
                        <select name="receiver_id" id="receiver_id" class="form-select" required>
                            <option value="">Sélectionnez un destinataire</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ (old('receiver_id') == $user->id || request('reply_to') == $user->id) ? 'selected' : '' }}>
                                    {{ $user->name }} - {{ ucfirst($user->roles->first()->name ?? 'Utilisateur') }}
                                </option>
                            @endforeach
                        </select>
                        @error('receiver_id')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="subject" class="form-label">📋 Sujet</label>
                        <input type="text" name="subject" id="subject" class="form-input" 
                               value="{{ old('subject', request('subject')) }}" 
                               placeholder="Objet du message" required>
                        @error('subject')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="content" class="form-label">💬 Message</label>
                        <textarea name="content" id="content" class="form-textarea" 
                                  placeholder="Tapez votre message ici..." required>{{ old('content') }}</textarea>
                        @error('content')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="attachment" class="form-label">📎 Pièce jointe (optionnel)</label>
                        <input type="file" name="attachment" id="attachment" class="form-input" 
                               accept=".jpeg,.jpg,.png,.pdf,.doc,.docx">
                        <small style="color: #94a3b8; font-size: 0.875rem;">
                            Formats autorisés: JPEG, PNG, PDF, DOC, DOCX (max 5MB)
                        </small>
                        @error('attachment')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            📤 Envoyer le Message
                        </button>
                        <a href="/messages" class="btn btn-secondary">
                            Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
