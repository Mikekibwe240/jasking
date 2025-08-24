@extends('layouts.modern')

@section('title', 'Messages - Jasking Waste Management')

@section('page-title', 'Messages')

@push('styles')
    <style>
        /* Styles limits à la page messages pour éviter d'écraser le layout moderne */
        .messages-page .messages-section { background: rgba(255,255,255,0.03); border-radius: 0.75rem; padding: 0; overflow: hidden; }
        .messages-page .section-header { padding: 1rem 1.25rem; font-weight:600; }
        .messages-page {
            display: block;
        }
        .messages-page .action-buttons { margin-bottom: 1rem; display:flex; gap:0.75rem; }
        .messages-page .nav-tabs { display:flex; gap:0.5rem; margin-bottom:1rem; }
        .messages-page .grid { display:grid; grid-template-columns: 1fr; gap:1rem; }
        .messages-page .card.message-card { padding:1rem; }
        .messages-page .message-item { display:block; }
        .messages-page .message-header { display:flex; justify-content:space-between; align-items:center; gap:1rem; margin-bottom:0.5rem; }
        .messages-page .message-subject { font-weight:700; color:#bfdbfe; margin-bottom:0.25rem; }
        .messages-page .message-content { color:#cbd5e1; }
        .messages-page .badge { background: rgba(255,255,255,0.04); color:#cbd5e1; padding:0.25rem 0.5rem; border-radius:999px; font-weight:600; }
        .messages-page .badge-new { background: linear-gradient(135deg,#10b981,#059669); color:white; }
        @media(min-width:900px) { .messages-page .grid { grid-template-columns: 1fr 420px; } }
        @media (max-width:768px) { .messages-page .message-list { max-height: 40vh; } }
    </style>
@endpush

@section('content')
<div class="page-content messages-page">
    @if(session('success'))
        <div class="success-message" id="messages-success">
            <div style="flex:1">✅ {{ session('success') }}</div>
            <button type="button" onclick="document.getElementById('messages-success').style.display='none'" class="btn btn-secondary" style="margin-left:1rem;padding:0.4rem 0.6rem;">Fermer</button>
        </div>
    @endif

    <div class="action-buttons">
        <a href="{{ route('messages.create') }}" class="btn btn-primary">
            ✉️ Nouveau Message
        </a>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">
            ← Retour au Dashboard
        </a>
    </div>

    <form method="GET" action="{{ route('messages.index') }}" style="display:flex;gap:0.75rem;align-items:center;margin-bottom:1rem;flex-wrap:wrap;">
        <div style="flex:1;min-width:220px;">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher par sujet, contenu ou nom/email" style="width:100%;padding:0.6rem 0.75rem;border-radius:0.5rem;border:1px solid rgba(255,255,255,0.06);background:transparent;color:#e2e8f0;" />
        </div>
        <label style="display:flex;align-items:center;gap:0.5rem;color:#94a3b8;font-size:0.95rem;">
            <input type="checkbox" name="unread" value="1" {{ request('unread') == '1' ? 'checked' : '' }} /> Non lus
        </label>
        <div style="display:flex;gap:0.5rem;">
            <button type="submit" class="btn btn-primary">🔎 Rechercher</button>
            <a href="{{ route('messages.index') }}" class="btn btn-secondary">Réinitialiser</a>
        </div>
    </form>

    <div class="nav-tabs">
        <div class="nav-tab active" onclick="switchTab('received')">
            📥 Messages Reçus ({{ $receivedMessages->total() }})
        </div>
        <div class="nav-tab" onclick="switchTab('sent')">
            📤 Messages Envoyés ({{ $sentMessages->total() }})
        </div>
    </div>

    <!-- Messages Reçus -->
    <div id="received-tab" class="tab-content active">
        <div class="messages-section">
        <div class="section-header" style="display:flex;justify-content:space-between;align-items:center;padding:0.75rem 1rem;">
            <div style="display:flex;align-items:center;gap:0.5rem;"><span>📥</span><strong style="font-size:1.05rem;">Messages Reçus</strong></div>
            <div style="color:#94a3b8;font-size:0.95rem;">Total: {{ $receivedMessages->total() ?? 0 }}</div>
            </div>
            <div class="message-list grid">
                @if($receivedMessages->count() > 0)
                    @foreach($receivedMessages as $message)
                        <div class="card message-card">
                            <div class="message-item {{ $message->created_at->diffInHours(now()) < 24 ? 'message-new' : '' }}">
                                <div class="message-header">
                                    <div style="display:flex;align-items:center;gap:0.75rem;">
                                        <div style="width:44px;height:44px;border-radius:50%;background:linear-gradient(135deg,#3b82f6,#8b5cf6);display:flex;align-items:center;justify-content:center;color:white;font-weight:700;">{{ strtoupper(substr($message->sender->name,0,1)) }}</div>
                                        <div>
                                            <div style="font-weight:700;color:#e2e8f0;">{{ $message->sender->name }}</div>
                                            <div style="font-size:0.85rem;color:#94a3b8;">{{ $message->sender->email }}</div>
                                        </div>
                                    </div>
                                    <div style="text-align:right;">
                                        <div style="font-size:0.85rem;color:#94a3b8;">{{ $message->created_at->format('d/m/Y à H:i') }}</div>
                                        @if($message->created_at->diffInHours(now()) < 24)
                                            <div class="badge badge-new" style="margin-top:6px;">NOUVEAU</div>
                                        @endif
                                    </div>
                                </div>
                                @if($message->subject)
                                    <div class="message-subject">{{ $message->subject }}</div>
                                @endif
                                <div class="message-content">{{ Str::limit($message->content, 250) }}</div>
                                <div class="message-meta" style="margin-top:0.75rem;display:flex;align-items:center;gap:0.75rem;justify-content:space-between;">
                                    <div style="color:#94a3b8;font-size:0.9rem;">De: {{ $message->sender->email }}</div>
                                    <div>
                                        @if($message->waste_report_id)
                                            <span class="badge">📋 Rapport #{{ $message->waste_report_id }}</span>
                                        @endif
                                        <a href="{{ route('messages.reply', $message->id) }}" class="btn btn-primary" style="margin-left:0.75rem;">↩️ Répondre</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    <div style="grid-column:1 / -1;display:flex;justify-content:center;margin-top:0.5rem;">
                        {{ $receivedMessages->appends(request()->except('received_page'))->links() }}
                    </div>
                @else
                    <div class="empty-state" style="padding:2rem;text-align:center;color:#94a3b8;">
                        <div class="empty-icon" style="font-size:2.5rem;">📭</div>
                        <h3 style="margin-top:0.5rem;color:#e2e8f0;">Aucun message reçu</h3>
                        <p style="margin-top:0.25rem;">Vous n'avez pas encore reçu de messages.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Messages Envoyés -->
    <div id="sent-tab" class="tab-content">
        <div class="messages-section">
            <div class="section-header">
                📤 Messages Envoyés
            </div>
            <div class="message-list">
                @if($sentMessages->count() > 0)
                    @foreach($sentMessages as $message)
                        <div class="card message-card">
                            <div class="message-item">
                                <div class="message-header">
                                    <div>
                                        <div style="font-weight:700;color:#e2e8f0;">À: {{ $message->receiver->name }}</div>
                                        <div style="font-size:0.85rem;color:#94a3b8;">{{ $message->receiver->email }}</div>
                                    </div>
                                    <div style="text-align:right;color:#94a3b8;">{{ $message->created_at->format('d/m/Y à H:i') }}</div>
                                </div>
                                @if($message->subject)
                                    <div class="message-subject">{{ $message->subject }}</div>
                                @endif
                                <div class="message-content">{{ Str::limit($message->content, 250) }}</div>
                                <div class="message-meta" style="margin-top:0.75rem;display:flex;align-items:center;gap:0.75rem;justify-content:space-between;">
                                    <div style="color:#94a3b8;font-size:0.9rem;">À: {{ $message->receiver->email }}</div>
                                    <div>
                                        @if($message->waste_report_id)
                                            <span class="badge">📋 Rapport #{{ $message->waste_report_id }}</span>
                                        @endif
                                        {{-- New message: prefill recipient when clicked from a sent message item (reply_to param) --}}
                                        <a href="{{ route('messages.create') }}?reply_to={{ $message->receiver->id }}&reply_subject={{ urlencode($message->subject) }}" class="btn btn-secondary" style="margin-left:0.75rem;">✉️ Nouveau</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    <div style="display:flex;justify-content:center;margin-top:0.5rem;">
                        {{ $sentMessages->appends(request()->except('sent_page'))->links() }}
                    </div>
                @else
                    <div class="empty-state" style="padding:2rem;text-align:center;color:#94a3b8;">
                        <div class="empty-icon" style="font-size:2.5rem;">📤</div>
                        <h3 style="margin-top:0.5rem;color:#e2e8f0;">Aucun message envoyé</h3>
                        <p style="margin-top:0.25rem;">Vous n'avez pas encore envoyé de messages.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('custom_js')
<script>
    (function(){
        const el = document.getElementById('messages-success');
        if (el) {
            setTimeout(() => { el.style.display = 'none'; }, 5000);
        }

        function switchTab(tabName) {
            // Masquer tous les onglets
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            // Désactiver tous les boutons d'onglet
            document.querySelectorAll('.nav-tab').forEach(tab => {
                tab.classList.remove('active');
            });
            // Activer l'onglet sélectionné
            document.getElementById(tabName + '-tab').classList.add('active');
            event.target.classList.add('active');
        }

        // expose for inline onclick
        window.switchTab = switchTab;
    })();
</script>
@endsection
