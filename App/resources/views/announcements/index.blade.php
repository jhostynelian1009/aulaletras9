@extends('layouts.app')

@section('title', 'Anuncios e Informativos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Anuncios e Informativos</h3>
        <p class="text-muted mb-0">Comunicados oficiales y avisos por paralelo</p>
    </div>
    @if (Auth::user()->role->value !== 'student')
        <button class="btn btn-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#createAnnouncementModal">
            <i class="bi bi-megaphone me-1"></i> Publicar Anuncio
        </button>
    @endif
</div>

<div class="row g-4">
    @if ($announcements->isEmpty())
        <div class="col-12">
            @include('components.empty-state', ['title' => 'Sin anuncios vigentes', 'message' => 'No existen comunicados o avisos activos en este momento.'])
        </div>
    @else
        @foreach ($announcements as $announcement)
            <div class="col-md-6">
                <div class="card al-card h-100 shadow-sm">
                    <div class="card-header al-card-header d-flex justify-content-between align-items-center">
                        <span class="badge {{ $announcement->parallel_id ? 'bg-info text-dark' : 'bg-primary' }}">
                            {{ $announcement->parallel ? $announcement->parallel->course->name . ' - ' . $announcement->parallel->name : 'GLOBAL (Toda la institución)' }}
                        </span>
                        <span class="small text-muted">{{ $announcement->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-dark mb-2">{{ $announcement->title }}</h5>
                        <p class="card-text text-secondary mb-3">{!! nl2br(e($announcement->body)) !!}</p>
                    </div>
                    <div class="card-footer bg-transparent border-top-0 d-flex justify-content-between align-items-center pb-3 px-3">
                        <span class="small text-muted"><i class="bi bi-person me-1"></i> Por: {{ $announcement->author->name }}</span>
                        @if (Auth::user()->role->value === 'admin' || Auth::user()->role->value === 'rector' || $announcement->author_id === Auth::id())
                            <form method="POST" action="{{ route('announcements.destroy', $announcement) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar este anuncio?')">
                                    <i class="bi bi-trash"></i> Eliminar
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
        <div class="col-12">
            {{ $announcements->links() }}
        </div>
    @endif
</div>

<!-- Modal Crear Anuncio -->
@if (Auth::user()->role->value !== 'student')
    <div class="modal fade" id="createAnnouncementModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('announcements.store') }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Publicar Anuncio / Comunicado</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Título del Anuncio</label>
                            <input type="text" name="title" class="form-control" placeholder="ej: Suspensión de actividades por feriado" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Audiencia Destino</label>
                            <select name="parallel_id" class="form-select">
                                @if (Auth::user()->role->value === 'admin' || Auth::user()->role->value === 'rector')
                                    <option value="">Global (Toda la institución)</option>
                                @endif
                                @foreach ($parallels as $p)
                                    <option value="{{ $p->id }}">{{ $p->course->name }} — {{ $p->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Contenido del Anuncio</label>
                            <textarea name="body" class="form-control" rows="4" placeholder="Escriba el contenido del aviso..." required></textarea>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Fecha de Publicación</label>
                                <input type="datetime-local" name="published_at" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Fecha de Expiración</label>
                                <input type="datetime-local" name="expires_at" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary fw-semibold">Publicar Anuncio</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
@endsection
