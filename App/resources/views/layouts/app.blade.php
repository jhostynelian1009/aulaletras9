<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AulaLetras 9') - Plataforma Académica</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Top Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm sticky-top">
        <div class="container-fluid px-4">
            <a class="navbar-brand navbar-brand-al d-flex align-items-center" href="{{ route('dashboard') }}">
                <i class="bi bi-book-half me-2 fs-4"></i>
                <span>AulaLetras 9</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-bold' : '' }}" href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('announcements.*') ? 'active fw-bold' : '' }}" href="{{ route('announcements.index') }}">
                            <i class="bi bi-megaphone me-1"></i> Anuncios
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('messages.*') ? 'active fw-bold' : '' }}" href="{{ route('messages.index') }}">
                            <i class="bi bi-envelope me-1"></i> Mensajería
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('reports.*') ? 'active fw-bold' : '' }}" href="{{ route('reports.index') }}">
                            <i class="bi bi-graph-up me-1"></i> Reportes
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('grades.*') ? 'active fw-bold' : '' }}" href="{{ route('grades.index') }}">
                            <i class="bi bi-journal-check me-1"></i> Notas
                        </a>
                    </li>

                    @if (Auth::user()->role === \App\Enums\UserRole::ADMIN)
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ request()->routeIs('users.*') ? 'active fw-bold' : '' }}" href="#" id="usersDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-people-fill me-1"></i> Usuarios
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('users.index') }}"><i class="bi bi-list-ul me-2"></i> Listado de Usuarios</a></li>
                                <li><a class="dropdown-item" href="{{ route('users.create') }}"><i class="bi bi-person-plus-fill me-2"></i> Crear Usuario</a></li>
                            </ul>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ request()->routeIs('academic-years.*', 'subjects.*', 'courses.*', 'parallels.*') ? 'active fw-bold' : '' }}" href="#" id="academicDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-bank me-1"></i> Estructura
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('academic-years.index') }}"><i class="bi bi-calendar-event me-2"></i> Años Lectivos</a></li>
                                <li><a class="dropdown-item" href="{{ route('courses.index') }}"><i class="bi bi-journals me-2"></i> Cursos</a></li>
                                <li><a class="dropdown-item" href="{{ route('parallels.index') }}"><i class="bi bi-diagram-3 me-2"></i> Paralelos</a></li>
                                <li><a class="dropdown-item" href="{{ route('subjects.index') }}"><i class="bi bi-journal-bookmark me-2"></i> Asignaturas</a></li>
                            </ul>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ request()->routeIs('teaching-assignments.*', 'enrollments.*') ? 'active fw-bold' : '' }}" href="#" id="assignmentsDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-workspace me-1"></i> Asignaciones
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('teaching-assignments.index') }}"><i class="bi bi-person-badge me-2"></i> Asignaciones Docentes</a></li>
                                <li><a class="dropdown-item" href="{{ route('enrollments.index') }}"><i class="bi bi-card-checklist me-2"></i> Matrículas de Estudiantes</a></li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('backups.*') ? 'active fw-bold' : '' }}" href="{{ route('backups.index') }}">
                                <i class="bi bi-database me-1"></i> Respaldos
                            </a>
                        </li>
                    @endif
                </ul>

                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item me-3">
                        <span class="badge badge-role-{{ Auth::user()->role->value }} rounded-pill px-3 py-2">
                            <i class="bi bi-shield-check me-1"></i> {{ strtoupper(Auth::user()->role->value) }}
                        </span>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center text-white" href="#" id="userMenu" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle fs-5 me-2"></i>
                            <span>{{ Auth::user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow">
                            <li><a class="dropdown-item" href="{{ route('profile.show') }}"><i class="bi bi-person-gear me-2"></i> Mi Perfil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i> Cerrar Sesión
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <main class="container-fluid px-4 py-4 flex-grow-1">
        @include('components.alerts')
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-top py-3 text-center text-muted small mt-auto">
        <div class="container-fluid px-4">
            <span>AulaLetras 9 &copy; {{ date('Y') }} — Plataforma Académica de Lengua y Literatura 9no EGB.</span>
        </div>
    </footer>
</body>
</html>
