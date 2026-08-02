@extends('layouts.app')
@section('title', 'Panel Administrador')
@section('topbar-title', 'Panel de Administración')

@section('content')

<div class="al-breadcrumb">
    <i class="bi bi-house-door-fill"></i>
    <span class="sep">/</span>
    <span>Dashboard</span>
</div>

<div class="al-page-header">
    <div>
        <h1 class="al-page-header-title">Panel de Control — Administrador</h1>
        <p class="al-page-header-sub">Resumen general del sistema AulaLetras 9 · {{ now()->isoFormat('dddd, D [de] MMMM [de] YYYY') }}</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-person-plus-fill"></i> Nuevo Usuario
        </a>
        <a href="{{ route('backups.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-database-fill-gear"></i> Respaldos
        </a>
    </div>
</div>

{{-- KPI Row --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="al-stat">
            <div class="al-stat-icon al-stat-icon-primary"><i class="bi bi-people-fill"></i></div>
            <div>
                <div class="al-stat-val">{{ $data['active_users'] }}</div>
                <div class="al-stat-label">Usuarios Activos</div>
                <div class="al-stat-sub">{{ $data['students_count'] }} est. · {{ $data['teachers_count'] }} doc.</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="al-stat">
            <div class="al-stat-icon al-stat-icon-success"><i class="bi bi-diagram-3-fill"></i></div>
            <div>
                <div class="al-stat-val">{{ $data['parallels_count'] }}</div>
                <div class="al-stat-label">Paralelos Activos</div>
                <div class="al-stat-sub">{{ $data['years_count'] }} año(s) lectivo(s)</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="al-stat">
            <div class="al-stat-icon al-stat-icon-warning"><i class="bi bi-clipboard2-check-fill"></i></div>
            <div>
                <div class="al-stat-val">{{ $data['activities_count'] }}</div>
                <div class="al-stat-label">Evaluaciones</div>
                <div class="al-stat-sub">Cuestionarios y tareas</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="al-stat">
            <div class="al-stat-icon al-stat-icon-info"><i class="bi bi-database-fill-check"></i></div>
            <div>
                <div class="al-stat-val">{{ $data['recent_backups']->count() }}</div>
                <div class="al-stat-label">Respaldos Recientes</div>
                <div class="al-stat-sub">En los últimos 7 días</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Quick actions --}}
    <div class="col-12 col-lg-4">
        <div class="al-card h-100">
            <div class="al-card-header">
                <span class="al-card-header-title"><i class="bi bi-lightning-fill text-warning"></i> Acciones Rápidas</span>
            </div>
            <div class="al-card-body">
                <div class="row g-2">
                    <div class="col-6">
                        <a href="{{ route('users.create') }}" class="al-action-tile">
                            <i class="bi bi-person-plus text-primary"></i> Nuevo Usuario
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('academic-years.index') }}" class="al-action-tile">
                            <i class="bi bi-calendar-event text-success"></i> Años Lectivos
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('enrollments.index') }}" class="al-action-tile">
                            <i class="bi bi-card-checklist text-info"></i> Matrículas
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('backups.index') }}" class="al-action-tile">
                            <i class="bi bi-database-fill-gear text-secondary"></i> Respaldos
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('reports.index') }}" class="al-action-tile">
                            <i class="bi bi-graph-up-arrow text-warning"></i> Reportes
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('announcements.index') }}" class="al-action-tile">
                            <i class="bi bi-megaphone text-danger"></i> Anuncios
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent backups --}}
    <div class="col-12 col-lg-8">
        <div class="al-card h-100">
            <div class="al-card-header">
                <span class="al-card-header-title"><i class="bi bi-database-fill-gear"></i> Últimos Respaldos</span>
                <a href="{{ route('backups.index') }}" class="btn btn-sm btn-outline-primary">Ver todos</a>
            </div>
            <div class="al-card-body-flush">
                @if ($data['recent_backups']->isEmpty())
                    @include('components.empty-state', ['icon' => 'database', 'title' => 'Sin respaldos', 'message' => 'No se han generado respaldos aún.'])
                @else
                <div class="table-responsive">
                    <table class="al-table">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Archivo</th>
                                <th>Tamaño</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data['recent_backups'] as $bk)
                            <tr>
                                <td style="white-space:nowrap;">{{ $bk->created_at->format('d/m/Y H:i') }}</td>
                                <td><code>{{ basename($bk->path) }}</code></td>
                                <td>{{ $bk->size > 0 ? number_format($bk->size / 1024, 1).' KB' : '—' }}</td>
                                <td><span class="badge badge-active">{{ strtoupper($bk->status->value ?? $bk->status) }}</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
