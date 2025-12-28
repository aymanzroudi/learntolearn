@extends('layouts.app')

@section('content')
<div class="d-flex align-items-start justify-content-between flex-wrap gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1">Demandes en attente</h1>
        <div class="text-secondary">Accepte pour planifier une session, ou refuse.</div>
    </div>
</div>

@forelse($requests as $req)
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between gap-3 flex-wrap">
                <div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <div class="fw-semibold">{{ $req->mentee->name }}</div>
                        <span class="badge text-bg-light border">{{ $req->module->name }}</span>
                        <span class="badge text-bg-secondary">{{ $req->type }}</span>
                    </div>
                    <div class="text-secondary mt-2">{{ $req->difficulty_description }}</div>
                    <div class="small text-secondary mt-2">Proposé: {{ $req->proposed_at }}</div>
                </div>

                <div class="d-flex align-items-start gap-2">
                    <form method="POST" action="{{ route('mentor.requests.accept', $req) }}">
                        @csrf
                        <button class="btn btn-success" type="submit">Accepter</button>
                    </form>
                    <form method="POST" action="{{ route('mentor.requests.refuse', $req) }}">
                        @csrf
                        <button class="btn btn-outline-danger" type="submit">Refuser</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="alert alert-info">Aucune demande en attente.</div>
@endforelse
@endsection
