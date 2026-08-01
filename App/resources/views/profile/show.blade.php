@extends('layouts.app')

@section('title', 'Mi Perfil')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card al-card mb-4">
            <div class="card-header al-card-header">
                <i class="bi bi-person-gear me-2 text-primary"></i> Información Personal
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="institutional_code" class="form-label fw-semibold">Código Institucional</label>
                        <input type="text" class="form-control bg-light" id="institutional_code" value="{{ $user->institutional_code }}" disabled>
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label fw-semibold">Rol Asignado</label>
                        <input type="text" class="form-control bg-light" id="role" value="{{ strtoupper($user->role->value) }}" disabled>
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nombre Completo</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label fw-semibold">Correo Electrónico</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                    </div>

                    <button type="submit" class="btn btn-primary fw-semibold">
                        <i class="bi bi-save me-1"></i> Guardar Cambios
                    </button>
                </form>
            </div>
        </div>

        <div class="card al-card">
            <div class="card-header al-card-header">
                <i class="bi bi-key me-2 text-danger"></i> Cambiar Contraseña
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="current_password" class="form-label fw-semibold">Contraseña Actual</label>
                        <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password" required placeholder="••••••••">
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Nueva Contraseña</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required placeholder="••••••••">
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold">Confirmar Nueva Contraseña</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required placeholder="••••••••">
                    </div>

                    <button type="submit" class="btn btn-danger fw-semibold">
                        <i class="bi bi-shield-lock me-1"></i> Actualizar Contraseña
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
