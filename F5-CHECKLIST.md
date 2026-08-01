# Checklist f5 — Configuración y smoke-test

## Repositorio

- [ ] Rama `develop`.
- [ ] Cambios preexistentes identificados.
- [ ] Laravel está directamente en `App/`.
- [ ] No existe `App/App`.
- [ ] Spec y Skill disponibles.

## Entorno

- [ ] PHP ≥8.2 y compatible con Laravel 12.
- [ ] Composer disponible.
- [ ] MySQL/MariaDB disponible.
- [ ] Node/NPM disponible solo si el frontend lo requiere.
- [ ] `.env` existe localmente y está ignorado.
- [ ] `.env.example` no contiene secretos.
- [ ] `APP_KEY` existe localmente sin registrarse.

## Smoke-test

```powershell
cd App
php artisan about
php artisan optimize:clear
php artisan migrate:status
php artisan test
php artisan serve
```

- [ ] Página inicial responde.
- [ ] No hay excepción de APP_KEY.
- [ ] Conexión a DB funciona.
- [ ] Migraciones existentes aparecen.
- [ ] Suite base verde.
- [ ] Storage escribible.

## Seguridad inicial

- [ ] `.env` no aparece en `git status`.
- [ ] No hay claves/contraseñas en Spec/Skill/README.
- [ ] `APP_DEBUG` se documenta como falso para producción.
- [ ] Dependencias auditables y lockfiles versionados.

## Gate

f5 se aprueba cuando todos los elementos críticos anteriores están verdes. Si falla DB, APP_KEY, permisos de storage o tests base, f6 permanece bloqueada.

