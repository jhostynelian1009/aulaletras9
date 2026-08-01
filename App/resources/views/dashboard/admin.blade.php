@extends('layouts.app')

@section('title', 'Panel de Administración')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-1">Panel de Control — Administrador</h3>
    <p class="text-muted mb-0">Visión general y métricas del sistema AulaLetras 9</p>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card al-card border-start border-primary border-4 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold text-uppercase">Usuarios Activos</div>
                <div class="fs-2 fw-bold text-primary">{{ $data['active_users'] }}</div>
                <div class="small text-muted">{{ $data['students_count'] }} estudiantes | {{ $data['teachers_count'] }} docentes</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card al-card border-start border-success border-4 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold text-uppercase">Estructura Académica</div>
                <div class="fs-2 fw-bold text-success">{{ $data['parallels_count'] }}</div>
                <div class="small text-muted">{{ $data['years_count'] }} año(s) lectivo(s) activos</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card al-card border-start border-warning border-4 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold text-uppercase">Evaluaciones</div>
                <div class="fs-2 fw-bold text-warning">{{ $data['activities_count'] }}</div>
                <div class="small text-muted">Cuestionarios y Tareas creadas</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card al-card border-start border-info border-4 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold text-uppercase">Respaldos Recientes</div>
                <div class="fs-2 fw-bold text-info">{{ $data['recent_backups']->count() }}</div>
                <div class="small text-muted">Copias de seguridad en storage</div>
            </div>
        </div>
    </div>
</div>

<div class="card al-card shadow-sm">
    <div class="card-header al-card-header bg-light d-flex justify-content-between align-items-center">
        <span class="fw-bold text-dark"><i class="bi bi-database me-1"></i> Últimos Respaldos del Sistema</span>
        <a href="{{ route('backups.index') }}" class="btn btn-sm btn-primary">Ir a Respaldos</a>
    </div>
    <div class="card-body p-0">
        @if ($data['recent_backups']->isEmpty())
            @include('components.empty-state', ['title' => 'Sin respaldos', 'message' => 'No existen respaldos ejecutados.'])
        @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Fecha</th>
                            <th>Archivo</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data['recent_backups'] as $bk)
                            <tr>
                                <td>{{ $bk->created_at->format('d/m/Y H:i') }}</td>
                                <td><code>{{ basename($bk->path) }}</code></td>
                                <td><span class="badge bg-success">{{ strtoupper($bk->status->value ?? $bk->status) }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
