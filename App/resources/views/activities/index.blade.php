@extends('layouts.app')

@section('title', 'Actividades de Evaluación')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Actividades de Evaluación</h3>
        <p class="text-muted mb-0">Unidad: {{ $unit->title }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('units.show', $unit) }}" class="btn btn-outline-secondary">Volver a Unidad</a>
        @if (Auth::user()->role->value === 'teacher' && $unit->teachingAssignment->teacher_id === Auth::id())
            <button class="btn btn-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#createActivityModal">
                <i class="bi bi-plus-circle me-1"></i> Nueva Actividad
            </button>
        @endif
    </div>
</div>

<div class="card al-card">
    <div class="card-body p-0">
        @if ($activities->isEmpty())
            @include('components.empty-state', ['title' => 'Sin actividades registradas', 'message' => 'No existen cuestionarios ni tareas programadas para esta unidad.'])
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Título</th>
                            <th>Tipo</th>
                            <th>Puntaje Máx.</th>
                            <th>Apertura / Cierre</th>
                            <th>Intentos</th>
                            <th>Estado</th>
                            <th class="text-end">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($activities as $activity)
                            <tr>
                                <td class="fw-bold text-primary">{{ $activity->title }}</td>
                                <td>
                                    <span class="badge {{ $activity->type->value === 'quiz' ? 'bg-purple text-white' : 'bg-warning text-dark' }}">
                                        {{ strtoupper($activity->type->value) }}
                                    </span>
                                </td>
                                <td class="fw-bold text-success">{{ $activity->max_score }} pts</td>
                                <td class="small">
                                    {{ $activity->opens_at ? $activity->opens_at->format('d/m/Y H:i') : 'Inmediato' }} <br>
                                    <span class="text-muted">hasta</span> {{ $activity->due_at ? $activity->due_at->format('d/m/Y H:i') : 'Sin fecha límite' }}
                                </td>
                                <td><span class="badge bg-secondary">{{ $activity->attempts_allowed }} máximo</span></td>
                                <td>
                                    @if ($activity->status->value === 'published')
                                        <span class="badge bg-success">PUBLICADA</span>
                                    @elseif ($activity->status->value === 'closed')
                                        <span class="badge bg-danger">CERRADA</span>
                                    @else
                                        <span class="badge bg-secondary">BORRADOR</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    @if (Auth::user()->role->value === 'student')
                                        @if ($activity->type->value === 'quiz')
                                            <a href="{{ route('quizzes.attempt', $activity) }}" class="btn btn-sm btn-primary">
                                                <i class="bi bi-pencil-square me-1"></i> Resolver Cuestionario
                                            </a>
                                        @else
                                            <a href="{{ route('submissions.show', $activity) }}" class="btn btn-sm btn-warning fw-semibold text-dark">
                                                <i class="bi bi-upload me-1"></i> Entregar Tarea
                                            </a>
                                        @endif
                                    @else
                                        <a href="{{ route('activities.show', $activity) }}" class="btn btn-sm btn-outline-primary me-1" title="Gestionar Preguntas/Entregas">
                                            <i class="bi bi-gear-fill"></i> Gestionar
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<!-- Modal Crear Actividad -->
@if (Auth::user()->role->value === 'teacher' && $unit->teachingAssignment->teacher_id === Auth::id())
    <div class="modal fade" id="createActivityModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('activities.store') }}">
                    @csrf
                    <input type="hidden" name="unit_id" value="{{ $unit->id }}">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Registrar Evaluación / Actividad</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Título de la Actividad</label>
                            <input type="text" name="title" class="form-control" placeholder="ej: Cuestionario 1 sobre Figuras Literarias" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tipo de Actividad</label>
                            <select name="type" class="form-select" required>
                                <option value="quiz">Cuestionario (Quiz)</option>
                                <option value="assignment">Tarea de Entrega (Assignment)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Puntaje Máximo</label>
                            <input type="number" name="max_score" class="form-control" value="10.00" step="0.01" min="0.01" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Fecha y Hora de Apertura</label>
                            <input type="datetime-local" name="opens_at" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Fecha y Hora de Cierre (Due Date)</label>
                            <input type="datetime-local" name="due_at" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Intentos Permitidos</label>
                            <input type="number" name="attempts_allowed" class="form-control" value="1" min="1" required>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" name="allow_late_submissions" value="1" class="form-check-input" id="allowLate">
                            <label class="form-check-label" for="allowLate">Permitir entregas tardías (después de la fecha límite)</label>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Estado Inicial</label>
                            <select name="status" class="form-select" required>
                                <option value="draft">Borrador</option>
                                <option value="published" selected>Publicada</option>
                                <option value="closed">Cerrada</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary fw-semibold">Guardar Actividad</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
@endsection
