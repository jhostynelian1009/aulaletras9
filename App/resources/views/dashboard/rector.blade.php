@extends('layouts.app')

@section('title', 'Panel de Rectoría')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-1">Panel de Control — Rectoría</h3>
    <p class="text-muted mb-0">Indicadores clave de rendimiento institucional</p>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card al-card border-start border-primary border-4 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold text-uppercase">Estudiantes Matriculados</div>
                <div class="fs-2 fw-bold text-primary">{{ $data['students_count'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card al-card border-start border-success border-4 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold text-uppercase">Paralelos Operativos</div>
                <div class="fs-2 fw-bold text-success">{{ $data['parallels_count'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card al-card border-start border-warning border-4 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold text-uppercase">Evaluaciones Realizadas</div>
                <div class="fs-2 fw-bold text-warning">{{ $data['activities_completed'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card al-card border-start border-info border-4 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold text-uppercase">Promedio Institucional</div>
                <div class="fs-2 fw-bold text-info">{{ $data['institutional_average'] }} / 10.00</div>
            </div>
        </div>
    </div>
</div>

<div class="card al-card shadow-sm">
    <div class="card-body p-4 text-center">
        <h5 class="fw-bold text-primary mb-2">Acceso a Reportes Generales</h5>
        <p class="text-muted mb-3">Consulte el rendimiento detallado por paralelo, curso y estudiante, y descargue sabanas de notas oficiales.</p>
        <a href="{{ route('reports.index') }}" class="btn btn-primary fw-semibold me-2">Ver Reportes Consolidados</a>
        <a href="{{ route('announcements.index') }}" class="btn btn-outline-secondary">Publicar Comunicado Institucional</a>
    </div>
</div>
@endsection
