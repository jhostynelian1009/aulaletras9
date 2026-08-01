@extends('layouts.app')

@section('title', 'Notas y Progreso Consolidado')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Notas y Calificaciones Consolidadas</h3>
        <p class="text-muted mb-0">Consolidado de cuestionarios y tareas evaluadas</p>
    </div>
</div>

@if ($user->role->value === 'student')
    <div class="card al-card mb-4">
        <div class="card-header al-card-header">
            <i class="bi bi-journal-check me-2 text-primary"></i> Mi Cuadro de Calificaciones
        </div>
        <div class="card-body p-0">
            @if (empty($grades))
                @include('components.empty-state', ['title' => 'Sin evaluaciones registradas', 'message' => 'Aún no posee cuestionarios o tareas calificados.'])
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Actividad</th>
                                <th>Tipo</th>
                                <th>Nota Obt.</th>
                                <th>Máximo</th>
                                <th>Porcentaje</th>
                                <th>Estado</th>
                                <th>Fecha</th>
                                <th>Retroalimentación</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($grades as $g)
                                <tr>
                                    <td class="fw-bold text-primary">{{ $g['activity'] }}</td>
                                    <td><span class="badge bg-secondary">{{ $g['type'] }}</span></td>
                                    <td class="fw-bold fs-6 {{ $g['score'] !== null ? 'text-success' : 'text-muted' }}">
                                        {{ $g['score'] !== null ? number_format($g['score'], 2) : '—' }}
                                    </td>
                                    <td>{{ number_format($g['max_score'], 2) }}</td>
                                    <td>
                                        @if ($g['percentage'] !== null)
                                            <span class="badge bg-info text-dark">{{ $g['percentage'] }}%</span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($g['status'] === 'Completado' || $g['status'] === 'Calificado')
                                            <span class="badge bg-success">{{ $g['status'] }}</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $g['status'] }}</span>
                                        @endif
                                    </td>
                                    <td class="small">{{ $g['date'] }}</td>
                                    <td class="small text-muted">{{ $g['feedback'] ?: 'Sin comentarios' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@else
    <!-- Docente / Admin / Rector -->
    <div class="card al-card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('grades.index') }}" class="row g-3 align-items-center">
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Seleccionar Asignación Docente / Paralelo:</label>
                    <select name="assignment_id" class="form-select" onchange="this.form.submit()">
                        @foreach ($assignments as $asg)
                            <option value="{{ $asg->id }}" {{ isset($selectedAssignment) && $selectedAssignment->id === $asg->id ? 'selected' : '' }}>
                                {{ $asg->parallel->course->name }} — {{ $asg->parallel->name }} | {{ $asg->subject->name }} (Docente: {{ $asg->teacher->name }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>
    </div>

    @if (empty($studentsGrades))
        @include('components.empty-state', ['title' => 'Sin calificaciones', 'message' => 'No hay estudiantes inscritos en el paralelo seleccionado.'])
    @else
        @foreach ($studentsGrades as $sg)
            <div class="card al-card mb-3">
                <div class="card-header al-card-header bg-light d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-dark"><i class="bi bi-person me-1"></i> {{ $sg['student']->name }} ({{ $sg['student']->institutional_code }})</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Actividad</th>
                                    <th>Tipo</th>
                                    <th>Nota</th>
                                    <th>Máximo</th>
                                    <th>Porcentaje</th>
                                    <th>Estado</th>
                                    <th>Retroalimentación</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($sg['grades'] as $g)
                                    <tr>
                                        <td class="fw-bold">{{ $g['activity'] }}</td>
                                        <td>{{ $g['type'] }}</td>
                                        <td class="fw-bold {{ $g['score'] !== null ? 'text-success' : 'text-muted' }}">
                                            {{ $g['score'] !== null ? number_format($g['score'], 2) : '—' }}
                                        </td>
                                        <td>{{ number_format($g['max_score'], 2) }}</td>
                                        <td>{{ $g['percentage'] !== null ? $g['percentage'] . '%' : '—' }}</td>
                                        <td><span class="badge bg-secondary">{{ $g['status'] }}</span></td>
                                        <td>{{ $g['feedback'] ?: '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endforeach
    @endif
@endif
@endsection
