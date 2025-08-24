@extends('layouts.modern')

@section('title', 'Nouveau Message - EcoManage')
@section('page-title', 'Nouveau Message')

@section('content')
<div class="page-header">
    <h2 class="page-title">✉️ Nouveau Message</h2>
    <p class="page-subtitle">Envoyez un message à un autre utilisateur</p>
</div>

<div class="card">
    <h3 class="card-title">📝 Rédiger un Message</h3>
    
    <form action="{{ route('messages.store') }}" method="POST" class="form-container">
        @csrf
        
        <!-- Destinataire -->
        <div class="form-group">
            <label for="receiver_id" class="form-label">👤 Destinataire</label>
            <select name="receiver_id" id="receiver_id" class="form-select" required>
                <option value="">Sélectionnez un destinataire</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ request('reply_to') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} - {{ ucfirst($user->roles->first()->name ?? 'Utilisateur') }}
                    </option>
                @endforeach
            </select>
            @error('receiver_id')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Sujet -->
        <div class="form-group">
            <label for="subject" class="form-label">📋 Sujet</label>
            <input type="text" name="subject" id="subject" class="form-input" 
                   value="{{ old('subject', request('reply_subject') ? 'Re: ' . request('reply_subject') : '') }}" 
                   placeholder="Objet du message" required>
            @error('subject')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Contenu -->
        <div class="form-group">
            <label for="content" class="form-label">💬 Message</label>
            <textarea name="content" id="content" rows="8" class="form-textarea" 
                      placeholder="Tapez votre message ici..." required>{{ old('content') }}</textarea>
            @error('content')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Actions -->
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                📤 Envoyer le Message
            </button>
            <a href="{{ route('messages.index') }}" class="btn btn-secondary">
                ↩️ Retour
            </a>
        </div>
    </form>
</div>

<!-- Conseils -->
<div class="card">
    <h3 class="card-title">💡 Conseils</h3>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1rem;">
        <div style="background: linear-gradient(135deg, #3b82f6, #1d4ed8); padding: 1.5rem; border-radius: 0.5rem; color: white;">
            <h4 style="margin: 0 0 0.5rem 0; color: white;">📝 Soyez clair</h4>
            <p style="margin: 0; opacity: 0.9;">Utilisez un sujet descriptif et un message précis pour une meilleure communication.</p>
        </div>
        
        <div style="background: linear-gradient(135deg, #10b981, #059669); padding: 1.5rem; border-radius: 0.5rem; color: white;">
            <h4 style="margin: 0 0 0.5rem 0; color: white;">🤝 Soyez respectueux</h4>
            <p style="margin: 0; opacity: 0.9;">Maintenez un ton professionnel et courtois dans tous vos échanges.</p>
        </div>
        
        <div style="background: linear-gradient(135deg, #f59e0b, #d97706); padding: 1.5rem; border-radius: 0.5rem; color: white;">
            <h4 style="margin: 0 0 0.5rem 0; color: white;">⚡ Réponse rapide</h4>
            <p style="margin: 0; opacity: 0.9;">Répondez dans les 24h pour une communication efficace.</p>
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
        const receiver = document.getElementById('receiver_id').value;
        const subject = document.getElementById('subject').value.trim();
        const content = document.getElementById('content').value.trim();
        
        if (!receiver) {
            e.preventDefault();
            alert('Veuillez sélectionner un destinataire.');
            return;
        }
        
        if (!subject) {
            e.preventDefault();
            alert('Veuillez saisir un sujet.');
            return;
        }
        
        if (!content) {
            e.preventDefault();
            alert('Veuillez saisir un message.');
            return;
        }
        
        if (content.length < 10) {
            e.preventDefault();
            alert('Le message doit contenir au moins 10 caractères.');
            return;
        }
    });
</script>
@endpush
