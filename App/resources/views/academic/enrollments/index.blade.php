@extends('layouts.app')

@section('title', 'Matrículas de Estudiantes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Matrículas de Estudiantes</h3>
        <p class="text-muted mb-0">Inscripción y gestión del estado de matrículas en paralelos</p>
    </div>
    <button class="btn btn-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#createEnrollmentModal">
        <i class="bi bi-card-checklist me-1"></i> Matricular Estudiante
    </button>
</div>

<div class="card al-card">
    <div class="card-body p-0">
        @if ($enrollments->isEmpty())
            @include('components.empty-state', ['title' => 'Sin matrículas', 'message' => 'No hay estudiantes matriculados en ningún paralelo.'])
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Estudiante</th>
                            <th>Código</th>
                            <th>Curso / Paralelo</th>
                            <th>Año Lectivo</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($enrollments as $enrollment)
                            <tr>
                                <td class="fw-bold text-dark">{{ $enrollment->student->name }}</td>
                                <td><span class="badge bg-secondary">{{ $enrollment->student->institutional_code }}</span></td>
                                <td>{{ $enrollment->parallel->course->name }} — <span class="badge bg-info text-dark">{{ $enrollment->parallel->name }}</span></td>
                                <td>{{ $enrollment->parallel->academicYear->name }}</td>
                                <td>
                                    @if ($enrollment->status->value === 'active')
                                        <span class="badge bg-success">ACTIVA</span>
                                    @elseif ($enrollment->status->value === 'transferred')
                                        <span class="badge bg-warning text-dark">TRASLADADO</span>
                                    @else
                                        <span class="badge bg-secondary">INACTIVA</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#statusModal{{ $enrollment->id }}">
                                        Cambiar Estado
                                    </button>

                                    <!-- Status Modal -->
                                    <div class="modal fade text-start" id="statusModal{{ $enrollment->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form method="POST" action="{{ route('enrollments.update-status', $enrollment) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Cambiar Estado de Matrícula</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">Estado de Matrícula</label>
                                                            <select name="status" class="form-select" required>
                                                                @foreach (\App\Enums\EnrollmentStatus::cases() as $st)
                                                                    <option value="{{ $st->value }}" {{ $enrollment->status->value === $st->value ? 'selected' : '' }}>
                                                                        {{ strtoupper($st->value) }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                        <button type="submit" class="btn btn-primary">Actualizar</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-3 border-top">
                {{ $enrollments->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Crear -->
<div class="modal fade" id="createEnrollmentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('enrollments.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Matricular Estudiante</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Estudiante (Solo rol STUDENT)</label>
                        <select name="student_id" class="form-select" required>
                            <option value="">-- Seleccionar Estudiante --</option>
                            @foreach ($students as $student)
                                <option value="{{ $student->id }}">{{ $student->name }} ({{ $student->institutional_code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Paralelo</label>
                        <select name="parallel_id" class="form-select" required>
                            <option value="">-- Seleccionar Paralelo --</option>
                            @foreach ($parallels as $parallel)
                                <option value="{{ $parallel->id }}">{{ $parallel->academicYear->name }} — {{ $parallel->course->name }} ({{ $parallel->name }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Estado Inicial</label>
                        <select name="status" class="form-select" required>
                            @foreach (\App\Enums\EnrollmentStatus::cases() as $st)
                                <option value="{{ $st->value }}" {{ $st->value === 'active' ? 'selected' : '' }}>
                                    {{ strtoupper($st->value) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Matricular</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
