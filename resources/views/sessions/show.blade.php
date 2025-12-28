@extends('layouts.app')

@section('content')
<div class="d-flex align-items-start justify-content-between flex-wrap gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1">Détails session</h1>
        <div class="text-secondary">Module: <span class="fw-semibold">{{ $session->module->name }}</span></div>
    </div>
    <div class="d-flex align-items-center gap-2">
        @php
            $badge = 'secondary';
            if ($session->status === 'planned') $badge = 'primary';
            if ($session->status === 'completed') $badge = 'success';
        @endphp
        <span class="badge text-bg-{{ $badge }}">{{ $session->status }}</span>
        <a class="btn btn-outline-secondary btn-sm" href="{{ route('sessions.index') }}">Retour</a>
    </div>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <div class="text-secondary small">Date</div>
                <div class="fw-semibold">{{ $session->scheduled_at }}</div>
            </div>
            <div class="col-12 col-md-6">
                <div class="text-secondary small">Type</div>
                <div class="fw-semibold">{{ $session->type }}</div>
            </div>
            <div class="col-12">
                <div class="text-secondary small">Participants</div>
                <div class="fw-semibold">Mentor: {{ $session->mentor->name }} | Mentoré: {{ $session->mentee->name }}</div>
            </div>
        </div>
    </div>
</div>

@if(auth()->id() === $session->mentor_id && $session->status !== 'completed')
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h2 class="h5">Marquer comme terminée</h2>
            <form method="POST" action="{{ route('sessions.complete', $session) }}" class="mt-3">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Commentaire du mentor (optionnel)</label>
                    <textarea class="form-control" name="mentor_comment">{{ old('mentor_comment') }}</textarea>
                </div>
                <button class="btn btn-success" type="submit">Terminer (+10 points)</button>
            </form>
        </div>
    </div>
@endif

@if($session->status === 'completed')
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h2 class="h5">Compte-rendu mentor</h2>
            <div class="text-secondary">{{ $session->mentor_comment ?: 'Aucun commentaire.' }}</div>
        </div>
    </div>

    @if(auth()->id() === $session->mentee_id)
        @if($session->feedback)
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h5">Mon feedback</h2>
                    <div class="d-flex gap-3 flex-wrap mt-2">
                        <div><span class="text-secondary">Note:</span> <span class="fw-semibold">{{ $session->feedback->rating }}/5</span></div>
                        <div><span class="text-secondary">Résolution:</span> <span class="fw-semibold">{{ $session->feedback->resolution }}</span></div>
                    </div>
                    <div class="text-secondary mt-2">{{ $session->feedback->comment ?: '—' }}</div>
                </div>
            </div>
        @else
            <div class="card shadow-sm">
                <div class="card-body d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <div class="fw-semibold">Feedback</div>
                        <div class="text-secondary">Note ton mentor et indique si ton problème est résolu.</div>
                    </div>
                    <a class="btn btn-primary" href="{{ route('feedback.create', $session) }}">Donner un feedback</a>
                </div>
            </div>
        @endif
    @endif
@endif
@endsection
