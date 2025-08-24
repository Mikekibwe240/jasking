@extends('layouts.modern')

@section('title', 'Assigner un Signalement - EcoManage')
@section('page-title', 'Nouvelle Assignment')

@section('content')
<div class="page-header">
    <h2 class="page-title">🎯 Assigner un Signalement</h2>
    <p class="page-subtitle">Assignez un signalement en attente à un collecteur</p>
</div>

@if($pendingReports->count() > 0 && $collectors->count() > 0)
    <div class="card">
        <h3 class="card-title">📋 Nouvelle Assignment</h3>
        
        <form action="{{ route('collections.store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="waste_report_id" class="form-label">
                    📍 Signalement à assigner *
                </label>
                <select name="waste_report_id" id="waste_report_id" class="form-select" required>
                    <option value="">Sélectionnez un signalement</option>
                    @foreach($pendingReports as $report)
                        <option value="{{ $report->id }}" {{ old('waste_report_id') == $report->id ? 'selected' : '' }}>
                            #{{ $report->id }} - {{ $report->address }} ({{ $report->quantity }} sac(s)) - {{ $report->user->name }}
                        </option>
                    @endforeach
                @extends('layouts.modern')

                @section('title', 'Collections - legacy stub')

                @section('content')
                    {{-- Stub: legacy collections/create-fixed replaced with modern collections.create --}}
                    @includeIf('collections.create')
                @endsection
        const now = new Date();
        
        if (selectedDate <= now) {
            alert('La date programmée doit être dans le futur');
            this.value = '';
        }
    });
</script>
@endpush
