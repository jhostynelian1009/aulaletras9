@extends('layouts.app')
@section('title', 'Respaldos de Base de Datos')
@section('topbar-title', 'Gestión de Respaldos')

@section('content')

<div class="al-breadcrumb">
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="sep">/</span>
    <span>Respaldos</span>
</div>

<div class="al-page-header">
    <div>
        <h1 class="al-page-header-title">Respaldos de Base de Datos</h1>
        <p class="al-page-header-sub">Gestión y descarga de copias de seguridad del sistema (Exclusivo Administradores)</p>
    </div>
    <div>
        <form method="POST" action="{{ route('backups.store') }}">
            @csrf
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-database-add me-1"></i> Generar Respaldo Ahora
            </button>
        </form>
    </div>
</div>

<div class="al-card">
    <div class="al-card-body-flush">
        @if ($backups->isEmpty())
            @include('components.empty-state', ['icon' => 'database-fill-gear', 'title' => 'Sin respaldos registrados', 'message' => 'No se han generado copias de seguridad de la base de datos aún.'])
        @else
            <div class="table-responsive">
                <table class="al-table">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Archivo</th>
                            <th>Tamaño</th>
                            <th>Estado</th>
                            <th>Origen</th>
                            <th class="text-end">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($backups as $bk)
                            <tr>
                                <td>{{ $bk->created_at->format('d/m/Y H:i:s') }}</td>
                                <td><code>{{ basename($bk->path) }}</code></td>
                                <td>{{ number_format($bk->size / 1024, 2) }} KB</td>
                                <td>
                                    @if (($bk->status->value ?? $bk->status) === 'completed')
                                        <span class="badge badge-active"><i class="bi bi-check-circle me-1"></i> Completado</span>
                                    @elseif (($bk->status->value ?? $bk->status) === 'failed')
                                        <span class="badge badge-inactive"><i class="bi bi-x-circle me-1"></i> Fallido</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Pendiente</span>
                                    @endif
                                </td>
                                <td>{{ $bk->creator->name ?? 'Sistema (Cron)' }}</td>
                                <td class="text-end">
                                    @if (($bk->status->value ?? $bk->status) === 'completed')
                                        <a href="{{ route('backups.download', $bk) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-download me-1"></i> Descargar
                                        </a>
                                    @else
                                        <button class="btn btn-sm btn-outline-secondary" disabled>No disponible</button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-3 border-top">
                {{ $backups->links() }}
            </div>
        @endif
    </div>
</div>

@endsection
