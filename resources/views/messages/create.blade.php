@extends('layouts.modern')

@section('title', 'Nouveau Message - EcoManage')
@section('page-title', 'Nouveau Message')

@push('styles')
<style>
    /* Scoped styles for the New Message form */
    .page-header { text-align:left; margin-bottom:1rem; }
    .page-header .page-title { font-size:1.6rem; color:#e2e8f0; margin-bottom:0.25rem; }
    .page-header .page-subtitle { color:#94a3b8; margin-bottom:0; }

    .form-container { max-width:780px; margin:0 auto; padding:0.5rem 0; }
    .form-group { margin-bottom:1rem; }
    .form-label { display:block; margin-bottom:0.4rem; color:#cbd5e1; font-weight:600; }
    .form-input, .form-select, .form-textarea {
        width:100%;
        padding:0.7rem 0.9rem;
        border-radius:0.6rem;
        border:1px solid rgba(255,255,255,0.06);
        background: rgba(255,255,255,0.02);
        color: #e2e8f0;
        box-sizing:border-box;
        font-size:0.98rem;
    }
    .form-select { appearance:none; }
    .form-textarea { min-height:140px; resize:vertical; }

    .form-error { color:#fca5a5; margin-top:0.35rem; font-size:0.92rem; }
    #receiverHelp { color:#94a3b8; font-size:0.9rem; }

    .card .card-title { margin-bottom:0.75rem; color:#bfdbfe; }

    .form-actions { display:flex; gap:0.75rem; align-items:center; }
    .form-actions .btn { padding:0.65rem 1rem; font-weight:700; }

    /* Tips cards */
    .card > .grid { gap:0.75rem; }

    @media (max-width:768px) {
        .form-container { padding:0; }
        .form-actions { flex-direction:column; align-items:stretch; }
        .form-actions .btn { width:100%; }
    }
</style>
@endpush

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
            <select name="receiver_id" id="receiver_id" class="form-select" aria-describedby="receiverHelp" required>
                <option value="">Sélectionnez un destinataire</option>
                @foreach($users as $user)
                    @php
                        $defaultReceiver = old('receiver_id', isset($replyData) ? ($replyData['recipient_id'] ?? null) : (request('reply_to') ?? request('reply_to')) );
                    @endphp
                    <option value="{{ $user->id }}" {{ (int)$defaultReceiver === (int)$user->id ? 'selected' : '' }}>
                        {{ $user->name }} - {{ ucfirst($user->roles->first()->name ?? 'Utilisateur') }}
                    </option>
                @endforeach
            </select>
            <div id="receiverHelp" style="color:#94a3b8;font-size:0.9rem;margin-top:0.35rem;">Choisissez la personne à qui vous souhaitez envoyer le message.</div>
            @error('receiver_id')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Sujet -->
        <div class="form-group">
            <label for="subject" class="form-label">📋 Sujet</label>
         <input type="text" name="subject" id="subject" class="form-input"
             value="{{ old('subject', isset($replyData) ? ($replyData['subject'] ?? '') : ( request('reply_subject') ? 'Re: ' . request('reply_subject') : ( request('subject') ?? '' ) ) ) }}"
             placeholder="Objet du message" aria-required="true" required>
            @error('subject')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Contenu -->
        <div class="form-group">
            <label for="content" class="form-label">💬 Message</label>
            <textarea name="content" id="content" rows="6" class="form-textarea" 
                      placeholder="Tapez votre message ici..." aria-required="true" required>{{ old('content') }}</textarea>
            <div style="color:#94a3b8;font-size:0.85rem;margin-top:0.35rem;">Minimum 10 caractères recommandés.</div>
            @error('content')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Actions -->
        <div class="form-actions" style="margin-top:1rem;">
            <button type="submit" class="btn btn-primary">
                📤 Envoyer
            </button>
            <a href="{{ route('messages.index') }}" class="btn btn-secondary">
                ↩️ Annuler
            </a>
        </div>
    </form>
</div>

<!-- Conseils -->
<div class="card">
    <h3 class="card-title">💡 Conseils</h3>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem;">
        <div style="background: linear-gradient(135deg, #3b82f6, #1d4ed8); padding: 1.25rem; border-radius: 0.5rem; color: white;">
            <h4 style="margin: 0 0 0.5rem 0; color: white;">📝 Soyez clair</h4>
            <p style="margin: 0; opacity: 0.9;">Utilisez un sujet descriptif et un message précis pour une meilleure communication.</p>
        </div>
        
        <div style="background: linear-gradient(135deg, #10b981, #059669); padding: 1.25rem; border-radius: 0.5rem; color: white;">
            <h4 style="margin: 0 0 0.5rem 0; color: white;">🤝 Soyez respectueux</h4>
            <p style="margin: 0; opacity: 0.9;">Maintenez un ton professionnel et courtois dans tous vos échanges.</p>
        </div>
        
        <div style="background: linear-gradient(135deg, #f59e0b, #d97706); padding: 1.25rem; border-radius: 0.5rem; color: white;">
            <h4 style="margin: 0 0 0.5rem 0; color: white;">⚡ Réponse rapide</h4>
            <p style="margin: 0; opacity: 0.9;">Répondez dans les 24h pour une communication efficace.</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function(){
        const textarea = document.getElementById('content');
        if (textarea) {
            const resize = () => {
                textarea.style.height = 'auto';
                textarea.style.height = Math.min(textarea.scrollHeight, 600) + 'px';
            };
            textarea.addEventListener('input', resize);
            // initial resize
            resize();
        }

        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                const receiver = document.getElementById('receiver_id') ? document.getElementById('receiver_id').value : '';
                const subject = document.getElementById('subject') ? document.getElementById('subject').value.trim() : '';
                const contentVal = textarea ? textarea.value.trim() : '';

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

                if (!contentVal || contentVal.length < 10) {
                    e.preventDefault();
                    alert('Le message doit contenir au moins 10 caractères.');
                    return;
                }
            });
        }
    })();
</script>
@endpush
