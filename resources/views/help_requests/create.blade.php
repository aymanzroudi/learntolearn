@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-9">
        <div class="card shadow-sm">
            <div class="card-body">
                <h1 class="h4 mb-1">Demande d'aide</h1>
                <div class="text-secondary">Mentor: <span class="fw-semibold">{{ $mentor->name }}</span></div>

                <form method="POST" action="{{ route('help_requests.store', $mentor) }}" class="mt-3">
                    @csrf

                    <div class="row g-3">
                        <div class="col-12 col-md-7">
                            <label class="form-label">Module</label>
                            <select class="form-select" name="module_id" required>
                                <option value="">-- choisir --</option>
                                @foreach($modules as $m)
                                    <option value="{{ $m->id }}" @selected((string)old('module_id') === (string)$m->id)>{{ $m->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-5">
                            <label class="form-label">Type</label>
                            <select class="form-select" name="type" required>
                                <option value="online" @selected(old('type')==='online')>En ligne</option>
                                <option value="presential" @selected(old('type')==='presential')>Présentiel</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Date et heure proposée</label>
                            <input class="form-control" type="datetime-local" name="proposed_at" value="{{ old('proposed_at') }}" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Difficulté (min 20 caractères)</label>
                            <textarea class="form-control" name="difficulty_description" minlength="20" required>{{ old('difficulty_description') }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-3">
                        <button class="btn btn-primary" type="submit">Envoyer la demande</button>
                        <a class="btn btn-outline-secondary" href="{{ route('mentors.index') }}">Retour</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
