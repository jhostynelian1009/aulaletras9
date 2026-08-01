@extends('layouts.app')

@section('title', 'Editar Usuario')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card al-card">
            <div class="card-header al-card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-pencil-square me-2 text-primary"></i> Editar Usuario — {{ $user->name }}</span>
                <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-secondary">Volver</a>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('users.update', $user) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="institutional_code" class="form-label fw-semibold">Código Institucional</label>
                        <input type="text" class="form-control @error('institutional_code') is-invalid @enderror" id="institutional_code" name="institutional_code" value="{{ old('institutional_code', $user->institutional_code) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nombre Completo</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Correo Electrónico</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label fw-semibold">Rol de Usuario</label>
                        <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
                            @foreach (\App\Enums\UserRole::cases() as $role)
                                <option value="{{ $role->value }}" {{ old('role', $user->role->value) === $role->value ? 'selected' : '' }}>
                                    {{ strtoupper($role->value) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="active" name="active" value="1" {{ old('active', $user->active) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="active">Usuario Activo</label>
                    </div>

                    <button type="submit" class="btn btn-primary fw-semibold w-100">
                        <i class="bi bi-save me-1"></i> Actualizar Usuario
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
