@extends('layouts.app')

@section('title', 'Gestión de Usuarios')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Gestión de Usuarios</h3>
        <p class="text-muted mb-0">Administración de cuentas institucionales del sistema</p>
    </div>
    <div>
        <a href="{{ route('users.create') }}" class="btn btn-primary fw-semibold">
            <i class="bi bi-person-plus-fill me-1"></i> Crear Usuario
        </a>
    </div>
</div>

<div class="card al-card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('users.index') }}" class="row g-3">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Buscar por código, nombre o email..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-4">
                <select name="role" class="form-select">
                    <option value="">-- Todos los Roles --</option>
                    @foreach (\App\Enums\UserRole::cases() as $role)
                        <option value="{{ $role->value }}" {{ request('role') === $role->value ? 'selected' : '' }}>
                            {{ strtoupper($role->value) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-secondary w-100 fw-semibold">Filtrar</button>
                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<div class="card al-card">
    <div class="card-body p-0">
        @if ($users->isEmpty())
            @include('components.empty-state', ['title' => 'Sin usuarios encontrados', 'message' => 'No hay usuarios registradas que coincidan con los criterios de búsqueda.'])
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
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
                                <td class="fw-bold">{{ $user->institutional_code }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td><span class="badge badge-role-{{ $user->role->value }}">{{ strtoupper($user->role->value) }}</span></td>
                                <td>
                                    @if ($user->active)
                                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Activo</span>
                                    @else
                                        <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i> Inactivo</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-primary me-1" title="Editar">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>

                                    <form method="POST" action="{{ route('users.toggle-active', $user) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        @if ($user->active)
                                            <button type="submit" class="btn btn-sm btn-outline-danger me-1" title="Desactivar" onclick="return confirm('¿Desactivar este usuario?')">
                                                <i class="bi bi-slash-circle-fill"></i>
                                            </button>
                                        @else
                                            <button type="submit" class="btn btn-sm btn-outline-success me-1" title="Activar">
                                                <i class="bi bi-check-circle-fill"></i>
                                            </button>
                                        @endif
                                    </form>

                                    <!-- Reset password modal trigger -->
                                    <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#resetModal{{ $user->id }}" title="Restablecer Contraseña">
                                        <i class="bi bi-key-fill"></i>
                                    </button>

                                    <!-- Modal Restablecer Contraseña -->
                                    <div class="modal fade text-start" id="resetModal{{ $user->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form method="POST" action="{{ route('users.reset-password', $user) }}">
                                                    @csrf
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Restablecer Contraseña — {{ $user->name }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">Nueva Contraseña Temporal</label>
                                                            <input type="password" name="password" class="form-control" required minlength="8" placeholder="Mínimo 8 caracteres">
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                        <button type="submit" class="btn btn-warning fw-semibold">Restablecer</button>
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
