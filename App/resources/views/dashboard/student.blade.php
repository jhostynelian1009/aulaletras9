@extends('layouts.app')
@section('title', 'Panel Estudiantil')
@section('topbar-title', 'Panel de Control Estudiantil')

@section('content')

<div class="al-breadcrumb">
    <i class="bi bi-house-door-fill"></i>
    <span class="sep">/</span>
    <span>Dashboard Estudiante</span>
</div>

<div class="al-page-header">
    <div>
        <h1 class="al-page-header-title">Mi Panel de Aprendizaje</h1>
        <p class="al-page-header-sub">Revisa tu avance general, tareas pendientes y calificaciones</p>
    </div>
    <div>
        <a href="{{ route('grades.index') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-journal-check me-1"></i> Ver Mis Calificaciones
        </a>
    </div>
</div>

{{-- KPI Row --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-4">
        <div class="al-stat">
            <div class="al-stat-icon al-stat-icon-primary"><i class="bi bi-pie-chart-fill"></i></div>
            <div>
                <div class="al-stat-val">{{ $data['progress_percentage'] }}%</div>
                <div class="al-stat-label">Progreso General</div>
                <div class="al-stat-sub">Contenidos completados</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-4">
        <div class="al-stat">
            <div class="al-stat-icon al-stat-icon-warning"><i class="bi bi-card-checklist"></i></div>
            <div>
                <div class="al-stat-val">{{ count($data['pending_activities']) }}</div>
                <div class="al-stat-label">Pendientes</div>
                <div class="al-stat-sub">Tareas y Cuestionarios</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="al-stat">
            <div class="al-stat-icon al-stat-icon-success"><i class="bi bi-journal-check"></i></div>
            <div>
                <div class="al-stat-val">{{ count($data['grades']) }}</div>
                <div class="al-stat-label">Calificaciones</div>
                <div class="al-stat-sub">Registradas recientemente</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Side Column: Pending activities & Announcements --}}
    <div class="col-12 col-lg-6">
        {{-- Pending activities --}}
        <div class="al-card mb-4">
            <div class="al-card-header">
                <span class="al-card-header-title"><i class="bi bi-clock-history text-warning"></i> Actividades Pendientes</span>
            </div>
            <div class="al-card-body-flush">
                @if (empty($data['pending_activities']))
                    @include('components.empty-state', ['icon' => 'check2-circle', 'title' => '¡Al día!', 'message' => 'No tienes actividades pendientes por entregar.'])
                @else
                    <div class="list-group list-group-flush">
                        @foreach ($data['pending_activities'] as $act)
                            <div class="list-group-item p-3">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <div class="fw-bold text-dark">{{ $act->title }}</div>
                                    <span class="badge bg-warning text-dark">{{ strtoupper($act->type->value) }}</span>
                                </div>
                                <div class="small text-muted mb-2">
                                    <i class="bi bi-calendar-event me-1"></i> Vence: {{ $act->due_date ? \Carbon\Carbon::parse($act->due_date)->format('d/m/Y H:i') : 'Sin fecha límite' }}
                                </div>
                                <a href="{{ route('activities.show', $act) }}" class="btn btn-sm btn-primary w-100">
                                    Ir a la Actividad
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        {{-- Recent Announcements --}}
        <div class="al-card">
            <div class="al-card-header">
                <span class="al-card-header-title"><i class="bi bi-megaphone-fill text-danger"></i> Anuncios Recientes</span>
            </div>
            <div class="al-card-body-flush">
                @if ($data['active_announcements']->isEmpty())
                    @include('components.empty-state', ['icon' => 'megaphone', 'title' => 'Sin anuncios', 'message' => 'No hay anuncios vigentes.'])
                @else
                    <div class="list-group list-group-flush">
                        @foreach ($data['active_announcements'] as $ann)
                            <div class="list-group-item p-3">
                                <div class="fw-bold text-dark mb-1">{{ $ann->title }}</div>
                                <div class="small text-muted mb-1">{{ Str::limit($ann->content, 80) }}</div>
                                <div class="small text-end text-muted" style="font-size:.72rem;">{{ $ann->created_at->format('d/m/Y') }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
