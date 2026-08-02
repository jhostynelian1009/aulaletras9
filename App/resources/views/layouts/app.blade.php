@php
    use App\Enums\UserRole;
    $user = Auth::user();
    $role = $user?->role;
    $isAdmin   = $role === UserRole::ADMIN;
    $isTeacher = $role === UserRole::TEACHER;
    $isStudent = $role === UserRole::STUDENT;
    $isRector  = $role === UserRole::RECTOR;

    // Helper for active nav
    $navActive = fn(string|array $routes) => request()->routeIs($routes) ? 'active' : '';
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="AulaLetras 9 — Plataforma Académica">
    <title>@yield('title', 'Dashboard') — AulaLetras 9</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body>

{{-- Overlay for mobile sidebar --}}
<div class="al-sidebar-overlay" id="alOverlay"></div>

<div class="al-wrapper">

    {{-- ========= SIDEBAR ========= --}}
    <aside class="al-sidebar" id="alSidebar" aria-label="Navegación principal">

        <a href="{{ route('dashboard') }}" class="al-sidebar-brand">
            <div class="al-sidebar-brand-icon">
                <i class="bi bi-book-half"></i>
            </div>
            <div>
                <span class="al-sidebar-brand-name">AulaLetras 9</span>
                <span class="al-sidebar-brand-sub">Plataforma Académica</span>
            </div>
        </a>

        <nav class="al-nav" aria-label="Menú principal">

            {{-- Dashboard --}}
            <a href="{{ route('dashboard') }}" class="al-nav-link {{ $navActive('dashboard') }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            {{-- Comunicación (todos los roles) --}}
            <div class="al-nav-section-title">Comunicación</div>
            <a href="{{ route('announcements.index') }}" class="al-nav-link {{ $navActive('announcements.*') }}">
                <i class="bi bi-megaphone"></i> Anuncios
            </a>
            <a href="{{ route('messages.index') }}" class="al-nav-link {{ $navActive('messages.*') }}">
                <i class="bi bi-envelope"></i> Mensajería
            </a>

            {{-- Académico: Docente y Estudiante --}}
            @if ($isTeacher || $isStudent)
            <div class="al-nav-section-title">Académico</div>
                @if ($isTeacher)
                <a href="{{ route('teaching-assignments.index') }}" class="al-nav-link {{ $navActive(['teaching-assignments.*','units.*','activities.*','forums.*']) }}">
                    <i class="bi bi-person-badge"></i> Mis Asignaciones
                </a>
                @endif
                @if ($isStudent)
                <a href="{{ route('grades.index') }}" class="al-nav-link {{ $navActive('grades.*') }}">
                    <i class="bi bi-journal-check"></i> Mis Notas
                </a>
                @endif
            @endif

            {{-- Reportes: Rector + Admin --}}
            @if ($isAdmin || $isRector)
            <div class="al-nav-section-title">Reportes</div>
            <a href="{{ route('reports.index') }}" class="al-nav-link {{ $navActive('reports.*') }}">
                <i class="bi bi-graph-up-arrow"></i> Reportes Académicos
            </a>
            <a href="{{ route('grades.index') }}" class="al-nav-link {{ $navActive('grades.*') }}">
                <i class="bi bi-journal-check"></i> Notas y Calificaciones
            </a>
            @endif

            {{-- Admin only --}}
            @if ($isAdmin)
            <div class="al-nav-section-title">Administración</div>
            <a href="{{ route('users.index') }}" class="al-nav-link {{ $navActive('users.*') }}">
                <i class="bi bi-people"></i> Usuarios
            </a>

            <div class="al-nav-section-title">Estructura Académica</div>
            <a href="{{ route('academic-years.index') }}" class="al-nav-link {{ $navActive('academic-years.*') }}">
                <i class="bi bi-calendar-event"></i> Años Lectivos
            </a>
            <a href="{{ route('courses.index') }}" class="al-nav-link {{ $navActive('courses.*') }}">
                <i class="bi bi-journals"></i> Cursos
            </a>
            <a href="{{ route('parallels.index') }}" class="al-nav-link {{ $navActive('parallels.*') }}">
                <i class="bi bi-diagram-3"></i> Paralelos
            </a>
            <a href="{{ route('subjects.index') }}" class="al-nav-link {{ $navActive('subjects.*') }}">
                <i class="bi bi-journal-bookmark"></i> Asignaturas
            </a>
            <a href="{{ route('teaching-assignments.index') }}" class="al-nav-link {{ $navActive('teaching-assignments.*') }}">
                <i class="bi bi-person-workspace"></i> Asignaciones Docentes
            </a>
            <a href="{{ route('enrollments.index') }}" class="al-nav-link {{ $navActive('enrollments.*') }}">
                <i class="bi bi-card-checklist"></i> Matrículas
            </a>

            <div class="al-nav-section-title">Sistema</div>
            <a href="{{ route('backups.index') }}" class="al-nav-link {{ $navActive('backups.*') }}">
                <i class="bi bi-database-fill-gear"></i> Respaldos
            </a>
            @endif

            {{-- Profile (all) --}}
            <div class="al-nav-section-title">Cuenta</div>
            <a href="{{ route('profile.show') }}" class="al-nav-link {{ $navActive('profile.*') }}">
                <i class="bi bi-person-gear"></i> Mi Perfil
            </a>

            <div style="padding:.5rem 1.25rem 1rem;">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="al-nav-link w-100 text-start border-0 bg-transparent"
                            style="color:var(--al-sidebar-text);">
                        <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                    </button>
                </form>
            </div>
        </nav>
    </aside>

    {{-- ========= MAIN ========= --}}
    <div class="al-main">

        {{-- Topbar --}}
        <header class="al-topbar">
            <button class="al-hamburger" id="alHamburger" aria-label="Abrir menú" aria-controls="alSidebar">
                <i class="bi bi-list" style="font-size:1.375rem;"></i>
            </button>

            <span class="al-topbar-title d-none d-sm-block">@yield('topbar-title', 'AulaLetras 9')</span>

            <div class="al-topbar-actions ms-auto">
                <a href="{{ route('announcements.index') }}" class="al-icon-btn" title="Anuncios">
                    <i class="bi bi-megaphone"></i>
                </a>
                <a href="{{ route('messages.index') }}" class="al-icon-btn" title="Mensajes">
                    <i class="bi bi-envelope"></i>
                </a>

                <div class="dropdown ms-1">
                    <button class="d-flex align-items-center gap-2 border-0 bg-transparent" style="cursor:pointer;padding:.25rem .375rem;border-radius:.5rem;" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="al-topbar-avatar">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>
                        <div class="d-none d-md-block text-start" style="line-height:1.2;">
                            <div style="font-size:.8rem;font-weight:700;color:var(--al-text);">{{ Str::limit($user->name, 20) }}</div>
                            <div style="font-size:.7rem;color:var(--al-text-3);">{{ strtoupper($user->role->value) }}</div>
                        </div>
                        <i class="bi bi-chevron-down d-none d-md-block" style="font-size:.7rem;color:var(--al-text-3);"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow" style="min-width:180px;">
                        <li class="px-3 py-2 border-bottom mb-1">
                            <div style="font-size:.8rem;font-weight:700;">{{ $user->name }}</div>
                            <div style="font-size:.72rem;color:var(--al-text-3);">{{ $user->email }}</div>
                        </li>
                        <li><a class="dropdown-item" href="{{ route('profile.show') }}"><i class="bi bi-person-gear me-2"></i>Mi Perfil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Cerrar Sesión
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        {{-- Content --}}
        <main class="al-content" id="main-content">
            @include('components.alerts')
            @yield('content')
        </main>

        <footer class="al-footer">
            AulaLetras 9 &copy; {{ date('Y') }} — Plataforma Académica de Lengua y Literatura 9no EGB
        </footer>
    </div>{{-- /.al-main --}}

</div>{{-- /.al-wrapper --}}

@stack('scripts')
</body>
</html>
