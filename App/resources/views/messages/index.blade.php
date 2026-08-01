@extends('layouts.app')

@section('title', 'Bandeja de Entrada — Mensajería')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Mensajería Interna</h3>
        <p class="text-muted mb-0">Bandeja de Entrada</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('messages.sent') }}" class="btn btn-outline-secondary"><i class="bi bi-send me-1"></i> Enviados</a>
        <button class="btn btn-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#sendMessageModal">
            <i class="bi bi-pencil-square me-1"></i> Redactar Mensaje
        </button>
    </div>
</div>

<div class="card al-card shadow-sm">
    <div class="card-body p-0">
        @if ($messages->isEmpty())
            @include('components.empty-state', ['title' => 'Bandeja vacía', 'message' => 'No ha recibido ningún mensaje.'])
        @else
            <div class="list-group list-group-flush">
                @foreach ($messages as $msg)
                    <a href="{{ route('messages.show', $msg) }}" class="list-group-item list-group-item-action p-3 d-flex justify-content-between align-items-center {{ $msg->read_at ? '' : 'bg-light border-start border-primary border-4' }}">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="fw-bold text-dark">{{ $msg->sender->name }}</span>
                                <span class="badge bg-secondary" style="font-size: 0.7rem;">{{ strtoupper($msg->sender->role->value) }}</span>
                                @if (! $msg->read_at)
                                    <span class="badge bg-primary">NUEVO</span>
                                @endif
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

<!-- Modal Redactar Mensaje -->
<div class="modal fade" id="sendMessageModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('messages.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Redactar Nuevo Mensaje</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Destinatario Autorizado</label>
                        <select name="recipient_id" class="form-select" required>
                            <option value="">Seleccione destinatario...</option>
                            @foreach ($allowedRecipients as $recipient)
                                <option value="{{ $recipient->id }}">{{ $recipient->name }} ({{ strtoupper($recipient->role->value) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Asunto</label>
                        <input type="text" name="subject" class="form-control" placeholder="Asunto del mensaje..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Mensaje</label>
                        <textarea name="body" class="form-control" rows="4" placeholder="Escriba su mensaje aquí..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Enviar Mensaje</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
