@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <h1 class="h4 mb-1">Feedback</h1>
                <div class="text-secondary">Session: <span class="fw-semibold">{{ $session->module->name }}</span> - {{ $session->scheduled_at }}</div>

                <form method="POST" action="{{ route('feedback.store', $session) }}" class="mt-3">
                    @csrf

                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label">Note (1 à 5)</label>
                            <select class="form-select" name="rating" required>
                                @for($i=1; $i<=5; $i++)
                                    <option value="{{ $i }}" @selected((string)old('rating')===(string)$i)>{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Problème résolu ?</label>
                            <select class="form-select" name="resolution" required>
                                <option value="yes" @selected(old('resolution')==='yes')>Oui</option>
                                <option value="partial" @selected(old('resolution')==='partial')>Partiellement</option>
                                <option value="no" @selected(old('resolution')==='no')>Non</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Commentaire (optionnel)</label>
                            <textarea class="form-control" name="comment">{{ old('comment') }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-3">
                        <button class="btn btn-primary" type="submit">Envoyer</button>
                        <a class="btn btn-outline-secondary" href="{{ route('sessions.show', $session) }}">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
