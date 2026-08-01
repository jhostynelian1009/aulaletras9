@extends('layouts.app')

@section('title', 'Asignaturas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Asignaturas</h3>
        <p class="text-muted mb-0">Gestión de materias y asignaturas del plan curricular</p>
    </div>
    <button class="btn btn-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#createSubjectModal">
        <i class="bi bi-journal-plus me-1"></i> Registrar Asignatura
    </button>
</div>

<div class="card al-card">
    <div class="card-body p-0">
        @if ($subjects->isEmpty())
            @include('components.empty-state', ['title' => 'Sin asignaturas', 'message' => 'No hay asignaturas registradas.'])
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nombre de Asignatura</th>
                            <th>Asignaciones Docentes</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($subjects as $subject)
                            <tr>
                                <td class="fw-bold text-primary">{{ $subject->name }}</td>
                                <td><span class="badge bg-secondary">{{ $subject->teaching_assignments_count }} asignaciones</span></td>
                                <td>
                                    @if ($subject->active)
                                        <span class="badge bg-success">Activa</span>
                                    @else
                                        <span class="badge bg-secondary">Inactiva</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('subjects.toggle-active', $subject) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm {{ $subject->active ? 'btn-outline-danger' : 'btn-outline-success' }} me-1">
                                            {{ $subject->active ? 'Desactivar' : 'Activar' }}
                                        </button>
                                    </form>

                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editSubjectModal{{ $subject->id }}">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>

                                    <!-- Modal Editar -->
                                    <div class="modal fade text-start" id="editSubjectModal{{ $subject->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form method="POST" action="{{ route('subjects.update', $subject) }}">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Editar Asignatura</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">Nombre</label>
                                                            <input type="text" name="name" class="form-control" value="{{ $subject->name }}" required>
                                                        </div>
                                                        <div class="form-check">
                                                            <input type="checkbox" name="active" value="1" class="form-check-input" id="subAct{{ $subject->id }}" {{ $subject->active ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="subAct{{ $subject->id }}">Asignatura Activa</label>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                        <button type="submit" class="btn btn-primary">Guardar</button>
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
                {{ $subjects->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Crear -->
<div class="modal fade" id="createSubjectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('subjects.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Registrar Asignatura</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nombre de la Asignatura</label>
                        <input type="text" name="name" class="form-control" placeholder="ej: Lengua y Literatura" required>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="active" value="1" class="form-check-input" id="subCreate" checked>
                        <label class="form-check-label" for="subCreate">Asignatura Activa</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
