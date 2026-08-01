@extends('layouts.app')

@section('title', 'Mensajes Enviados')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Mensajería Interna</h3>
        <p class="text-muted mb-0">Mensajes Enviados</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('messages.index') }}" class="btn btn-outline-secondary"><i class="bi bi-inbox me-1"></i> Entradas</a>
    </div>
</div>

<div class="card al-card shadow-sm">
    <div class="card-body p-0">
        @if ($messages->isEmpty())
            @include('components.empty-state', ['title' => 'Sin mensajes enviados', 'message' => 'Aún no ha enviado mensajes internos.'])
        @else
            <div class="list-group list-group-flush">
                @foreach ($messages as $msg)
                    <a href="{{ route('messages.show', $msg) }}" class="list-group-item list-group-item-action p-3 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="small text-muted">Para:</span>
                                <span class="fw-bold text-dark">{{ $msg->recipient->name }}</span>
                                <span class="badge bg-secondary" style="font-size: 0.7rem;">{{ strtoupper($msg->recipient->role->value) }}</span>
                            </div>
                            <h6 class="mb-1 text-primary fw-semibold">{{ $msg->subject }}</h6>
                            <p class="small text-muted mb-0">{{ Str::limit($msg->body, 90) }}</p>
                        </div>
                        <div class="text-end small text-muted">
                            {{ $msg->created_at->format('d/m/Y H:i') }}
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="p-3">
                {{ $messages->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
