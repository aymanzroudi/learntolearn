@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between flex-wrap gap-2">
                    <div>
                        <h1 class="h4 mb-1">Devenir mentor</h1>
                        <div class="text-secondary">Renseigne ton niveau, tes modules et une courte présentation.</div>
                    </div>
                </div>

                <form method="POST" action="{{ route('mentor.become.store') }}" class="mt-3">
                    @csrf

                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label">Niveau d'études</label>
                            <select class="form-select" name="level" required>
                                <option value="">-- choisir --</option>
                                @foreach($levels as $lvl)
                                    <option value="{{ $lvl }}" @selected(old('level')===$lvl)>{{ $lvl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-8">
                            <label class="form-label">Modules (multi-sélection)</label>
                            <select class="form-select" name="module_ids[]" multiple required size="5">
                                @foreach($modules as $m)
                                    <option value="{{ $m->id }}" @selected(collect(old('module_ids', []))->contains($m->id))>{{ $m->name }}</option>
                                @endforeach
                            </select>
                            <div class="form-text">Ctrl+Click pour sélectionner plusieurs</div>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Présentation (200 caractères max)</label>
                            <input class="form-control" name="bio" maxlength="200" value="{{ old('bio') }}" required>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-3">
                        <button class="btn btn-primary" type="submit">Valider</button>
                        <a class="btn btn-outline-secondary" href="{{ route('dashboard') }}">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
