# Controles de Seguridad Implementados — AulaLetras 9

## 1. Control de Acceso y Autenticación
- **RBAC (Role-Based Access Control):** Roles definidos mediante `UserRole` Enum (`admin`, `teacher`, `student`, `rector`).
- **Middleware de Seguridad:** Todas las rutas protegidas utilizan `middleware(['auth', 'active'])`. El middleware `active` revoca inmediatamente las sesiones de usuarios deshabilitados.
- **Form Requests & Validation:** El 100% de las mutaciones pasan por `FormRequest` validados antes de ejecutar controladores.
- **Policies de Autorización:** Políticas granulares implementadas para recursos sensibles (`QuizAttemptPolicy`, `AssignmentSubmissionPolicy`, `AnnouncementPolicy`, `ForumPolicy`, `MessagePolicy`, `BackupPolicy`).

## 2. Protección de Datos y Prevención de Inyecciones
- **Prevención de SQL Injection:** Consultas construidas mediante Eloquent ORM con bindings parametrizados.
- **Protección CSRF:** Tokens CSRF verificados obligatoriamente en todas las peticiones POST/PUT/PATCH/DELETE.
- **Escape XSS:** Renderizado de plantillas mediante sintaxis Blade `{{ $variable }}` con escape automático HTML.
- **Mass Assignment Protection:** Modelos definidos con propiedad `$fillable` explícita.

## 3. Seguridad en Archivos y Respaldos
- **Almacenamiento Privado:** Documentos adjuntos y respaldos `.sql` almacenados en `storage/app/private/` fuera del directorio web directo.
- **Proceso Seguro de Mysqldump:** Clave de base de datos inyectada mediante variable de entorno de proceso `MYSQL_PWD` evitando exposición en historial de procesos.
- **Ignorado Git:** `.env`, credenciales y archivos `.sql` excluidos en `.gitignore`.
