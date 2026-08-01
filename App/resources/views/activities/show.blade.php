@extends('layouts.app')

@section('title', 'Gestionar Actividad')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <span class="badge {{ $activity->type->value === 'quiz' ? 'bg-purple text-white' : 'bg-warning text-dark' }} mb-1">
            {{ strtoupper($activity->type->value) }}
        </span>
        <h3 class="fw-bold text-primary mb-1">{{ $activity->title }}</h3>
        <p class="text-muted mb-0">Puntaje Máximo: <span class="badge bg-success">{{ $activity->max_score }} pts</span> | Estado: <span class="badge bg-info text-dark">{{ strtoupper($activity->status->value) }}</span></p>
    </div>
    <a href="{{ route('activities.index', $activity->unit_id) }}" class="btn btn-outline-secondary">Volver a Actividades</a>
</div>

@if ($activity->type->value === 'quiz')
    <!-- Preguntas del Cuestionario -->
    <div class="card al-card mb-4">
        <div class="card-header al-card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-question-circle me-2 text-primary"></i> Banco de Preguntas</span>
            @if (Auth::user()->role->value === 'teacher' && $activity->unit->teachingAssignment->teacher_id === Auth::id())
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#createQuestionModal">
                    <i class="bi bi-plus-lg me-1"></i> Agregar Pregunta
                </button>
            @endif
        </div>
        <div class="card-body p-0">
            @if ($activity->questions->isEmpty())
                @include('components.empty-state', ['title' => 'Sin preguntas', 'message' => 'Este cuestionario no posee preguntas registradas.'])
            @else
                <div class="list-group list-group-flush">
                    @foreach ($activity->questions as $q)
                        <div class="list-group-item p-3">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <span class="badge bg-secondary me-2">#{{ $q->position }}</span>
                                    <span class="badge bg-info text-dark me-2">{{ strtoupper($q->type->value) }}</span>
                                    <span class="fw-bold fs-6">{{ $q->prompt }}</span>
                                </div>
                                <div>
                                    <span class="badge bg-success me-2">{{ $q->points }} pts</span>
                                    @if (Auth::user()->role->value === 'teacher' && $activity->unit->teachingAssignment->teacher_id === Auth::id())
                                        <form method="POST" action="{{ route('questions.destroy', $q) }}" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar esta pregunta?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>

                            @if ($q->type->value === 'fill_blank')
                                <div class="small text-muted mt-1">
                                    Texto esperado: <code class="bg-light px-2 py-1 rounded text-danger">{{ $q->correct_text }}</code>
                                </div>
                            @else
                                <ul class="list-group list-group-flush mt-2 small">
                                    @foreach ($q->options as $opt)
                                        <li class="list-group-item d-flex justify-content-between align-items-center py-1">
                                            <span>{{ $opt->text }}</span>
                                            @if ($opt->is_correct)
                                                <span class="badge bg-success"><i class="bi bi-check-lg me-1"></i> Correcta</span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Modal Crear Pregunta -->
    @if (Auth::user()->role->value === 'teacher' && $activity->unit->teachingAssignment->teacher_id === Auth::id())
        <div class="modal fade" id="createQuestionModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form method="POST" action="{{ route('questions.store') }}">
                        @csrf
                        <input type="hidden" name="activity_id" value="{{ $activity->id }}">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold">Agregar Pregunta al Cuestionario</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Enunciado de la Pregunta</label>
                                <textarea name="prompt" class="form-control" rows="2" placeholder="ej: ¿Cuál es el núcleo del sujeto?" required></textarea>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Tipo de Pregunta</label>
                                    <select name="type" class="form-select" id="qTypeSelect" required>
                                        <option value="single_choice">Opción Única (Single Choice)</option>
                                        <option value="multiple_choice">Opción Múltiple (Multiple Choice)</option>
                                        <option value="true_false">Verdadero / Falso</option>
                                        <option value="fill_blank">Completar Espacio (Fill in the Blank)</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">Puntaje</label>
                                    <input type="number" name="points" class="form-control" value="2.50" step="0.01" min="0.01" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">Posición</label>
                                    <input type="number" name="position" class="form-control" value="{{ $activity->questions->count() + 1 }}" min="1" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Texto Correcto Esperado (Solo para Completar Espacio)</label>
                                <input type="text" name="correct_text" class="form-control" placeholder="ej: Sustantivo">
                            </div>

                            <hr>
                            <h6 class="fw-bold mb-2">Opciones de Respuesta (Para Opción Única, Múltiple o V/F)</h6>

                            @for ($i = 0; $i < 4; $i++)
                                <div class="row g-2 mb-2 align-items-center">
                                    <div class="col-md-9">
                                        <input type="text" name="options[{{ $i }}][text]" class="form-control form-control-sm" placeholder="Opción {{ $i + 1 }}">
                                    </div>
                                    <div class="col-md-3 form-check ms-2">
                                        <input type="checkbox" name="options[{{ $i }}][is_correct]" value="1" class="form-check-input" id="optCheck{{ $i }}">
                                        <label class="form-check-label small fw-semibold" for="optCheck{{ $i }}">Es Correcta</label>
                                    </div>
                                </div>
                            @endfor
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary fw-semibold">Guardar Pregunta</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@else
    <!-- Entregas de Tarea -->
    <div class="card al-card">
        <div class="card-header al-card-header">
            <i class="bi bi-file-earmark-arrow-up me-2 text-primary"></i> Entregas de Estudiantes
        </div>
        <div class="card-body p-0">
            @php
                $submissions = \App\Models\AssignmentSubmission::with('student')->where('activity_id', $activity->id)->get();
            @endphp
            @if ($submissions->isEmpty())
                @include('components.empty-state', ['title' => 'Sin entregas recibidas', 'message' => 'Ningún estudiante ha enviado esta tarea todavía.'])
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Estudiante</th>
                                <th>Fecha de Entrega</th>
                                <th>Respuesta Escrita</th>
                                <th>Archivo</th>
                                <th>Nota</th>
                                <th>Estado</th>
                                <th class="text-end">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($submissions as $sub)
                                <tr>
                                    <td class="fw-bold">{{ $sub->student->name }}</td>
                                    <td class="small">{{ $sub->submitted_at ? $sub->submitted_at->format('d/m/Y H:i') : '-' }}</td>
                                    <td class="small text-muted">{{ Str::limit($sub->text_answer, 50) ?: 'Sin texto' }}</td>
                                    <td>
                                        @if ($sub->file_path)
                                            <a href="{{ route('submissions.download', $sub) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-file-earmark-pdf me-1"></i> PDF
                                            </a>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                    <td class="fw-bold text-success">
                                        {{ $sub->score !== null ? $sub->score . ' / ' . $activity->max_score : '—' }}
                                    </td>
                                    <td>
                                        <span class="badge {{ $sub->status->value === 'graded' ? 'bg-success' : 'bg-warning text-dark' }}">
                                            {{ strtoupper($sub->status->value) }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        @if (Auth::user()->role->value === 'teacher' && $activity->unit->teachingAssignment->teacher_id === Auth::id())
                                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#gradeModal{{ $sub->id }}">
                                                Calificar
                                            </button>

                                            <!-- Modal Calificar -->
                                            <div class="modal fade text-start" id="gradeModal{{ $sub->id }}" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <form method="POST" action="{{ route('submissions.grade', $sub) }}">
                                                            @csrf
                                                            <div class="modal-header">
                                                                <h5 class="modal-title fw-bold">Calificar Entrega — {{ $sub->student->name }}</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="mb-3">
                                                                    <label class="form-label fw-semibold">Puntaje Obtenido (Máx: {{ $activity->max_score }})</label>
                                                                    <input type="number" name="score" class="form-control" value="{{ $sub->score }}" step="0.01" min="0" max="{{ $activity->max_score }}" required>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label fw-semibold">Retroalimentación (Opcional)</label>
                                                                    <textarea name="feedback" class="form-control" rows="3" placeholder="Observaciones sobre la entrega...">{{ $sub->feedback }}</textarea>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                                <button type="submit" class="btn btn-primary fw-semibold">Guardar Calificación</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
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
@endif
@endsection
