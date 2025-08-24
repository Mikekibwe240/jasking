<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
    <title>Messages - EcoManage</title>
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
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }
        
        .card-header {
            border-bottom: 1px solid #334155;
            padding-bottom: 1rem;
            margin-bottom: 1rem;
        }
        
        .card-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #e2e8f0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .message-item {
            padding: 1rem;
            background: rgba(30, 41, 59, 0.5);
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            border-left: 3px solid #3b82f6;
        }
        
        .message-sender {
            font-weight: 600;
            color: #3b82f6;
            margin-bottom: 0.5rem;
        }
        
        .message-content {
            color: #cbd5e1;
            line-height: 1.5;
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
        
        .empty-state {
            text-align: center;
            color: #64748b;
            padding: 2rem;
            font-style: italic;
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
            <h1 class="header-title">💬 Messages</h1>
            <a href="/messages/create" class="btn btn-primary">
                ✉️ Nouveau Message
            </a>
        </div>
        
        <div class="content">
            <!-- Messages Reçus -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">
                        📩 Messages Reçus ({{ $receivedMessages->count() }})
                    </h2>
                </div>
                
                @if($receivedMessages->count() > 0)
                    @foreach($receivedMessages as $message)
                        <div class="message-item">
                            <div class="message-sender">De: {{ $message->sender->name }}</div>
                            <div class="message-content">{{ $message->content }}</div>
                        </div>
                    @endforeach
                @else
                    <div class="empty-state">
                        Aucun message reçu pour le moment
                    </div>
                @endif
            </div>
            
            <!-- Messages Envoyés -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">
                        📤 Messages Envoyés ({{ $sentMessages->count() }})
                    </h2>
                </div>
                
                @if($sentMessages->count() > 0)
                    @foreach($sentMessages as $message)
                        <div class="message-item">
                            <div class="message-sender">À: {{ $message->receiver->name }}</div>
                            <div class="message-content">{{ $message->content }}</div>
                        </div>
                    @endforeach
                @else
                    <div class="empty-state">
                        Aucun message envoyé pour le moment
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
