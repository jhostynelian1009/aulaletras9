@extends('layouts.app')

@section('title', 'Progreso de Contenidos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Progreso de Contenidos</h3>
        <p class="text-muted mb-0">Paralelo: {{ $parallel->course->name }} — {{ $parallel->name }} ({{ $parallel->academicYear->name }})</p>
    </div>
</div>

<div class="card al-card">
    <div class="card-body p-0">
        @if ($studentsProgress->isEmpty())
            @include('components.empty-state', ['title' => 'Sin datos de progreso', 'message' => 'No hay estudiantes matriculados en este paralelo.'])
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Estudiante</th>
                            <th>Código</th>
                            <th>Porcentaje de Progreso</th>
                            <th>Barra de Avance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($studentsProgress as $item)
                            <tr>
                                <td class="fw-bold text-dark">{{ $item['student']->name }}</td>
                                <td><span class="badge bg-secondary">{{ $item['student']->institutional_code }}</span></td>
                                <td><span class="badge bg-primary px-3 py-2 fs-6">{{ $item['percentage'] }}%</span></td>
                                <td style="width: 40%;">
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: {{ $item['percentage'] }}%;" aria-valuenow="{{ $item['percentage'] }}" aria-valuemin="0" aria-valuemax="100">
                                            {{ $item['percentage'] }}%
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
