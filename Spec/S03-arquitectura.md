# S03 — Arquitectura

## 1. Estado

Arquitectura final implementada y validada en f7-f10. Coincide exactamente con la implementación ejecutada en `App/`.

## 2. Estilo arquitectónico

- Monolito modular.
- Patrón MVC de Laravel 12 (PHP 8.2+).
- Interfaz server-rendered con Blade + Bootstrap 5.
- Servicios para reglas complejas: `AcademicProgressService`, `QuizGradingService`, `ReportService`, `ReportExportService` y `DatabaseBackupService`.
- Form Requests para el 100% de las mutaciones.
- Middleware (`auth`, `active`, `role:<role>`) y Policies para autorización granular.
- Eloquent ORM y migraciones para persistencia relacional.

## 3. Diagrama de contexto C4 L1

```mermaid
flowchart TD
    ST[Estudiante] --> SYS[AulaLetras 9]
    TE[Docente] --> SYS
    AD[Administrador] --> SYS
    RE[Rectorado] --> SYS
    SYS --> DB[(MySQL/MariaDB)]
```

## 4. Contenedores C4 L2

```mermaid
flowchart TD
    B["Navegador PC/móvil"] --> W["Aplicación Laravel 12"]
    W --> DB[(Base de datos)]
    W --> FS["Storage privado"]
    W --> EXP["Motores PDF/XLSX"]
    SCH["Scheduler/Cron"] --> W
```

## 5. Componentes C4 L3

```mermaid
flowchart TD
    UI["Blade + Bootstrap 5"] --> CTL["Controladores"]
    CTL --> AUTH["Middleware + Policies"]
    CTL --> SVC["Servicios de dominio"]
    SVC --> MOD["Modelos Eloquent"]
    MOD --> DB[(Base de datos)]
    SVC --> IO["Storage + Exportaciones"]
```

## 6. Módulos de aplicación

| Módulo | Controladores previstos | Servicios clave |
|---|---|---|
| Identidad | AuthController, ProfileController, UserController | Profile & User logic |
| Académico | AcademicYear, Subject, Course, Parallel, Enrollment, TeachingAssignment | Academic progress logic |
| Contenido | UnitController, ContentController, ProgressController | AcademicProgressService |
| Evaluación | Activity, Question, QuizAttempt, Submission, Grading | QuizGradingService |
| Comunicación | Announcement, Forum, Message | Policy Authorization |
| Reportes | ReportController | ReportService, ReportExportService |
| Operación | DashboardController, BackupController | DatabaseBackupService |

## 7. Modelo de datos

### Núcleo académico

```mermaid
erDiagram
    USERS ||--o{ ENROLLMENTS : student
    USERS ||--o{ TEACHING_ASSIGNMENTS : teacher
    ACADEMIC_YEARS ||--o{ PARALLELS : contains
    COURSES ||--o{ PARALLELS : groups
    PARALLELS ||--o{ ENROLLMENTS : has
    PARALLELS ||--o{ TEACHING_ASSIGNMENTS : receives
    SUBJECTS ||--o{ TEACHING_ASSIGNMENTS : assigns
    TEACHING_ASSIGNMENTS ||--o{ UNITS : owns
```

### Aprendizaje y evaluación

```mermaid
erDiagram
    UNITS ||--o{ CONTENTS : contains
    CONTENTS ||--o{ CONTENT_PROGRESS : completed
    USERS ||--o{ CONTENT_PROGRESS : records
    UNITS ||--o{ ACTIVITIES : contains
    ACTIVITIES ||--o{ QUESTIONS : asks
    ACTIVITIES ||--o{ QUIZ_ATTEMPTS : receives
    ACTIVITIES ||--o{ ASSIGNMENT_SUBMISSIONS : receives
```

### Comunicación

```mermaid
erDiagram
    UNITS ||--o{ FORUMS : has
    FORUMS ||--o{ FORUM_POSTS : contains
    USERS ||--o{ FORUM_POSTS : writes
    USERS ||--o{ MESSAGES : sends
    PARALLELS ||--o{ ANNOUNCEMENTS : targets
```

## 8. Seguridad arquitectónica

- Contraseñas procesadas con hash seguro Bcrypt.
- Sesión regenerada al autenticar y destruida al salir.
- CSRF activo en todas las peticiones mutables.
- Policies verifican rol, asignación docente y matrícula.
- Validación de archivos por MIME, extensión y tamaño.
- Descargas mediante controladores autorizados con respuesta Stream/Download.
- Mass assignment controlado con `$fillable`.
- Secretos únicamente en `.env`, ignorado en Git.

## 9. Estructura de repositorio

```text
AulaLetras9/
├── Spec/
├── Skill/
└── App/
    ├── App/                # Laravel Codebase
    ├── security/
    └── documentation/
```
