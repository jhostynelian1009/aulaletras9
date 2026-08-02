@extends('layouts.app')
@section('title', 'Panel Docente')
@section('topbar-title', 'Panel de Control Docente')

@section('content')

<div class="al-breadcrumb">
    <i class="bi bi-house-door-fill"></i>
    <span class="sep">/</span>
    <span>Dashboard Docente</span>
</div>

<div class="al-page-header">
    <div>
        <h1 class="al-page-header-title">Panel de Control — Docente</h1>
        <p class="al-page-header-sub">Resumen de sus asignaciones y entregas pendientes por evaluar</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('announcements.index') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-megaphone-fill me-1"></i> Publicar Anuncio
        </a>
    </div>
</div>

{{-- KPI Row --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="al-stat">
            <div class="al-stat-icon al-stat-icon-primary"><i class="bi bi-diagram-3-fill"></i></div>
            <div>
                <div class="al-stat-val">{{ $data['assignedParallels']->count() }}</div>
                <div class="al-stat-label">Paralelos Asignados</div>
                <div class="al-stat-sub">Cursos a su cargo</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="al-stat">
            <div class="al-stat-icon al-stat-icon-success"><i class="bi bi-journal-bookmark-fill"></i></div>
            <div>
                <div class="al-stat-val">{{ $data['units_count'] }}</div>
                <div class="al-stat-label">Unidades Creadas</div>
                <div class="al-stat-sub">Módulos de estudio</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="al-stat">
            <div class="al-stat-icon al-stat-icon-warning"><i class="bi bi-clock-history"></i></div>
            <div>
                <div class="al-stat-val">{{ $data['pending_submissions'] }}</div>
                <div class="al-stat-label">Por Calificar</div>
                <div class="al-stat-sub">Tareas entregadas</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="al-stat">
            <div class="al-stat-icon al-stat-icon-info"><i class="bi bi-graph-up-arrow"></i></div>
            <div>
                <div class="al-stat-val">{{ $data['teacher_average'] }}</div>
                <div class="al-stat-label">Promedio General</div>
                <div class="al-stat-sub">Sobre 10.00 puntos</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Assigned Parallels list --}}
    <div class="col-12 col-lg-8">
        <div class="al-card h-100">
            <div class="al-card-header">
                <span class="al-card-header-title"><i class="bi bi-person-workspace text-primary"></i> Mis Paralelos y Asignaturas</span>
            </div>
            <div class="al-card-body-flush">
                @if ($data['assignedParallels']->isEmpty())
                    @include('components.empty-state', ['icon' => 'journal-x', 'title' => 'Sin asignaciones', 'message' => 'No tiene asignaciones docentes registradas para el periodo actual.'])
                @else
                    <div class="table-responsive">
                        <table class="al-table">
                            <thead>
                                <tr>
                                    <th>Curso / Paralelo</th>
                                    <th>Año Lectivo</th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data['assignedParallels'] as $p)
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-primary">{{ $p->course->name }} — Paralelo "{{ $p->name }}"</div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border">{{ $p->academicYear->name ?? 'Vigente' }}</span>
                                        </td>
                                        <td class="text-end">
                                            @php
                                                $assignment = \App\Models\TeachingAssignment::where('parallel_id', $p->id)->where('teacher_id', Auth::id())->first();
                                            @endphp
                                            @if($assignment)
                                                <a href="{{ route('units.index', $assignment) }}" class="btn btn-sm btn-primary">
                                                    <i class="bi bi-folder-fill me-1"></i> Gestionar Unidades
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
    </div>

    {{-- Quick Access Sidebar --}}
    <div class="col-12 col-lg-4">
        <div class="al-card h-100">
            <div class="al-card-header">
                <span class="al-card-header-title"><i class="bi bi-lightning-charge-fill text-warning"></i> Accesos Rápidos</span>
            </div>
            <div class="al-card-body">
                <div class="d-flex flex-column gap-2">
                    <a href="{{ route('announcements.index') }}" class="btn btn-outline-secondary w-100 justify-content-start p-2.5">
                        <i class="bi bi-megaphone text-danger me-2"></i> Anuncios Institucionales
                    </a>
                    <a href="{{ route('messages.index') }}" class="btn btn-outline-secondary w-100 justify-content-start p-2.5">
                        <i class="bi bi-envelope-fill text-primary me-2"></i> Bandeja de Mensajería
                    </a>
                    <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary w-100 justify-content-start p-2.5">
                        <i class="bi bi-file-earmark-bar-graph text-success me-2"></i> Reportes Académicos
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
