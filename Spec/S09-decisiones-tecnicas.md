# S09 — Decisiones Técnicas (ADR) y Dependencias Reales

## ADR-001 — Laravel 12
- **Estado:** Aceptada y validada en f7-f10.
- **Contexto:** Aplicación académica MVC desarrollada en Laravel 12 sobre PHP 8.2+.

## ADR-002 — Monolito Modular MVC
- **Estado:** Aceptada y validada.
- **Decisión:** Aplicación organizada en `App/` por controladores, modelos, servicios domain-driven y plantillas Blade.

## ADR-003 — Blade y Bootstrap 5
- **Estado:** Aceptada y validada.
- **Decisión:** Plantillas Blade integradas con Bootstrap 5.3 y Bootstrap Icons mediante Vite.

## ADR-004 — MySQL/MariaDB
- **Estado:** Aceptada y validada.
- **Decisión:** Persistencia relacional en MySQL 8.0/MariaDB con InnoDB e integridad referencial foránea.

## ADR-005 — Roles Simples más Policies
- **Estado:** Aceptada y validada.
- **Decisión:** Enums `UserRole`, middleware de roles y capa completa de Policies en `App/Policies/`.

## ADR-006 — Autenticación por Sesión
- **Estado:** Aceptada y validada.
- **Decisión:** Cookies HTTP-Only con protección CSRF obligatoria y middleware `active`.

## ADR-007 — Archivos Privados
- **Estado:** Aceptada y validada.
- **Decisión:** Archivos subidos y respaldos almacenados en `storage/app/private/` con descarga por controladores autorizados.

## ADR-008 — Mensajería Asincrónica
- **Estado:** Aceptada y validada.
- **Decisión:** Persistencia directa en base de datos con indicadores calculados desde datos actuales al cargar la página (sin WebSockets).

## ADR-009 — Offline mediante Descarga
- **Estado:** Aceptada y validada.
- **Decisión:** Descarga de recursos y reportes PDF/XLSX para lectura local.

## ADR-010 — Librerías Oficiales de Exportación
- **Estado:** Aceptada y confirmada con versiones reales.
- **Librería PDF:** `barryvdh/laravel-dompdf` (Versión actual instalada: **v3.1.2**, compatible con PHP ^8.1 y Laravel 12). Uso: renderizado de plantillas HTML/CSS institucionales a PDF.
- **Librería XLSX:** `phpoffice/phpspreadsheet` (Versión actual instalada: **5.9.0**, compatible con PHP ^8.2). Uso: generación nativa de hojas de cálculo con tipos de datos numéricos en calificaciones.

## ADR-011 — Servicio de Respaldo de Base de Datos
- **Estado:** Aceptada y validada.
- **Decisión:** `DatabaseBackupService` con ejecutable `mysqldump` (soporte para variable `MYSQLDUMP_PATH` y `MYSQL_PWD` por variable de entorno), ejecutado manualmente por `ADMIN` o vía comando Artisan `backup:database` programado diariamente a las 00:00 UTC en `routes/console.php`.

## ADR-012 — Pruebas Automáticas
- **Estado:** Aceptada y ejecutada al 100%.
- **Resultado:** Suite completa en `tests/Feature/` y `tests/Unit/` con 40 pruebas pasadas y 206 aserciones exitosas.

## ADR-013 — Eliminación Restringida e Integridad
- **Estado:** Aceptada y validada.
- **Decisión:** Desactivación de entidades con antecedentes académicos para evitar eliminación en cascada indeseada.
