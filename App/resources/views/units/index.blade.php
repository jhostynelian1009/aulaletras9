@extends('layouts.app')

@section('title', 'Unidades Pedagógicas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Unidades Pedagógicas</h3>
        <p class="text-muted mb-0">
            {{ $assignment->subject->name }} — {{ $assignment->parallel->course->name }} ({{ $assignment->parallel->name }})
        </p>
    </div>
    @if (Auth::user()->role->value === 'teacher' && $assignment->teacher_id === Auth::id())
        <button class="btn btn-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#createUnitModal">
            <i class="bi bi-folder-plus me-1"></i> Nueva Unidad
        </button>
    @endif
</div>

<div class="row g-4">
    @if ($units->isEmpty())
        <div class="col-12">
            @include('components.empty-state', ['title' => 'Sin unidades pedagógicas', 'message' => 'No se han registrado unidades para este módulo.'])
        </div>
    @else
        @foreach ($units as $unit)
            <div class="col-md-6 col-lg-4">
                <div class="card al-card h-100 shadow-sm">
                    <div class="card-header al-card-header d-flex justify-content-between align-items-center">
                        <span class="fw-bold">Posición #{{ $unit->position }}</span>
                        <span class="badge {{ $unit->status->value === 'published' ? 'bg-success' : 'bg-secondary' }}">
                            {{ strtoupper($unit->status->value) }}
                        </span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-primary mb-2">{{ $unit->title }}</h5>
                        <p class="card-text text-muted small mb-3">{{ Str::limit($unit->description, 100, '...') }}</p>

                        <div class="d-flex gap-2 mb-3">
                            <span class="badge bg-light text-dark border"><i class="bi bi-file-text me-1"></i> {{ $unit->contents_count }} Contenidos</span>
                            <span class="badge bg-light text-dark border"><i class="bi bi-journal-check me-1"></i> {{ $unit->activities_count }} Actividades</span>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top-0 d-flex justify-content-between align-items-center pb-3 px-3">
                        <a href="{{ route('units.show', $unit) }}" class="btn btn-sm btn-outline-primary fw-semibold">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Explorar Unidad
                        </a>
                        @if (Auth::user()->role->value === 'teacher' && $assignment->teacher_id === Auth::id())
                            <form method="POST" action="{{ route('units.destroy', $unit) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar esta unidad?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    @endif
</div>

<!-- Modal Crear Unidad -->
@if (Auth::user()->role->value === 'teacher' && $assignment->teacher_id === Auth::id())
    <div class="modal fade" id="createUnitModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('units.store') }}">
                    @csrf
                    <input type="hidden" name="teaching_assignment_id" value="{{ $assignment->id }}">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Crear Unidad Pedagógica</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Título de la Unidad</label>
                            <input type="text" name="title" class="form-control" placeholder="ej: Unidad 1: Lectura Crítica" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Descripción</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Descripción de la unidad..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Posición de Orden</label>
                            <input type="number" name="position" class="form-control" value="{{ $units->count() + 1 }}" min="1" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Estado de Publicación</label>
                            <select name="status" class="form-select" required>
                                <option value="draft">Borrador</option>
                                <option value="published" selected>Publicado</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary fw-semibold">Guardar Unidad</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
@endsection
