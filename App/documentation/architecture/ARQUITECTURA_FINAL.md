# Arquitectura Final del Sistema — AulaLetras 9

## 1. Visión General
AulaLetras 9 es una plataforma web monolítica desacoplada desarrollada en **Laravel 12 (PHP 8.2+)**, basada en la arquitectura MVC y capas de servicio domain-driven para lógica compleja.

## 2. Componentes de Software
- **Lógica de Negocio (Backend):** Laravel Framework 12.x en la ruta `/App`.
- **Base de Datos:** MySQL 8.0 / MariaDB con motor InnoDB y llaves foráneas estrictas.
- **Front-end UI:** Blade Templates con Bootstrap 5.3 y Bootstrap Icons, procesados vía Vite.
- **Generación de Reportes:** `barryvdh/laravel-dompdf` (v3.1.2) y `phpoffice/phpspreadsheet` (5.9.0).
- **Procesamiento Asíncrono & Scheduler:** Laravel Task Scheduler ejecutando `backup:database` mediante cron diario.

## 3. Seguridad y Autorización
- **Autenticación:** Sesiones web basadas en cookies HttpOnly y protección CSRF token activa en mutaciones.
- **Middleware de Dominio:** `auth`, `active` (bloqueo automático de usuarios inactivos) y `role:<role>` (RBAC por middleware).
- **Capa de Políticas (Policies):**
  - `UserPolicy`, `AcademicYearPolicy`, `CoursePolicy`, `ParallelPolicy`, `SubjectPolicy`
  - `UnitPolicy`, `ContentPolicy`, `ActivityPolicy`, `QuestionPolicy`
  - `QuizAttemptPolicy`, `AssignmentSubmissionPolicy`
  - `AnnouncementPolicy`, `ForumPolicy`, `MessagePolicy`, `BackupPolicy`

## 4. Almacenamiento y Archivos Privados
Los respaldos `.sql` y archivos adjuntos académicos se almacenan dentro del almacenamiento privado (`storage/app/private`), imposibilitando el acceso directo mediante URLs públicas sin pasar por los controladores autorizados.
