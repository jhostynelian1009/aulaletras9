@extends('layouts.app')

@section('title', 'Entrega de Tarea')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-7">
        <div class="card al-card shadow-sm mb-4">
            <div class="card-header al-card-header bg-warning text-dark p-3">
                <h4 class="fw-bold mb-0"><i class="bi bi-file-earmark-text me-2"></i> {{ $activity->title }}</h4>
                <span class="small opacity-75">Puntaje Máximo: {{ $activity->max_score }} pts</span>
            </div>
            <div class="card-body p-4">
                @include('components.alerts')

                <div class="mb-4">
                    <h6 class="fw-bold text-dark mb-1">Instrucciones de la Tarea:</h6>
                    <p class="text-muted">{{ $activity->description ?: 'Sin instrucciones adicionales.' }}</p>
                    <div class="small text-secondary">
                        <i class="bi bi-clock me-1"></i> Fecha Límite: {{ $activity->due_at ? $activity->due_at->format('d/m/Y H:i') : 'Sin fecha límite' }}
                    </div>
                </div>

                @if ($submission)
                    <div class="alert alert-info p-3 mb-4">
                        <h6 class="fw-bold mb-1"><i class="bi bi-info-circle me-1"></i> Estado de Entrega: {{ strtoupper($submission->status->value) }}</h6>
                        <div class="small text-dark">
                            Fecha de entrega: {{ $submission->submitted_at ? $submission->submitted_at->format('d/m/Y H:i') : '-' }}
                        </div>
                        @if ($submission->score !== null)
                            <div class="mt-2 fw-bold text-success fs-5">
                                Nota Calificada: {{ $submission->score }} / {{ $activity->max_score }} pts
                            </div>
                            @if ($submission->feedback)
                                <div class="mt-1 small text-dark bg-white p-2 rounded border">
                                    <strong>Retroalimentación Docente:</strong> {{ $submission->feedback }}
                                </div>
                            @endif
                        @endif
                    </div>
                @endif

                @if (! $submission || $submission->status->value !== 'graded')
                    <form method="POST" action="{{ route('submissions.store', $activity) }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Respuesta Escrita</label>
                            <textarea name="text_answer" class="form-control" rows="5" placeholder="Escriba su respuesta o texto de ensayo aquí...">{{ old('text_answer', $submission?->text_answer) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Archivo PDF Adjunto (Máximo 10 MB)</label>
                            <input type="file" name="file" class="form-control" accept="application/pdf">
                            @if ($submission?->file_path)
                                <div class="form-text mt-1 text-success">
                                    <i class="bi bi-file-check me-1"></i> Ya ha adjuntado un archivo previo. Si sube uno nuevo, este reemplazará al anterior.
                                </div>
                            @endif
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-warning py-2 fw-semibold text-dark fs-6">
                                <i class="bi bi-cloud-arrow-up-fill me-2"></i> {{ $submission ? 'Actualizar Entrega' : 'Enviar Tarea' }}
                            </button>
                        </div>
                    </form>
                @else
                    <div class="alert alert-secondary text-center mb-0">
                        Esta tarea ya se encuentra calificada y no acepta modificaciones.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
