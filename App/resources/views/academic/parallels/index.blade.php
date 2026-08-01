@extends('layouts.app')

@section('title', 'Paralelos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Paralelos</h3>
        <p class="text-muted mb-0">Gestión de secciones y paralelos por curso y año lectivo</p>
    </div>
    <button class="btn btn-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#createParallelModal">
        <i class="bi bi-diagram-3 me-1"></i> Registrar Paralelo
    </button>
</div>

<div class="card al-card">
    <div class="card-body p-0">
        @if ($parallels->isEmpty())
            @include('components.empty-state', ['title' => 'Sin paralelos', 'message' => 'No hay paralelos registrados.'])
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Año Lectivo</th>
                            <th>Curso</th>
                            <th>Nombre Paralelo</th>
                            <th>Matriculados</th>
                            <th>Asignaciones</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($parallels as $parallel)
                            <tr>
                                <td>{{ $parallel->academicYear->name }}</td>
                                <td>{{ $parallel->course->name }}</td>
                                <td class="fw-bold text-primary"><span class="badge bg-primary px-3 py-2">{{ $parallel->name }}</span></td>
                                <td><span class="badge bg-success">{{ $parallel->enrollments_count }} estudiantes</span></td>
                                <td><span class="badge bg-info text-dark">{{ $parallel->teaching_assignments_count }} docentes</span></td>
                                <td>
                                    @if ($parallel->active)
                                        <span class="badge bg-success">Activo</span>
                                    @else
                                        <span class="badge bg-secondary">Inactivo</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('parallels.toggle-active', $parallel) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm {{ $parallel->active ? 'btn-outline-danger' : 'btn-outline-success' }} me-1">
                                            {{ $parallel->active ? 'Desactivar' : 'Activar' }}
                                        </button>
                                    </form>

                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editParallelModal{{ $parallel->id }}">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>

                                    <!-- Edit Modal -->
                                    <div class="modal fade text-start" id="editParallelModal{{ $parallel->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form method="POST" action="{{ route('parallels.update', $parallel) }}">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Editar Paralelo</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">Año Lectivo</label>
                                                            <select name="academic_year_id" class="form-select" required>
                                                                @foreach ($academicYears as $year)
                                                                    <option value="{{ $year->id }}" {{ $parallel->academic_year_id == $year->id ? 'selected' : '' }}>{{ $year->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">Curso</label>
                                                            <select name="course_id" class="form-select" required>
                                                                @foreach ($courses as $course)
                                                                    <option value="{{ $course->id }}" {{ $parallel->course_id == $course->id ? 'selected' : '' }}>{{ $course->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">Nombre del Paralelo</label>
                                                            <input type="text" name="name" class="form-control" value="{{ $parallel->name }}" required>
                                                        </div>
                                                        <div class="form-check">
                                                            <input type="checkbox" name="active" value="1" class="form-check-input" id="parAct{{ $parallel->id }}" {{ $parallel->active ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="parAct{{ $parallel->id }}">Paralelo Activo</label>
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
                {{ $parallels->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Create Modal -->
<div class="modal fade" id="createParallelModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('parallels.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Registrar Paralelo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Año Lectivo</label>
                        <select name="academic_year_id" class="form-select" required>
                            <option value="">-- Seleccionar Año Lectivo --</option>
                            @foreach ($academicYears as $year)
                                <option value="{{ $year->id }}">{{ $year->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Curso</label>
                        <select name="course_id" class="form-select" required>
                            <option value="">-- Seleccionar Curso --</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nombre del Paralelo</label>
                        <input type="text" name="name" class="form-control" placeholder="ej: Noveno A" required>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="active" value="1" class="form-check-input" id="parCreate" checked>
                        <label class="form-check-label" for="parCreate">Paralelo Activo</label>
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
