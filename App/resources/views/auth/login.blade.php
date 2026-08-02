@extends('layouts.guest')

@section('content')

{{-- Mobile brand --}}
<div class="d-lg-none text-center mb-4">
    <div style="width:52px;height:52px;background:var(--al-primary);border-radius:.875rem;display:flex;align-items:center;justify-content:center;margin:0 auto .75rem;font-size:1.5rem;color:#fff;">
        <i class="bi bi-book-half"></i>
    </div>
    <h5 style="font-weight:800;color:var(--al-text);margin-bottom:.2rem;">AulaLetras 9</h5>
    <small class="text-muted">Plataforma Académica</small>
</div>

<h1 style="font-size:1.5rem;font-weight:800;color:var(--al-text);margin-bottom:.375rem;">Bienvenido/a</h1>
<p class="text-muted mb-4" style="font-size:.9rem;">Ingrese sus credenciales institucionales para continuar</p>

@include('components.alerts')

<form method="POST" action="{{ route('login') }}" id="login-form">
    @csrf

    <div class="mb-3">
        <label for="email" class="form-label">Correo Institucional</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email"
                   class="form-control @error('email') is-invalid @enderror"
                   id="email" name="email"
                   value="{{ old('email') }}"
                   autocomplete="email"
                   autofocus required
                   placeholder="usuario@institucion.edu.ec">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="mb-4">
        <label for="password" class="form-label">Contraseña</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password"
                   class="form-control @error('password') is-invalid @enderror"
                   id="password" name="password"
                   autocomplete="current-password" required
                   placeholder="••••••••">
            <button type="button" class="input-group-text" style="cursor:pointer;"
                    data-password-toggle="password"
                    aria-label="Mostrar u ocultar contraseña">
                <i class="bi bi-eye"></i>
            </button>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="form-check mb-4">
        <input type="checkbox" class="form-check-input" id="remember" name="remember">
        <label class="form-check-label text-muted" for="remember" style="font-size:.85rem;">Recordar mi sesión</label>
    </div>

    <button type="submit" class="btn btn-primary w-100 py-2" id="loginBtn" style="font-size:.9375rem;">
        <i class="bi bi-box-arrow-in-right me-1" id="loginBtnIcon"></i> <span id="loginBtnText">Iniciar Sesión</span>
    </button>
</form>

<p class="text-center text-muted mt-4 pt-3 border-top" style="font-size:.775rem;">
    Acceso exclusivo para usuarios registrados por la administración institucional.
</p>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('login-form');
    const btn = document.getElementById('loginBtn');
    const icon = document.getElementById('loginBtnIcon');
    const text = document.getElementById('loginBtnText');

    if (form && btn) {
        form.addEventListener('submit', function() {
            if (typeof form.checkValidity === 'function' && !form.checkValidity()) {
                return;
            }
            setTimeout(function() {
                btn.disabled = true;
                if (icon) icon.className = 'spinner-border spinner-border-sm me-2';
                if (text) text.textContent = 'Verificando…';
            }, 0);
        });
    }
});
</script>
@endpush
@endsection
