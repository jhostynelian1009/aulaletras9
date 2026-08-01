@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Bienvenido(a), {{ $user->name }}</h3>
        <p class="text-muted mb-0">Código Institucional: <span class="badge bg-secondary">{{ $user->institutional_code }}</span> | Rol: <span class="badge badge-role-{{ $user->role->value }}">{{ strtoupper($user->role->value) }}</span></p>
    </div>
    <div>
        <span class="badge bg-primary px-3 py-2 fs-6">
            <i class="bi bi-calendar-check me-1"></i> {{ $stats['active_year'] }}
        </span>
    </div>
</div>

@if ($user->role === \App\Enums\UserRole::ADMIN)
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card al-card border-start border-primary border-4 p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Usuarios Totales</div>
                        <div class="fs-2 fw-bold text-dark">{{ $stats['users_count'] }}</div>
                    </div>
                    <div class="fs-1 text-primary"><i class="bi bi-people"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card al-card border-start border-success border-4 p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Estudiantes</div>
                        <div class="fs-2 fw-bold text-dark">{{ $stats['students_count'] }}</div>
                    </div>
                    <div class="fs-1 text-success"><i class="bi bi-mortarboard"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card al-card border-start border-info border-4 p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Docentes</div>
                        <div class="fs-2 fw-bold text-dark">{{ $stats['teachers_count'] }}</div>
                    </div>
                    <div class="fs-1 text-info"><i class="bi bi-person-badge"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card al-card border-start border-warning border-4 p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Paralelos</div>
                        <div class="fs-2 fw-bold text-dark">{{ $stats['parallels_count'] }}</div>
                    </div>
                    <div class="fs-1 text-warning"><i class="bi bi-diagram-3"></i></div>
                </div>
            </div>
        </div>
    </div>
@endif

@if ($user->role === \App\Enums\UserRole::STUDENT)
    <div class="card al-card mb-4">
        <div class="card-header al-card-header">
            <i class="bi bi-journal-bookmark-fill me-2 text-primary"></i> Mis Paralelos Matriculados
        </div>
        <div class="card-body">
            @if ($userEnrollments->isEmpty())
                @include('components.empty-state', ['title' => 'Sin matrículas activas', 'message' => 'Actualmente no tiene paralelos asignados. Contacte al administrador.'])
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Año Lectivo</th>
                                <th>Curso</th>
                                <th>Paralelo</th>
                                <th>Estado</th>
                                <th>Fecha Matrícula</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($userEnrollments as $enrollment)
                                <tr>
                                    <td>{{ $enrollment->parallel->academicYear->name }}</td>
                                    <td>{{ $enrollment->parallel->course->name }}</td>
                                    <td><span class="badge bg-info text-dark">{{ $enrollment->parallel->name }}</span></td>
                                    <td><span class="badge bg-success">{{ strtoupper($enrollment->status->value) }}</span></td>
                                    <td>{{ $enrollment->enrolled_at ? $enrollment->enrolled_at->format('d/m/Y') : '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endif

@if ($user->role === \App\Enums\UserRole::TEACHER)
    <div class="card al-card mb-4">
        <div class="card-header al-card-header">
            <i class="bi bi-person-workspace me-2 text-primary"></i> Mis Asignaciones Docentes
        </div>
        <div class="card-body">
            @if ($userAssignments->isEmpty())
                @include('components.empty-state', ['title' => 'Sin asignaciones', 'message' => 'No tiene paralelos ni asignaturas asignadas.'])
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Asignatura</th>
                                <th>Curso / Paralelo</th>
                                <th>Año Lectivo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($userAssignments as $assignment)
                                <tr>
                                    <td class="fw-semibold text-primary">{{ $assignment->subject->name }}</td>
                                    <td>{{ $assignment->parallel->course->name }} — <span class="badge bg-info text-dark">{{ $assignment->parallel->name }}</span></td>
                                    <td>{{ $assignment->parallel->academicYear->name }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endif
@endsection
