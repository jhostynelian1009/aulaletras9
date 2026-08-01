@extends('layouts.app')

@section('title', 'Resolver Cuestionario')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-9 col-lg-8">
        <div class="card al-card mb-4 shadow-sm">
            <div class="card-header al-card-header bg-primary text-white d-flex justify-content-between align-items-center p-3">
                <div>
                    <h4 class="fw-bold mb-0 text-white">{{ $activity->title }}</h4>
                    <span class="small opacity-75">Cuestionario Evaluativo | Puntaje Máximo: {{ $activity->max_score }} pts</span>
                </div>
                <div>
                    <span class="badge bg-light text-primary fs-6">Intento {{ $attemptsCount + 1 }} de {{ $activity->attempts_allowed }}</span>
                </div>
            </div>
            <div class="card-body p-4">
                @include('components.alerts')

                <form method="POST" action="{{ route('quizzes.submit', $activity) }}">
                    @csrf

                    @foreach ($activity->questions as $index => $q)
                        <div class="mb-4 p-3 border rounded bg-light">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h6 class="fw-bold text-dark mb-0">Pregunta #{{ $index + 1 }}</h6>
                                <span class="badge bg-secondary">{{ $q->points }} pts</span>
                            </div>
                            <p class="fs-6 text-dark mb-3">{{ $q->prompt }}</p>

                            @if ($q->type->value === 'single_choice' || $q->type->value === 'true_false')
                                @foreach ($q->options as $opt)
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="radio" name="answers[{{ $q->id }}][option_id]" id="q_{{ $q->id }}_opt_{{ $opt->id }}" value="{{ $opt->id }}" required>
                                        <label class="form-check-label text-dark" for="q_{{ $q->id }}_opt_{{ $opt->id }}">
                                            {{ $opt->text }}
                                        </label>
                                    </div>
                                @endforeach
                            @elseif ($q->type->value === 'multiple_choice')
                                <p class="small text-muted mb-2">Seleccione todas las opciones correctas:</p>
                                @foreach ($q->options as $opt)
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="answers[{{ $q->id }}][selected_options][]" id="q_{{ $q->id }}_opt_{{ $opt->id }}" value="{{ $opt->id }}">
                                        <label class="form-check-label text-dark" for="q_{{ $q->id }}_opt_{{ $opt->id }}">
                                            {{ $opt->text }}
                                        </label>
                                    </div>
                                @endforeach
                            @elseif ($q->type->value === 'fill_blank')
                                <div class="mt-2">
                                    <input type="text" name="answers[{{ $q->id }}][answer_text]" class="form-control" placeholder="Escriba su respuesta..." required>
                                </div>
                            @endif
                        </div>
                    @endforeach

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary py-2 fw-semibold fs-5" onclick="return confirm('¿Está seguro de finalizar y enviar sus respuestas?')">
                            <i class="bi bi-send-fill me-2"></i> Finalizar y Enviar Cuestionario
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
