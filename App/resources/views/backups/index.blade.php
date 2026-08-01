@extends('layouts.app')

@section('title', 'Respaldos de Base de Datos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Respaldos de Base de Datos</h3>
        <p class="text-muted mb-0">Gestión de copias de seguridad de la plataforma (Solo Administradores)</p>
    </div>
    <form method="POST" action="{{ route('backups.store') }}">
        @csrf
        <button type="submit" class="btn btn-primary fw-semibold">
            <i class="bi bi-database-add me-1"></i> Generar Respaldo Ahora
        </button>
    </form>
</div>

<div class="card al-card shadow-sm">
    <div class="card-body p-0">
        @if ($backups->isEmpty())
            @include('components.empty-state', ['title' => 'Sin respaldos registrados', 'message' => 'No se han generado copias de seguridad de la base de datos.'])
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Fecha</th>
                            <th>Ruta / Archivo</th>
                            <th>Tamaño</th>
                            <th>Estado</th>
                            <th>Generado por</th>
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
                                    @if ($bk->status->value === 'completed' || $bk->status === 'completed')
                                        <span class="badge bg-success">COMPLETADO</span>
                                    @elseif ($bk->status->value === 'failed' || $bk->status === 'failed')
                                        <span class="badge bg-danger">FALLIDO</span>
                                    @else
                                        <span class="badge bg-warning text-dark">PENDIENTE</span>
                                    @endif
                                </td>
                                <td>{{ $bk->creator->name ?? 'Sistema (Cron)' }}</td>
                                <td class="text-end">
                                    @if ($bk->status->value === 'completed' || $bk->status === 'completed')
                                        <a href="{{ route('backups.download', $bk) }}" class="btn btn-sm btn-outline-primary fw-semibold">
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
            <div class="p-3">
                {{ $backups->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
