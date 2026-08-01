@extends('layouts.app')

@section('title', 'Crear Usuario')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card al-card">
            <div class="card-header al-card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-person-plus-fill me-2 text-primary"></i> Crear Nuevo Usuario</span>
                <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-secondary">Volver</a>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('users.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="institutional_code" class="form-label fw-semibold">Código Institucional</label>
                        <input type="text" class="form-control @error('institutional_code') is-invalid @enderror" id="institutional_code" name="institutional_code" value="{{ old('institutional_code') }}" required placeholder="ej: EST-010 o DOC-005">
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nombre Completo</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required placeholder="Nombre y Apellidos">
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Correo Electrónico</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required placeholder="correo@aulaletras.test">
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label fw-semibold">Rol de Usuario</label>
                        <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
                            <option value="">-- Seleccionar Rol --</option>
                            @foreach (\App\Enums\UserRole::cases() as $role)
                                <option value="{{ $role->value }}" {{ old('role') === $role->value ? 'selected' : '' }}>
                                    {{ strtoupper($role->value) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Contraseña Inicial</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required minlength="8" placeholder="Mínimo 8 caracteres">
                    </div>

                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="active" name="active" value="1" {{ old('active', true) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="active">Usuario Activo</label>
                    </div>

                    <button type="submit" class="btn btn-primary fw-semibold w-100">
                        <i class="bi bi-person-check-fill me-1"></i> Guardar Usuario
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
