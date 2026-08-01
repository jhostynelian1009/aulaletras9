@extends('layouts.app')

@section('title', $unit->title)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <span class="badge bg-secondary mb-1">Posición #{{ $unit->position }}</span>
        <h3 class="fw-bold text-primary mb-1">{{ $unit->title }}</h3>
        <p class="text-muted mb-0">{{ $unit->description }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('units.index', $unit->teaching_assignment_id) }}" class="btn btn-outline-secondary">Volver a Unidades</a>
        <a href="{{ route('activities.index', $unit) }}" class="btn btn-primary fw-semibold"><i class="bi bi-journal-check me-1"></i> Actividades</a>
    </div>
</div>

<div class="card al-card mb-4">
    <div class="card-header al-card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-collection-play me-2 text-primary"></i> Contenidos Educativos</span>
        @if (Auth::user()->role->value === 'teacher' && $unit->teachingAssignment->teacher_id === Auth::id())
            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#createContentModal">
                <i class="bi bi-plus-lg me-1"></i> Agregar Contenido
            </button>
        @endif
    </div>
    <div class="card-body p-0">
        @if ($unit->contents->isEmpty())
            @include('components.empty-state', ['title' => 'Sin contenidos registrados', 'message' => 'Esta unidad aún no tiene contenidos pedagógicos publicados.'])
        @else
            <div class="list-group list-group-flush">
                @foreach ($unit->contents as $content)
                    <div class="list-group-item p-3">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <span class="badge bg-info text-dark me-2">{{ strtoupper($content->type->value) }}</span>
                                <span class="fw-bold fs-5">{{ $content->title }}</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                @if (Auth::user()->role->value === 'student')
                                    @php
                                        $completed = \App\Models\ContentProgress::where('content_id', $content->id)->where('student_id', Auth::id())->exists();
                                    @endphp
                                    <form method="POST" action="{{ route('contents.progress.toggle', $content) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $completed ? 'btn-success' : 'btn-outline-success' }}">
                                            <i class="bi {{ $completed ? 'bi-check-circle-fill' : 'bi-circle' }} me-1"></i>
                                            {{ $completed ? 'Completado' : 'Marcar Completado' }}
                                        </button>
                                    </form>
                                @endif

                                @if ($content->type->value === 'file' && $content->file_path)
                                    <a href="{{ route('contents.download', $content) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-download me-1"></i> Descargar Archivo
                                    </a>
                                @elseif (($content->type->value === 'link' || $content->type->value === 'video') && $content->url)
                                    <a href="{{ $content->url }}" target="_blank" class="btn btn-sm btn-outline-info">
                                        <i class="bi bi-box-arrow-up-right me-1"></i> Abrir Enlace
                                    </a>
                                @endif

                                @if (Auth::user()->role->value === 'teacher' && $unit->teachingAssignment->teacher_id === Auth::id())
                                    <form method="POST" action="{{ route('contents.destroy', $content) }}" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar este contenido?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                        @if ($content->body)
                            <div class="bg-light p-3 rounded text-dark small mt-2">
                                {!! nl2br(e($content->body)) !!}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<!-- Modal Crear Contenido -->
@if (Auth::user()->role->value === 'teacher' && $unit->teachingAssignment->teacher_id === Auth::id())
    <div class="modal fade" id="createContentModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST" action="{{ route('contents.store') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="unit_id" value="{{ $unit->id }}">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Agregar Contenido Pedagógico</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Título del Contenido</label>
                            <input type="text" name="title" class="form-control" placeholder="ej: Lectura sobre Literatura Ecuatoriana" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tipo de Contenido</label>
                            <select name="type" class="form-select" id="contentTypeSelect" required>
                                <option value="text">Texto Informativo</option>
                                <option value="reading">Lectura Guiada</option>
                                <option value="link">Enlace Web Externo</option>
                                <option value="video">Video (URL Externa)</option>
                                <option value="file">Archivo Adjunto (PDF, DOCX, PPTX, Imágenes)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Posición de Orden</label>
                            <input type="number" name="position" class="form-control" value="{{ $unit->contents->count() + 1 }}" min="1" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Cuerpo / Texto del Contenido</label>
                            <textarea name="body" class="form-control" rows="4" placeholder="Contenido o instrucciones de la lectura..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">URL (Para tipo Enlace o Video)</label>
                            <input type="url" name="url" class="form-control" placeholder="https://www.youtube.com/watch?v=...">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Archivo Adjunto (Máximo 25 MB)</label>
                            <input type="file" name="file" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary fw-semibold">Guardar Contenido</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
@endsection
