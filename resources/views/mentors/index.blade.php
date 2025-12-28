@extends('layouts.app')

@section('content')
<div class="d-flex align-items-start justify-content-between flex-wrap gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1">Trouver un mentor</h1>
        <div class="text-secondary">Filtre par module et niveau, puis envoie une demande.</div>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('mentors.index') }}" class="row g-3 align-items-end">
            <div class="col-12 col-md-5">
                <label class="form-label">Module</label>
                <select class="form-select" name="module_id">
                    <option value="">Tous</option>
                    @foreach($modules as $m)
                        <option value="{{ $m->id }}" @selected((string)$selectedModuleId === (string)$m->id)>{{ $m->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label">Niveau</label>
                <select class="form-select" name="level">
                    <option value="">Tous</option>
                    @foreach($levels as $lvl)
                        <option value="{{ $lvl }}" @selected((string)$selectedLevel === (string)$lvl)>{{ $lvl }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-3 d-grid">
                <button class="btn btn-primary" type="submit">Filtrer</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3">
@foreach($mentors as $profile)
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between gap-3">
                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <div class="fw-bold fs-5">{{ $profile->user->name }}</div>
                            <span class="badge text-bg-secondary">{{ $profile->level }}</span>
                        </div>
                        <div class="text-secondary mt-1">{{ $profile->bio }}</div>
                        <div class="mt-2">
                            @foreach($profile->modules as $mod)
                                <span class="badge text-bg-light border me-1 mb-1">{{ $mod->name }}</span>
                            @endforeach
                        </div>
                    </div>

                    <div class="text-md-end">
                        <div class="small text-secondary">Sessions données</div>
                        <div class="fw-semibold">{{ $profile->sessions_given }}</div>
                        <div class="mt-2">
                            @php $r = (int) round($profile->avg_rating ?? 0); @endphp
                            <span class="fw-semibold">Note:</span>
                            <span class="ms-1" style="letter-spacing: 1px;">{{ str_repeat('★', $r) }}{{ str_repeat('☆', 5-$r) }}</span>
                        </div>
                        <div class="mt-3">
                            @auth
                                @if(auth()->id() !== $profile->user->id)
                                    <a class="btn btn-outline-primary" href="{{ route('help_requests.create', $profile->user) }}">Demander de l'aide</a>
                                @else
                                    <button class="btn btn-outline-secondary" disabled>Mon profil</button>
                                @endif
                            @else
                                <a class="btn btn-primary" href="{{ route('login') }}">Se connecter pour demander</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach
</div>
@endsection
