@extends('layouts.app')
@section('title', 'Editar Usuario')
@section('topbar-title', 'Editar Usuario')

@section('content')

<div class="al-breadcrumb">
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="sep">/</span>
    <a href="{{ route('users.index') }}">Usuarios</a>
    <span class="sep">/</span>
    <span>Editar {{ $user->name }}</span>
</div>

<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="al-card">
            <div class="al-card-header">
                <span class="al-card-header-title">
                    <i class="bi bi-pencil-square text-primary me-1"></i> Editar Usuario — {{ $user->name }}
                </span>
                <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Volver
                </a>
            </div>
            <div class="al-card-body">
                <form method="POST" action="{{ route('users.update', $user) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="institutional_code" class="form-label">Código Institucional</label>
                        <input type="text" class="form-control @error('institutional_code') is-invalid @enderror" id="institutional_code" name="institutional_code" value="{{ old('institutional_code', $user->institutional_code) }}" required>
                        @error('institutional_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre Completo</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Correo Electrónico</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label">Rol de Usuario</label>
                        <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
                            @foreach (\App\Enums\UserRole::cases() as $role)
                                <option value="{{ $role->value }}" {{ old('role', $user->role->value) === $role->value ? 'selected' : '' }}>
                                    {{ strtoupper($role->value) }}
                                </option>
                            @endforeach
                        </select>
                        @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-check mb-4">
                        <input type="checkbox" class="form-check-input" id="active" name="active" value="1" {{ old('active', $user->active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="active">Usuario Activo en el sistema</label>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="bi bi-check-circle-fill me-1"></i> Actualizar Datos
                        </button>
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
