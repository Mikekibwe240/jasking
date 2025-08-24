@extends('layouts.modern')

@section('title', 'Répondre - EcoManage')
@section('page-title', 'Répondre au Message')

@section('content')
<div class="page-header">
    <h2 class="page-title">↩️ Répondre au Message</h2>
    <p class="page-subtitle">Répondez à {{ $originalMessage->sender->name }}</p>
</div>

<!-- Message Original -->
<div class="card">
    <h3 class="card-title">📬 Message Original</h3>
    
    <div style="background: #1e293b; border: 1px solid #334155; border-radius: 0.5rem; padding: 1.5rem; margin-bottom: 1.5rem;">
        <div style="display: flex; justify-content: between; align-items: start; margin-bottom: 1rem;">
            <div>
                <h4 style="color: #e2e8f0; margin: 0 0 0.5rem 0; font-size: 1.1rem;">
                    {{ $originalMessage->subject }}
                </h4>
                <div style="color: #94a3b8; font-size: 0.875rem;">
                    De: {{ $originalMessage->sender->name }} • {{ $originalMessage->created_at->format('d/m/Y H:i') }}
                </div>
            </div>
            <span class="status-badge status-assigned">Original</span>
        </div>
        
        <div style="color: #e2e8f0; line-height: 1.6; border-left: 3px solid #3b82f6; padding-left: 1rem; margin-left: 1rem;">
            {{ $originalMessage->content }}
        </div>
    </div>
</div>

<!-- Formulaire de Réponse -->
<div class="card">
    <h3 class="card-title">✍️ Votre Réponse</h3>
    
    <form action="{{ route('messages.store') }}" method="POST" class="form-container">
        @csrf
        <input type="hidden" name="receiver_id" value="{{ $originalMessage->sender_id }}">
        <input type="hidden" name="original_message_id" value="{{ $originalMessage->id }}">
        
        <!-- Sujet (pré-rempli) -->
        <div class="form-group">
            <label for="subject" class="form-label">📋 Sujet</label>
            <input type="text" name="subject" id="subject" class="form-input" 
                   value="{{ old('subject', 'Re: ' . $originalMessage->subject) }}" 
                   placeholder="Sujet de la réponse" required>
            @error('subject')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Contenu de la réponse -->
        <div class="form-group">
            <label for="content" class="form-label">💬 Votre Message</label>
            <textarea name="content" id="content" rows="8" class="form-textarea" 
                      placeholder="Tapez votre réponse ici..." required>{{ old('content') }}</textarea>
            @error('content')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Actions -->
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                📤 Envoyer la Réponse
            </button>
            <a href="{{ route('messages.index') }}" class="btn btn-secondary">
                ↩️ Retour aux Messages
            </a>
        </div>
    </form>
</div>

<!-- Informations sur le Destinataire -->
<div class="card">
    <h3 class="card-title">👤 Destinataire</h3>
    
    <div style="display: flex; align-items: center; gap: 1rem; padding: 1rem; background: #1e293b; border-radius: 0.5rem; border: 1px solid #334155;">
        <div style="width: 48px; height: 48px; background: linear-gradient(135deg, #3b82f6, #1d4ed8); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 1.2rem;">
            {{ strtoupper(substr($originalMessage->sender->name, 0, 1)) }}
        </div>
        <div>
            <h4 style="color: #e2e8f0; margin: 0 0 0.25rem 0;">{{ $originalMessage->sender->name }}</h4>
            <p style="color: #94a3b8; margin: 0; font-size: 0.875rem;">
                {{ ucfirst($originalMessage->sender->roles->first()->name ?? 'Utilisateur') }}
            </p>
            @if($originalMessage->sender->email)
                <p style="color: #94a3b8; margin: 0; font-size: 0.875rem;">
                    📧 {{ $originalMessage->sender->email }}
                </p>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto-resize textarea
    document.getElementById('content').addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = this.scrollHeight + 'px';
    });

    // Form validation
    document.querySelector('form').addEventListener('submit', function(e) {
        const subject = document.getElementById('subject').value.trim();
        const content = document.getElementById('content').value.trim();
        
        if (!subject) {
            e.preventDefault();
            alert('Veuillez saisir un sujet.');
            return;
        }
        
        if (!content) {
            e.preventDefault();
            alert('Veuillez saisir une réponse.');
            return;
        }
        
        if (content.length < 10) {
            e.preventDefault();
            alert('La réponse doit contenir au moins 10 caractères.');
            return;
        }
    });

    // Focus sur le textarea au chargement
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('content').focus();
    });
</script>
@endpush
