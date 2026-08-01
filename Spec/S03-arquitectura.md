# S03 — Arquitectura

## 1. Estado

Arquitectura base propuesta en f2 y sujeta a revisión formal en f3. Las decisiones se justifican en S09.

## 2. Estilo arquitectónico

- Monolito modular.
- Patrón MVC de Laravel.
- Interfaz server-rendered con Blade.
- Servicios para reglas complejas: calificación, progreso, reportes y respaldos.
- Form Requests para validación.
- Middleware y Policies para autorización.
- Eloquent ORM y migraciones para persistencia.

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
    UI["Blade + Bootstrap"] --> CTL["Controladores"]
    CTL --> AUTH["Middleware + Policies"]
    CTL --> SVC["Servicios de dominio"]
    SVC --> MOD["Modelos Eloquent"]
    MOD --> DB[(Base de datos)]
    SVC --> IO["Storage + Exportaciones"]
```

## 6. Módulos de aplicación

| Módulo | Controladores previstos | Servicios clave |
|---|---|---|
| Identidad | AuthController, ProfileController, UserController | PasswordService |
| Académico | AcademicYear, Subject, Course, Parallel, Enrollment, TeachingAssignment | EnrollmentService |
| Contenido | UnitController, ContentController, ProgressController | ProgressService |
| Evaluación | Activity, Question, QuizAttempt, Submission, Grading | QuizGradingService, GradeService |
| Comunicación | Announcement, Forum, ForumPost, Message | CommunicationService |
| Reportes | StudentReport, ParallelReport, RectorReport | ReportService, ExportService |
| Operación | Dashboard, Backup | DashboardService, DatabaseBackupService |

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
    QUESTIONS ||--o{ QUESTION_OPTIONS : offers
    ACTIVITIES ||--o{ QUIZ_ATTEMPTS : receives
    QUIZ_ATTEMPTS ||--o{ QUIZ_ANSWERS : contains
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

## 8. Tablas y campos esenciales

| Tabla | Campos principales |
|---|---|
| users | id, institutional_code, name, email, password, role, active |
| academic_years | id, name, starts_at, ends_at, active |
| subjects | id, name, active |
| courses | id, name, level, active |
| parallels | id, academic_year_id, course_id, name, active |
| enrollments | id, student_id, parallel_id, status, enrolled_at |
| teaching_assignments | id, teacher_id, parallel_id, subject_id |
| units | id, teaching_assignment_id, title, description, position, status |
| contents | id, unit_id, title, type, body, url, file_path, position, published_at |
| content_progress | id, content_id, student_id, completed_at |
| activities | id, unit_id, title, type, max_score, opens_at, due_at, attempts_allowed, status |
| questions | id, activity_id, type, prompt, correct_text, points, position |
| question_options | id, question_id, text, is_correct |
| quiz_attempts | id, activity_id, student_id, number, status, score, submitted_at |
| quiz_answers | id, quiz_attempt_id, question_id, option_id, answer_text, is_correct, points |
| assignment_submissions | id, activity_id, student_id, text_answer, file_path, status, score, feedback, graded_by |
| announcements | id, author_id, parallel_id, title, body, published_at, expires_at |
| forums | id, unit_id, title, created_by, locked |
| forum_posts | id, forum_id, user_id, parent_id, body |
| messages | id, sender_id, recipient_id, subject, body, read_at |
| backups | id, created_by, path, size, status, completed_at |

## 9. Seguridad arquitectónica

- Contraseñas con hash del framework.
- Sesión regenerada al autenticar y destruida al salir.
- CSRF habilitado.
- Policies verifican rol, asignación docente y matrícula.
- Validación de archivos por MIME, extensión y tamaño.
- Descargas mediante controlador autorizado, no URL pública directa.
- Mass assignment controlado.
- Consultas filtradas por pertenencia académica.
- Secretos únicamente en `.env`, excluido de Git.

## 10. Estructura de repositorio

```text
AulaLetras9/
├── Spec/
├── Skill/
└── App/
    ├── App/                # Laravel
    ├── tests/
    ├── security/
    └── documentation/
```

Laravel conserva su estructura convencional dentro de `App/App`.

## 11. Despliegue previsto

1. Servidor Apache o Nginx con raíz pública en `public/`.
2. PHP 8.2+ y extensiones requeridas.
3. MySQL/MariaDB con usuario de privilegios mínimos.
4. `APP_ENV=production`, `APP_DEBUG=false` y clave exclusiva.
5. Enlace de storage si existen archivos públicos; recursos académicos privados servidos por controlador.
6. Scheduler cada minuto para ejecutar el respaldo diario definido por Laravel.
7. Migraciones con `--force`, cache de configuración/rutas/vistas y health-check.

