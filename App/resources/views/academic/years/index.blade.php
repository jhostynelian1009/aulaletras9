@extends('layouts.app')

@section('title', 'Años Lectivos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Años Lectivos</h3>
        <p class="text-muted mb-0">Gestión de periodos académicos institucionales</p>
    </div>
    <button class="btn btn-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#createYearModal">
        <i class="bi bi-calendar-plus me-1"></i> Registrar Año Lectivo
    </button>
</div>

<div class="card al-card">
    <div class="card-body p-0">
        @if ($years->isEmpty())
            @include('components.empty-state', ['title' => 'Sin años lectivos', 'message' => 'No hay periodos académicos registrados.'])
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nombre</th>
                            <th>Fecha Inicio</th>
                            <th>Fecha Fin</th>
                            <th>Paralelos</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($years as $year)
                            <tr>
                                <td class="fw-bold text-primary">{{ $year->name }}</td>
                                <td>{{ $year->starts_at ? $year->starts_at->format('d/m/Y') : '-' }}</td>
                                <td>{{ $year->ends_at ? $year->ends_at->format('d/m/Y') : '-' }}</td>
                                <td><span class="badge bg-secondary">{{ $year->parallels_count }} paralelos</span></td>
                                <td>
                                    @if ($year->active)
                                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Activo (Único)</span>
                                    @else
                                        <span class="badge bg-secondary">Inactivo</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('academic-years.toggle-active', $year) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm {{ $year->active ? 'btn-outline-secondary' : 'btn-outline-success' }} me-1">
                                            {{ $year->active ? 'Desactivar' : 'Establecer como Activo' }}
                                        </button>
                                    </form>

                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editYearModal{{ $year->id }}">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>

                                    <!-- Edit Modal -->
                                    <div class="modal fade text-start" id="editYearModal{{ $year->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form method="POST" action="{{ route('academic-years.update', $year) }}">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Editar Año Lectivo</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">Nombre del Año Lectivo</label>
                                                            <input type="text" name="name" class="form-control" value="{{ $year->name }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">Fecha Inicio</label>
                                                            <input type="date" name="starts_at" class="form-control" value="{{ $year->starts_at->format('Y-m-d') }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">Fecha Fin</label>
                                                            <input type="date" name="ends_at" class="form-control" value="{{ $year->ends_at->format('Y-m-d') }}" required>
                                                        </div>
                                                        <div class="form-check">
                                                            <input type="checkbox" name="active" value="1" class="form-check-input" id="actEdit{{ $year->id }}" {{ $year->active ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="actEdit{{ $year->id }}">Establecer como único año lectivo activo</label>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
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
                {{ $years->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Create Modal -->
<div class="modal fade" id="createYearModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('academic-years.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Registrar Año Lectivo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nombre del Año Lectivo</label>
                        <input type="text" name="name" class="form-control" placeholder="ej: Año Lectivo 2026-2027" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Fecha Inicio</label>
                        <input type="date" name="starts_at" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Fecha Fin</label>
                        <input type="date" name="ends_at" class="form-control" required>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="active" value="1" class="form-check-input" id="actCreate" checked>
                        <label class="form-check-label" for="actCreate">Establecer como único año lectivo activo</label>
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
