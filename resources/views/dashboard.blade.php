@extends('layouts.app')

@section('content')
<div class="d-flex align-items-start justify-content-between flex-wrap gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1">Dashboard</h1>
        <div class="text-secondary">Statistiques et suivi de tes sessions.</div>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <h2 class="h5 mb-0">Mentor</h2>
                    @if($mentorProfile)
                        <span class="badge text-bg-success">Actif</span>
                    @else
                        <span class="badge text-bg-secondary">Non mentor</span>
                    @endif
                </div>

                @if ($mentorProfile)
                    <div class="row text-center mt-3">
                        <div class="col-4">
                            <div class="text-secondary small">Sessions</div>
                            <div class="fs-4 fw-semibold">{{ $mentorStats['sessions_given'] }}</div>
                        </div>
                        <div class="col-4">
                            <div class="text-secondary small">Note moyenne</div>
                            <div class="fs-4 fw-semibold">{{ $mentorStats['avg_rating'] ? number_format($mentorStats['avg_rating'], 2) : 'N/A' }}</div>
                        </div>
                        <div class="col-4">
                            <div class="text-secondary small">Points</div>
                            <div class="fs-4 fw-semibold">{{ $mentorStats['points'] }}</div>
                        </div>
                    </div>
                @else
                    <p class="text-secondary mt-3 mb-3">Tu peux proposer ton aide et gagner des points en animant des sessions.</p>
                    <a class="btn btn-primary" href="{{ route('mentor.become') }}">Devenir mentor</a>
                @endif
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h2 class="h5 mb-3">Mentoré</h2>
                <div class="row text-center">
                    <div class="col-6">
                        <div class="text-secondary small">Sessions suivies</div>
                        <div class="fs-4 fw-semibold">{{ $menteeStats['sessions_followed'] }}</div>
                    </div>
                    <div class="col-6">
                        <div class="text-secondary small">Modules</div>
                        <div class="fs-4 fw-semibold">{{ $menteeStats['sessions_by_module']->count() }}</div>
                    </div>
                </div>

                <hr>

                <div class="fw-semibold mb-2">Sessions par module</div>
                @if($menteeStats['sessions_by_module']->isEmpty())
                    <div class="text-secondary">Aucune session terminée pour le moment.</div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach($menteeStats['sessions_by_module'] as $row)
                            <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div>{{ $row->module?->name ?? 'Module' }}</div>
                                <span class="badge text-bg-light border">{{ $row->total }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
