@extends('layouts.app')

@section('title', 'Cursos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Cursos</h3>
        <p class="text-muted mb-0">Gestión de niveles de Educación General Básica</p>
    </div>
    <button class="btn btn-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#createCourseModal">
        <i class="bi bi-plus-circle me-1"></i> Registrar Curso
    </button>
</div>

<div class="card al-card">
    <div class="card-body p-0">
        @if ($courses->isEmpty())
            @include('components.empty-state', ['title' => 'Sin cursos', 'message' => 'No hay cursos registrados.'])
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nombre del Curso</th>
                            <th>Nivel</th>
                            <th>Paralelos</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($courses as $course)
                            <tr>
                                <td class="fw-bold text-primary">{{ $course->name }}</td>
                                <td><span class="badge bg-info text-dark">Nivel {{ $course->level }}</span></td>
                                <td><span class="badge bg-secondary">{{ $course->parallels_count }} paralelos</span></td>
                                <td>
                                    @if ($course->active)
                                        <span class="badge bg-success">Activo</span>
                                    @else
                                        <span class="badge bg-secondary">Inactivo</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('courses.toggle-active', $course) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm {{ $course->active ? 'btn-outline-danger' : 'btn-outline-success' }} me-1">
                                            {{ $course->active ? 'Desactivar' : 'Activar' }}
                                        </button>
                                    </form>

                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editCourseModal{{ $course->id }}">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>

                                    <!-- Edit Modal -->
                                    <div class="modal fade text-start" id="editCourseModal{{ $course->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form method="POST" action="{{ route('courses.update', $course) }}">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Editar Curso</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">Nombre del Curso</label>
                                                            <input type="text" name="name" class="form-control" value="{{ $course->name }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">Nivel</label>
                                                            <input type="text" name="level" class="form-control" value="{{ $course->level }}" required>
                                                        </div>
                                                        <div class="form-check">
                                                            <input type="checkbox" name="active" value="1" class="form-check-input" id="crsAct{{ $course->id }}" {{ $course->active ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="crsAct{{ $course->id }}">Curso Activo</label>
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
                {{ $courses->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Create Modal -->
<div class="modal fade" id="createCourseModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('courses.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Registrar Curso</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nombre del Curso</label>
                        <input type="text" name="name" class="form-control" placeholder="ej: Noveno de EGB" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nivel</label>
                        <input type="text" name="level" class="form-control" value="9" required>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="active" value="1" class="form-check-input" id="crsCreate" checked>
                        <label class="form-check-label" for="crsCreate">Curso Activo</label>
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
