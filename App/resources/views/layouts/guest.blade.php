<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="AulaLetras 9 — Plataforma Académica de Lengua y Literatura">
    <title>Iniciar Sesión — AulaLetras 9</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body>
<div class="al-login-page">

    {{-- Left decorative panel --}}
    <div class="al-login-panel">
        <div style="position:relative;z-index:1;text-align:center;max-width:380px;">
            <div style="width:72px;height:72px;background:rgba(255,255,255,.15);border-radius:1.25rem;display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem;font-size:2rem;">
                <i class="bi bi-book-half text-white"></i>
            </div>
            <h2 style="font-size:1.875rem;font-weight:800;margin-bottom:.75rem;">AulaLetras 9</h2>
            <p style="font-size:1.05rem;opacity:.8;line-height:1.6;">
                Plataforma Académica de<br>Lengua y Literatura · 9no EGB
            </p>
            <hr style="border-color:rgba(255,255,255,.2);margin:2rem 0;">
            <div style="display:flex;flex-direction:column;gap:.875rem;font-size:.9rem;opacity:.8;text-align:left;">
                <div style="display:flex;align-items:center;gap:.75rem;">
                    <i class="bi bi-shield-check" style="font-size:1.1rem;"></i>
                    Acceso seguro con sesión cifrada
                </div>
                <div style="display:flex;align-items:center;gap:.75rem;">
                    <i class="bi bi-people" style="font-size:1.1rem;"></i>
                    Roles: Administrador, Docente, Estudiante y Rector
                </div>
                <div style="display:flex;align-items:center;gap:.75rem;">
                    <i class="bi bi-phone" style="font-size:1.1rem;"></i>
                    Accesible desde cualquier dispositivo
                </div>
            </div>
        </div>
    </div>

    {{-- Right form panel --}}
    <div class="al-login-form-wrap">
        <div class="al-login-inner">
            @yield('content')
        </div>
    </div>

</div>
@stack('scripts')
</body>
</html>
