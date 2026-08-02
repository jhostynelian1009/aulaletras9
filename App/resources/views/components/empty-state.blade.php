<div class="al-empty">
    <div class="al-empty-icon">
        <i class="bi bi-{{ $icon ?? 'inbox' }}"></i>
    </div>
    <div class="al-empty-title">{{ $title ?? 'Sin datos' }}</div>
    <p class="al-empty-msg">{{ $message ?? 'No hay elementos para mostrar.' }}</p>
    @if(isset($action) && isset($actionLabel))
    <a href="{{ $action }}" class="btn btn-sm btn-primary mt-2">
        <i class="bi bi-plus-lg me-1"></i>{{ $actionLabel }}
    </a>
    @endif
</div>
