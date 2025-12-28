@extends('layouts.app')

@section('content')
<div class="d-flex align-items-start justify-content-between flex-wrap gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1">Mes sessions</h1>
        <div class="text-secondary">Toutes les sessions où tu es mentor ou mentoré.</div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Module</th>
                        <th>Date</th>
                        <th>Mentor</th>
                        <th>Mentoré</th>
                        <th>Statut</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sessions as $s)
                        <tr>
                            <td class="fw-semibold">{{ $s->module->name }}</td>
                            <td>{{ $s->scheduled_at }}</td>
                            <td>{{ $s->mentor->name }}</td>
                            <td>{{ $s->mentee->name }}</td>
                            <td>
                                @php
                                    $badge = 'secondary';
                                    if ($s->status === 'planned') $badge = 'primary';
                                    if ($s->status === 'completed') $badge = 'success';
                                @endphp
                                <span class="badge text-bg-{{ $badge }}">{{ $s->status }}</span>
                            </td>
                            <td class="text-end">
                                <a class="btn btn-outline-primary btn-sm" href="{{ route('sessions.show', $s) }}">Voir</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
