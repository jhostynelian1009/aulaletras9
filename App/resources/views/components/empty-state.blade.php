@props(['icon' => 'bi-inbox', 'title' => 'No hay registros', 'message' => 'No se encontraron datos disponibles en este momento.'])

<div class="text-center py-5 px-3">
    <div class="display-4 text-muted mb-3">
        <i class="bi {{ $icon }}"></i>
    </div>
    <h5 class="fw-semibold text-secondary">{{ $title }}</h5>
    <p class="text-muted small mb-0">{{ $message }}</p>
</div>
