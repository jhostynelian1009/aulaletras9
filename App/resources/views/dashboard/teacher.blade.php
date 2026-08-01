@extends('layouts.app')

@section('title', 'Panel Docente')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-1">Panel de Control — Docente</h3>
    <p class="text-muted mb-0">Resumen de sus asignaciones y pendientes pedagógicos</p>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card al-card border-start border-primary border-4 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold text-uppercase">Paralelos Asignados</div>
                <div class="fs-2 fw-bold text-primary">{{ $data['assignedParallels']->count() }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card al-card border-start border-success border-4 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold text-uppercase">Unidades Pedagógicas</div>
                <div class="fs-2 fw-bold text-success">{{ $data['units_count'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card al-card border-start border-warning border-4 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold text-uppercase">Entregas Pendientes</div>
                <div class="fs-2 fw-bold text-warning">{{ $data['pending_submissions'] }}</div>
                <div class="small text-muted">Tareas por calificar</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card al-card border-start border-info border-4 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold text-uppercase">Promedio de Paralelos</div>
                <div class="fs-2 fw-bold text-info">{{ $data['teacher_average'] }} / 10.00</div>
            </div>
        </div>
    </div>
</div>

<div class="card al-card shadow-sm">
    <div class="card-header al-card-header bg-light fw-bold text-dark">
        <i class="bi bi-person-badge me-1"></i> Mis Cursos y Paralelos Asignados
    </div>
    <div class="card-body p-0">
        @if ($data['assignedParallels']->isEmpty())
            @include('components.empty-state', ['title' => 'Sin asignaciones', 'message' => 'No se registran paralelos asignados a su perfil.'])
        @else
            <div class="list-group list-group-flush">
                @foreach ($data['assignedParallels'] as $p)
                    <div class="list-group-item p-3 d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1 text-primary fw-bold">{{ $p->course->name }} — Paralelo {{ $p->name }}</h6>
                            <span class="small text-muted">Año Lectivo: {{ $p->academicYear->name ?? 'Vigente' }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
