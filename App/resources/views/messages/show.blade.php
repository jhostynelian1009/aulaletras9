@extends('layouts.app')

@section('title', 'Ver Mensaje')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card al-card shadow-sm mb-4">
            <div class="card-header al-card-header bg-primary text-white p-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-white"><i class="bi bi-envelope me-2"></i> {{ $message->subject }}</h5>
                <a href="{{ route('messages.index') }}" class="btn btn-sm btn-light fw-semibold">Volver</a>
            </div>
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                    <div>
                        <div class="small text-muted">De: <strong>{{ $message->sender->name }}</strong> ({{ strtoupper($message->sender->role->value) }})</div>
                        <div class="small text-muted">Para: <strong>{{ $message->recipient->name }}</strong> ({{ strtoupper($message->recipient->role->value) }})</div>
                    </div>
                    <div class="text-end small text-muted">
                        {{ $message->created_at->format('d/m/Y H:i') }}
                    </div>
                </div>

                <div class="p-3 bg-light rounded text-dark fs-6" style="white-space: pre-wrap;">{{ $message->body }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
