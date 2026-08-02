@extends('layouts.app')
@section('title', 'Gestión de Usuarios')
@section('topbar-title', 'Usuarios Institucionales')

@section('content')

<div class="al-breadcrumb">
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="sep">/</span>
    <span>Usuarios</span>
</div>

<div class="al-page-header">
    <div>
        <h1 class="al-page-header-title">Gestión de Usuarios</h1>
        <p class="al-page-header-sub">Administración de cuentas de acceso, roles y estados institucionales</p>
    </div>
    <div>
        <a href="{{ route('users.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus-fill me-1"></i> Crear Usuario
        </a>
    </div>
</div>

{{-- Filters Card --}}
<div class="al-card mb-4">
    <div class="al-card-body">
        <form method="GET" action="{{ route('users.index') }}" class="row g-3">
            <div class="col-12 col-md-5">
                <label class="form-label visually-hidden">Buscar</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Buscar por código, nombre o email…" value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label visually-hidden">Rol</label>
                <select name="role" class="form-select">
                    <option value="">-- Todos los Roles --</option>
                    @foreach (\App\Enums\UserRole::cases() as $role)
                        <option value="{{ $role->value }}" {{ request('role') === $role->value ? 'selected' : '' }}>
                            {{ strtoupper($role->value) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">
                    <i class="bi bi-funnel-fill me-1"></i> Filtrar
                </button>
                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Limpiar</a>
            </div>
        </form>
    </div>
</div>

{{-- Users Table Card --}}
<div class="al-card">
    <div class="al-card-body-flush">
        @if ($users->isEmpty())
            @include('components.empty-state', ['icon' => 'people', 'title' => 'Sin usuarios', 'message' => 'No se encontraron usuarios con los criterios seleccionados.'])
        @else
            <div class="table-responsive">
                <table class="al-table">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Rol</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td><code>{{ $user->institutional_code }}</code></td>
                                <td class="fw-bold text-dark">{{ $user->name }}</td>
                                <td class="text-muted">{{ $user->email }}</td>
                                <td>
                                    <span class="badge badge-role-{{ $user->role->value }}">
                                        {{ strtoupper($user->role->value) }}
                                    </span>
                                </td>
                                <td>
                                    @if ($user->active)
                                        <span class="badge badge-active"><i class="bi bi-check-circle me-1"></i> Activo</span>
                                    @else
                                        <span class="badge badge-inactive"><i class="bi bi-x-circle me-1"></i> Inactivo</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-primary" title="Editar datos">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>

                                        <form method="POST" action="{{ route('users.toggle-active', $user) }}" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            @if ($user->active)
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Desactivar cuenta" data-confirm="¿Está seguro de desactivar al usuario {{ $user->name }}?">
                                                    <i class="bi bi-slash-circle-fill"></i>
                                                </button>
                                            @else
                                                <button type="submit" class="btn btn-sm btn-outline-success" title="Activar cuenta">
                                                    <i class="bi bi-check-circle-fill"></i>
                                                </button>
                                            @endif
                                        </form>

                                        {{-- Reset Password Trigger --}}
                                        <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#resetModal{{ $user->id }}" title="Restablecer clave">
                                            <i class="bi bi-key-fill"></i>
                                        </button>
                                    </div>

                                    {{-- Modal Restablecer Contraseña --}}
                                    <div class="modal fade text-start" id="resetModal{{ $user->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 shadow-lg" style="border-radius:var(--al-radius-lg);">
                                                <form method="POST" action="{{ route('users.reset-password', $user) }}">
                                                    @csrf
                                                    <div class="modal-header border-bottom px-4 py-3">
                                                        <h5 class="modal-title fw-bold fs-6">
                                                            <i class="bi bi-key-fill text-warning me-2"></i> Restablecer Contraseña
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                                    </div>
                                                    <div class="modal-body p-4">
                                                        <p class="small text-muted mb-3">
                                                            Usuario: <strong>{{ $user->name }}</strong> (<code>{{ $user->email }}</code>)
                                                        </p>
                                                        <div class="mb-3">
                                                            <label class="form-label">Nueva Contraseña Temporal</label>
                                                            <input type="password" name="password" class="form-control" required minlength="8" placeholder="Mínimo 8 caracteres">
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-top px-4 py-3">
                                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
                                                        <button type="submit" class="btn btn-warning btn-sm fw-semibold">
                                                            <i class="bi bi-check2 me-1"></i> Guardar Nueva Clave
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-3 border-top">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>

@endsection
