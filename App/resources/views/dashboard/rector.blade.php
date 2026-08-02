@extends('layouts.app')
@section('title', 'Panel Rectorado')
@section('topbar-title', 'Panel de Control Rectorado')

@section('content')

<div class="al-breadcrumb">
    <i class="bi bi-house-door-fill"></i>
    <span class="sep">/</span>
    <span>Dashboard Rectorado</span>
</div>

<div class="al-page-header">
    <div>
        <h1 class="al-page-header-title">Panel de Control — Rectoría</h1>
        <p class="al-page-header-sub">Supervisión de rendimiento académico y métricas generales del establecimiento</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('reports.index') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-file-earmark-bar-graph me-1"></i> Reportes Completos
        </a>
    </div>
</div>

{{-- KPI Row --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="al-stat">
            <div class="al-stat-icon al-stat-icon-primary"><i class="bi bi-people-fill"></i></div>
            <div>
                <div class="al-stat-val">{{ $data['students_count'] }}</div>
                <div class="al-stat-label">Estudiantes Activos</div>
                <div class="al-stat-sub">Matrículas activas</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="al-stat">
            <div class="al-stat-icon al-stat-icon-success"><i class="bi bi-graph-up-arrow"></i></div>
            <div>
                <div class="al-stat-val">{{ number_format($data['institutional_average'], 2) }}</div>
                <div class="al-stat-label">Promedio Institucional</div>
                <div class="al-stat-sub">Sobre 10.00 puntos</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="al-stat">
            <div class="al-stat-icon al-stat-icon-warning"><i class="bi bi-check2-all"></i></div>
            <div>
                <div class="al-stat-val">{{ $data['activities_completed'] }}</div>
                <div class="al-stat-label">Evaluaciones Completadas</div>
                <div class="al-stat-sub">Entregadas y calificadas</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="al-stat">
            <div class="al-stat-icon al-stat-icon-info"><i class="bi bi-diagram-3-fill"></i></div>
            <div>
                <div class="al-stat-val">{{ $data['parallels_count'] }}</div>
                <div class="al-stat-label">Paralelos Totales</div>
                <div class="al-stat-sub">En la institución</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-8">
        <div class="al-card h-100">
            <div class="al-card-header">
                <span class="al-card-header-title"><i class="bi bi-bar-chart-line-fill text-primary"></i> Acceso a Reportes Institucionales</span>
                <a href="{{ route('reports.index') }}" class="btn btn-sm btn-outline-primary">Ir a Reportes</a>
            </div>
            <div class="al-card-body">
                <p class="text-muted">Consulte los promedios por curso, paralelos y estudiantes en situación de bajo rendimiento desde la sección de reportes.</p>
                <div class="d-flex gap-2">
                    <a href="{{ route('reports.index') }}" class="btn btn-primary">
                        <i class="bi bi-graph-up-arrow me-1"></i> Ver Reportes Detallados
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Action / Export Sidebar --}}
    <div class="col-12 col-lg-4">
        <div class="al-card h-100">
            <div class="al-card-header">
                <span class="al-card-header-title"><i class="bi bi-download text-success"></i> Exportación Oficial</span>
            </div>
            <div class="al-card-body">
                <p class="small text-muted mb-3">Descargue las sábanas de notas consolidadas de la institución en formatos oficiales:</p>
                <div class="d-flex flex-column gap-2 mb-4">
                    <a href="{{ route('reports.export.pdf') }}" class="btn btn-outline-danger w-100 justify-content-start p-2.5">
                        <i class="bi bi-file-earmark-pdf-fill me-2 fs-5"></i> Exportar Informe en PDF
                    </a>
                    <a href="{{ route('reports.export.xlsx') }}" class="btn btn-outline-success w-100 justify-content-start p-2.5">
                        <i class="bi bi-file-earmark-excel-fill me-2 fs-5"></i> Exportar Consolidado XLSX
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
