@extends('layouts.app')

@section('title', 'Foros de Discusión')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Foros de Discusión</h3>
        <p class="text-muted mb-0">Unidad: {{ $unit->title }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('units.show', $unit) }}" class="btn btn-outline-secondary">Volver a la Unidad</a>
        @if (Auth::user()->role->value === 'teacher' && $unit->teachingAssignment->teacher_id === Auth::id())
            <button class="btn btn-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#createForumModal">
                <i class="bi bi-chat-square-quote me-1"></i> Crear Foro
            </button>
        @endif
    </div>
</div>

<div class="row g-4">
    @if ($forums->isEmpty())
        <div class="col-12">
            @include('components.empty-state', ['title' => 'Sin foros creados', 'message' => 'No existen temas de debate iniciados en esta unidad pedagógica.'])
        </div>
    @else
        @foreach ($forums as $forum)
            <div class="col-md-6">
                <div class="card al-card h-100 shadow-sm">
                    <div class="card-header al-card-header d-flex justify-content-between align-items-center">
                        <span class="badge {{ $forum->locked ? 'bg-danger' : 'bg-success' }}">
                            {{ $forum->locked ? 'CERRADO / BLOQUEADO' : 'ABIERTO' }}
                        </span>
                        <span class="small text-muted"><i class="bi bi-chat-left-text me-1"></i> {{ $forum->posts_count }} intervenciones</span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-primary mb-2">{{ $forum->title }}</h5>
                        <p class="card-text text-muted mb-3">{{ Str::limit($forum->description, 120) }}</p>
                    </div>
                    <div class="card-footer bg-transparent border-top-0 d-flex justify-content-between align-items-center pb-3 px-3">
                        <a href="{{ route('forums.show', $forum) }}" class="btn btn-sm btn-primary fw-semibold">
                            <i class="bi bi-chat-dots me-1"></i> Entrar al Foro
                        </a>
                        <span class="small text-muted">Creado por: {{ $forum->creator->name }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    @endif
</div>

<!-- Modal Crear Foro -->
@if (Auth::user()->role->value === 'teacher' && $unit->teachingAssignment->teacher_id === Auth::id())
    <div class="modal fade" id="createForumModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('forums.store') }}">
                    @csrf
                    <input type="hidden" name="unit_id" value="{{ $unit->id }}">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Crear Foro de Discusión</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Título del Foro</label>
                            <input type="text" name="title" class="form-control" placeholder="ej: Debate sobre el modernismo ecuatoriano" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Descripción o Indicaciones</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Pregunta disparadora o reglas del debate..."></textarea>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="locked" value="1" id="lockCheck">
                            <label class="form-check-label fw-semibold" for="lockCheck">
                                Iniciar foro bloqueado (Lectura únicamente)
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary fw-semibold">Guardar Foro</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
@endsection
