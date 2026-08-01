@extends('layouts.app')

@section('title', 'Mi Panel Estudiantil')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-1">Mi Panel de Aprendizaje</h3>
    <p class="text-muted mb-0">Bienvenido(a), {{ Auth::user()->name }}</p>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card al-card border-start border-primary border-4 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold text-uppercase mb-2">Avance en Contenidos</div>
                <div class="d-flex align-items-center gap-3">
                    <div class="fs-2 fw-bold text-primary">{{ $data['progress_percentage'] }}%</div>
                    <div class="progress flex-grow-1" style="height: 12px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $data['progress_percentage'] }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card al-card border-start border-info border-4 shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Mis Calificaciones</div>
                    <div class="small text-muted mt-1">Consolidado general de notas</div>
                </div>
                <a href="{{ route('grades.index') }}" class="btn btn-info text-white fw-semibold">Ver Calificaciones</a>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card al-card shadow-sm h-100">
            <div class="card-header al-card-header bg-light fw-bold text-dark">
                <i class="bi bi-megaphone me-1"></i> Anuncios Vigentes
            </div>
            <div class="card-body p-0">
                @if ($data['active_announcements']->isEmpty())
                    @include('components.empty-state', ['title' => 'Sin anuncios', 'message' => 'No existen comunicados pendientes.'])
                @else
                    <div class="list-group list-group-flush">
                        @foreach ($data['active_announcements'] as $a)
                            <div class="list-group-item p-3">
                                <h6 class="fw-bold text-primary mb-1">{{ $a->title }}</h6>
                                <p class="small text-muted mb-0">{{ Str::limit($a->body, 80) }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card al-card shadow-sm h-100">
            <div class="card-header al-card-header bg-light fw-bold text-dark">
                <i class="bi bi-journal-check me-1"></i> Evaluaciones Publicadas
            </div>
            <div class="card-body p-0">
                @if (empty($data['pending_activities']) || $data['pending_activities']->isEmpty())
                    @include('components.empty-state', ['title' => 'Sin tareas o quizes', 'message' => 'No tiene evaluaciones pendientes.'])
                @else
                    <div class="list-group list-group-flush">
                        @foreach ($data['pending_activities'] as $act)
                            <div class="list-group-item p-3 d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="fw-bold mb-1">{{ $act->title }}</h6>
                                    <span class="badge bg-secondary">{{ strtoupper($act->type->value) }}</span>
                                </div>
                                @if ($act->type->value === 'quiz')
                                    <a href="{{ route('quizzes.attempt', $act) }}" class="btn btn-sm btn-primary">Resolver</a>
                                @else
                                    <a href="{{ route('assignments.show', $act) }}" class="btn btn-sm btn-outline-primary">Entregar</a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
