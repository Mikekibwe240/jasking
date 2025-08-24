@extends('layouts.modern')

@section('title', 'Messages - EcoManage')
@section('page-title', 'Messages')

@section('content')
<div class="page-header">
    <h2 class="page-title">💬 Messages</h2>
    <p class="page-subtitle">Gérez vos conversations et communications</p>
</div>

<!-- Actions -->
<div class="mb-6">
    <a href="{{ route('messages.create') }}" class="btn btn-primary">
        ➕ Nouveau Message
    </a>
</div>

<!-- Statistiques rapides -->
<div class="grid grid-cols-2 mb-6">
    <div class="card text-center">
        <div style="font-size: 2rem; font-weight: 700; color: #3b82f6; margin-bottom: 0.5rem;">
            {{ $receivedMessages->count() }}
        </div>
        <div style="color: #94a3b8;">Messages reçus</div>
    </div>
    <div class="card text-center">
        <div style="font-size: 2rem; font-weight: 700; color: #10b981; margin-bottom: 0.5rem;">
            {{ $sentMessages->count() }}
        </div>
        <div style="color: #94a3b8;">Messages envoyés</div>
    </div>
</div>

<!-- Messages reçus -->
<div class="card">
    <h3 class="card-title">📥 Messages Reçus ({{ $receivedMessages->count() }})</h3>
    
    @if($receivedMessages->count() > 0)
        <div class="space-y-4">
            @foreach($receivedMessages as $message)
                <div style="background: linear-gradient(135deg, #1e293b, #334155); border: 1px solid #475569; border-radius: 0.5rem; padding: 1.5rem;">
                    <div style="display: flex; justify-content: between; align-items: start; margin-bottom: 1rem;">
                        <div style="flex: 1;">
                            <h4 style="color: #e2e8f0; margin: 0 0 0.5rem 0;">
                                {{ $message->subject ?? 'Sans sujet' }}
                            </h4>
                            <p style="color: #94a3b8; font-size: 0.875rem; margin: 0;">
                                De : <strong style="color: #cbd5e1;">{{ $message->sender->name }}</strong>
                                • {{ $message->created_at->format('d/m/Y à H:i') }}
                            </p>
                        </div>
                        @if($message->read_at)
                            <span style="background: #10b981; color: white; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.75rem;">
                                Lu
                            </span>
                        @else
                            <span style="background: #f59e0b; color: white; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.75rem;">
                                Non lu
                            </span>
                        @endif
                    </div>
                    
                    <p style="color: #cbd5e1; margin: 1rem 0; line-height: 1.5;">
                        {{ Str::limit($message->content, 200) }}
                    </p>
                    
                    <div style="display: flex; gap: 0.5rem;">
                        <a href="{{ route('messages.show', $message) }}" class="btn btn-primary" style="font-size: 0.875rem; padding: 0.5rem 1rem;">
                            👁️ Lire
                        </a>
                        <a href="{{ route('messages.reply', $message) }}" class="btn btn-secondary" style="font-size: 0.875rem; padding: 0.5rem 1rem;">
                            ↩️ Répondre
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center" style="padding: 3rem; color: #94a3b8;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">📭</div>
            <h3 style="color: #e2e8f0; margin-bottom: 0.5rem;">Aucun message reçu</h3>
            <p>Vous n'avez encore reçu aucun message.</p>
        </div>
    @endif
</div>

<!-- Messages envoyés -->
<div class="card">
    <h3 class="card-title">📤 Messages Envoyés ({{ $sentMessages->count() }})</h3>
    
    @if($sentMessages->count() > 0)
        <div class="space-y-4">
            @foreach($sentMessages as $message)
                <div style="background: linear-gradient(135deg, #1e293b, #334155); border: 1px solid #475569; border-radius: 0.5rem; padding: 1.5rem;">
                    <div style="display: flex; justify-content: between; align-items: start; margin-bottom: 1rem;">
                        <div style="flex: 1;">
                            <h4 style="color: #e2e8f0; margin: 0 0 0.5rem 0;">
                                {{ $message->subject ?? 'Sans sujet' }}
                            </h4>
                            <p style="color: #94a3b8; font-size: 0.875rem; margin: 0;">
                                À : <strong style="color: #cbd5e1;">{{ $message->receiver->name }}</strong>
                                • {{ $message->created_at->format('d/m/Y à H:i') }}
                            </p>
                        </div>
                        @if($message->read_at)
                            <span style="background: #10b981; color: white; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.75rem;">
                                Lu le {{ $message->read_at->format('d/m/Y') }}
                            </span>
                        @else
                            <span style="background: #6b7280; color: white; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.75rem;">
                                Non lu
                            </span>
                        @endif
                    </div>
                    
                    <p style="color: #cbd5e1; margin: 1rem 0; line-height: 1.5;">
                        {{ Str::limit($message->content, 200) }}
                    </p>
                    
                    <div style="display: flex; gap: 0.5rem;">
                        <a href="{{ route('messages.show', $message) }}" class="btn btn-primary" style="font-size: 0.875rem; padding: 0.5rem 1rem;">
                            👁️ Voir
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center" style="padding: 3rem; color: #94a3b8;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">📤</div>
            <h3 style="color: #e2e8f0; margin-bottom: 0.5rem;">Aucun message envoyé</h3>
            <p>Vous n'avez encore envoyé aucun message.</p>
            <a href="{{ route('messages.create') }}" class="btn btn-primary" style="margin-top: 1rem;">
                ➕ Envoyer votre premier message
            </a>
        </div>
    @endif
</div>
@endsection
