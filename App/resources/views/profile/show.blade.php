@extends('layouts.app')
@section('title', 'Mi Perfil')
@section('topbar-title', 'Mi Perfil de Usuario')

@section('content')

<div class="al-breadcrumb">
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="sep">/</span>
    <span>Mi Perfil</span>
</div>

<div class="al-page-header">
    <div>
        <h1 class="al-page-header-title">Mi Perfil</h1>
        <p class="al-page-header-sub">Actualización de datos personales y seguridad de la cuenta</p>
    </div>
</div>

<div class="row justify-content-center g-4">
    <div class="col-12 col-md-8 col-lg-6">

        {{-- Personal Info Card --}}
        <div class="al-card mb-4">
            <div class="al-card-header">
                <span class="al-card-header-title"><i class="bi bi-person-gear text-primary"></i> Información Personal</span>
            </div>
            <div class="al-card-body">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label">Código Institucional</label>
                            <input type="text" class="form-control bg-light" value="{{ $user->institutional_code }}" disabled>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Rol Asignado</label>
                            <input type="text" class="form-control bg-light" value="{{ strtoupper($user->role->value) }}" disabled>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre Completo</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label">Correo Electrónico</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check-circle-fill me-1"></i> Guardar Cambios
                    </button>
                </form>
            </div>
        </div>

        {{-- Security Card --}}
        <div class="al-card">
            <div class="al-card-header">
                <span class="al-card-header-title"><i class="bi bi-shield-lock-fill text-danger"></i> Cambiar Contraseña</span>
            </div>
            <div class="al-card-body">
                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="current_password" class="form-label">Contraseña Actual</label>
                        <div class="input-group">
                            <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password" required placeholder="••••••••">
                            <button type="button" class="input-group-text" data-password-toggle="current_password"><i class="bi bi-eye"></i></button>
                        </div>
                        @error('current_password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Nueva Contraseña</label>
                        <div class="input-group">
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required minlength="8" placeholder="Mínimo 8 caracteres">
                            <button type="button" class="input-group-text" data-password-toggle="password"><i class="bi bi-eye"></i></button>
                        </div>
                        @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">Confirmar Nueva Contraseña</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required placeholder="••••••••">
                            <button type="button" class="input-group-text" data-password-toggle="password_confirmation"><i class="bi bi-eye"></i></button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-danger w-100">
                        <i class="bi bi-key-fill me-1"></i> Actualizar Contraseña
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

@endsection
