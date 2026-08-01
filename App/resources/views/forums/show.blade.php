@extends('layouts.app')

@section('title', $forum->title)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <span class="badge {{ $forum->locked ? 'bg-danger' : 'bg-success' }} mb-1">
            {{ $forum->locked ? 'FORO BLOQUEADO' : 'FORO ABIERTO' }}
        </span>
        <h3 class="fw-bold text-primary mb-1">{{ $forum->title }}</h3>
        <p class="text-muted mb-0">{{ $forum->description }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('forums.index', $forum->unit_id) }}" class="btn btn-outline-secondary">Volver a Foros</a>
        @if (Auth::user()->role->value === 'teacher' && $forum->unit->teachingAssignment->teacher_id === Auth::id())
            <form method="POST" action="{{ route('forums.toggle-lock', $forum) }}">
                @csrf
                <button type="submit" class="btn {{ $forum->locked ? 'btn-outline-success' : 'btn-outline-danger' }}">
                    <i class="bi {{ $forum->locked ? 'bi-unlock' : 'bi-lock' }} me-1"></i>
                    {{ $forum->locked ? 'Desbloquear Foro' : 'Bloquear Foro' }}
                </button>
            </form>
        @endif
    </div>
</div>

<div class="card al-card mb-4 shadow-sm">
    <div class="card-header al-card-header bg-light">
        <i class="bi bi-chat-right-text me-2 text-primary"></i> Intervenciones y Debate
    </div>
    <div class="card-body p-4">
        @include('components.alerts')

        @if (! $forum->locked || Auth::user()->role->value === 'teacher' || Auth::user()->role->value === 'admin' || Auth::user()->role->value === 'rector')
            <form method="POST" action="{{ route('forums.posts.store', $forum) }}" class="mb-4 p-3 bg-light rounded border">
                @csrf
                <label class="form-label fw-semibold">Nueva Intervención:</label>
                <textarea name="body" class="form-control mb-2" rows="3" placeholder="Escriba su argumento o comentario..." required></textarea>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary fw-semibold btn-sm">
                        <i class="bi bi-send-fill me-1"></i> Publicar en Foro
                    </button>
                </div>
            </form>
        @else
            <div class="alert alert-warning mb-4">
                <i class="bi bi-lock-fill me-1"></i> Este foro se encuentra bloqueado por el docente. No se permiten nuevas publicaciones.
            </div>
        @endif

        @if ($forum->posts->isEmpty())
            @include('components.empty-state', ['title' => 'Sin respuestas aún', 'message' => 'Sé el primero en participar en este foro de discusión.'])
        @else
            <div class="vstack gap-3">
                @foreach ($forum->posts as $post)
                    <div class="p-3 border rounded bg-white shadow-sm">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-bold text-dark"><i class="bi bi-person-circle text-primary me-1"></i> {{ $post->user->name }} <span class="badge bg-secondary ms-1">{{ strtoupper($post->user->role->value) }}</span></span>
                            <span class="small text-muted">{{ $post->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <p class="text-secondary mb-2">{!! nl2br(e($post->body)) !!}</p>

                        <!-- Respuestas anidadas -->
                        @if ($post->replies->isNotEmpty())
                            <div class="ms-4 mt-3 border-start ps-3 vstack gap-2">
                                @foreach ($post->replies as $reply)
                                    <div class="p-2 bg-light rounded">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <strong class="small text-dark">{{ $reply->user->name }}</strong>
                                            <span class="small text-muted" style="font-size: 0.75rem;">{{ $reply->created_at->format('d/m/Y H:i') }}</span>
                                        </div>
                                        <div class="small text-secondary">{!! nl2br(e($reply->body)) !!}</div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        @if (! $forum->locked || Auth::user()->role->value !== 'student')
                            <div class="mt-2 text-end">
                                <button class="btn btn-sm btn-link text-decoration-none p-0 text-primary" type="button" data-bs-toggle="collapse" data-bs-target="#replyForm{{ $post->id }}">
                                    <i class="bi bi-reply me-1"></i> Responder
                                </button>
                            </div>
                            <div class="collapse mt-2" id="replyForm{{ $post->id }}">
                                <form method="POST" action="{{ route('forums.posts.store', $forum) }}" class="p-2 bg-light rounded border">
                                    @csrf
                                    <input type="hidden" name="parent_id" value="{{ $post->id }}">
                                    <textarea name="body" class="form-control form-control-sm mb-2" rows="2" placeholder="Escriba su respuesta..." required></textarea>
                                    <div class="text-end">
                                        <button type="submit" class="btn btn-sm btn-primary fw-semibold">Enviar Respuesta</button>
                                    </div>
                                </form>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
