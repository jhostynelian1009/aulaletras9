# Modelo de Datos Final — AulaLetras 9

## 1. Esquema Entidad-Relación
El modelo relacional está compuesto por 18 tablas organizadas en los dominios Núcleo Académico, Evaluaciones, Comunicación y Administración.

### Tablas Principales:
1. `users`: Información de acceso (`institutional_code`, `name`, `email`, `password`, `role`, `active`).
2. `academic_years`: Años lectivos (`name`, `starts_at`, `ends_at`, `active`).
3. `courses`: Cursos académicos (`name`, `level`, `active`).
4. `parallels`: Paralelos (`academic_year_id`, `course_id`, `name`, `active`).
5. `subjects`: Asignaturas (`name`, `code`, `active`).
6. `teaching_assignments`: Asignación docente (`academic_year_id`, `teacher_id`, `subject_id`, `parallel_id`).
7. `enrollments`: Matrículas de estudiantes (`student_id`, `parallel_id`, `status`).
8. `units`: Unidades didácticas (`teaching_assignment_id`, `title`, `position`).
9. `contents`: Recursos educativos (`unit_id`, `title`, `type`, `body`, `file_path`, `url`, `position`).
10. `content_progress`: Seguimiento de lectura (`content_id`, `student_id`, `completed_at`).
11. `activities`: Evaluaciones y tareas (`unit_id`, `title`, `type`, `max_score`, `attempts_allowed`, `due_at`, `status`).
12. `questions`: Preguntas (`activity_id`, `prompt`, `type`, `points`, `options`, `correct_text`, `matching_pairs`, `position`).
13. `quiz_attempts`: Intentos de cuestionario (`activity_id`, `student_id`, `attempt_number`, `score`, `status`, `answers`, `submitted_at`).
14. `assignment_submissions`: Entregas de tareas (`activity_id`, `student_id`, `text_answer`, `file_path`, `score`, `feedback`, `status`, `submitted_at`).
15. `announcements`: Comunicados (`author_id`, `parallel_id`, `title`, `body`, `published_at`, `expires_at`).
16. `forums`: Foros de discusión (`unit_id`, `created_by`, `title`, `description`, `locked`).
17. `forum_posts`: Intervenciones en foros (`forum_id`, `user_id`, `parent_id`, `body`).
18. `messages`: Mensajería interna (`sender_id`, `recipient_id`, `subject`, `body`, `read_at`).
19. `backups`: Registro de respaldos (`created_by`, `path`, `size`, `status`, `completed_at`).

## 2. Restricciones de Integridad y Enumeraciones (Enums)
- **UserRole:** `admin`, `teacher`, `student`, `rector`.
- **ActivityType:** `quiz`, `assignment`.
- **QuestionType:** `multiple_choice`, `true_false`, `fill_blank`, `matching`.
- **ActivityStatus:** `draft`, `published`, `closed`.
- **SubmissionStatus:** `submitted`, `graded`.
- **BackupStatus:** `pending`, `completed`, `failed`.
