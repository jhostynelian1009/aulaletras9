@extends('layouts.app')

@section('title', 'Asignaciones Docentes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Asignaciones Docentes</h3>
        <p class="text-muted mb-0">Vinculación de docentes a paralelos y asignaturas</p>
    </div>
    <button class="btn btn-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#createAssignmentModal">
        <i class="bi bi-person-badge me-1"></i> Asignar Docente
    </button>
</div>

<div class="card al-card">
    <div class="card-body p-0">
        @if ($assignments->isEmpty())
            @include('components.empty-state', ['title' => 'Sin asignaciones docentes', 'message' => 'No hay docentes asignados a paralelos.'])
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Docente</th>
                            <th>Código</th>
                            <th>Asignatura</th>
                            <th>Curso / Paralelo</th>
                            <th>Año Lectivo</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($assignments as $assignment)
                            <tr>
                                <td class="fw-bold text-dark">{{ $assignment->teacher->name }}</td>
                                <td><span class="badge bg-secondary">{{ $assignment->teacher->institutional_code }}</span></td>
                                <td><span class="badge bg-primary px-3 py-2">{{ $assignment->subject->name }}</span></td>
                                <td>{{ $assignment->parallel->course->name }} — <span class="badge bg-info text-dark">{{ $assignment->parallel->name }}</span></td>
                                <td>{{ $assignment->parallel->academicYear->name }}</td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('teaching-assignments.destroy', $assignment) }}" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar Asignación" onclick="return confirm('¿Eliminar esta asignación docente?')">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-3 border-top">
                {{ $assignments->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Crear -->
<div class="modal fade" id="createAssignmentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('teaching-assignments.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Asignar Docente a Paralelo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Docente (Solo rol TEACHER)</label>
                        <select name="teacher_id" class="form-select" required>
                            <option value="">-- Seleccionar Docente --</option>
                            @foreach ($teachers as $teacher)
                                <option value="{{ $teacher->id }}">{{ $teacher->name }} ({{ $teacher->institutional_code }})</option>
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
                        <label class="form-label fw-semibold">Asignatura</label>
                        <select name="subject_id" class="form-select" required>
                            <option value="">-- Seleccionar Asignatura --</option>
                            @foreach ($subjects as $subject)
                                <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Guardar Asignación</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
