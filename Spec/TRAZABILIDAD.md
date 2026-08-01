# Matriz de Trazabilidad Final — AulaLetras 9

| RF | UC | HU | Bloque | Controlador / Servicio Principal | Policy / Authorization | Prueba Automatizada Asociada | Estado | Evidencia / Notas |
|:---|:---|:---|:---|:---|:---|:---|:---|:---|
| **RF-01** | UC-01 | HU-01 | B-008 | `AuthController` | Auth Middleware / `active` | `test_valid_login_redirects_to_dashboard` | **VALIDADO** | Login, lockout y revocación activa probados |
| **RF-02** | UC-01 | HU-02 | B-009 | `UserController` | Middleware `role:<role>` | `test_role_based_access_control_403_responses` | **VALIDADO** | 403 retornado en intentos no autorizados |
| **RF-03** | UC-02 | HU-03 | B-010 | `UserController` | `UserPolicy` | `test_admin_user_crud_operations` | **VALIDADO** | CRUD usuarios y protección de admin único |
| **RF-04** | UC-03 | HU-04 | B-011 | `AcademicYearController`, `CourseController`, `ParallelController`, `SubjectController` | Policies académicas | `test_academic_year_single_active_constraint_and_date_validation` | **VALIDADO** | Estructura académica y restricciones de fechas |
| **RF-05** | UC-03 | HU-05 | B-012 | `TeachingAssignmentController`, `EnrollmentController` | Policy asignaciones | `test_teaching_assignment_restricted_to_teacher_role_only` | **VALIDADO** | Matrícula y asignación docente única |
| **RF-06** | UC-04 | HU-06 | B-013 | `UnitController`, `ContentController` | `UnitPolicy`, `ContentPolicy` | `test_teacher_manages_only_their_own_units` | **VALIDADO** | Unidades didácticas vinculadas a la asignación |
| **RF-07** | UC-04 | HU-07 | B-013 | `ContentController` | `ContentPolicy` | `test_invalid_file_uploads_and_unauthorized_downloads` | **VALIDADO** | Carga y descarga autorizada en storage privado |
| **RF-08** | UC-05 | HU-08 | B-014 | `ContentProgressController`, `AcademicProgressService` | `ContentPolicy` | `test_content_progress_calculation_and_idempotence` | **VALIDADO** | Marcaje de avance e calculación de porcentaje |
| **RF-09** | UC-06 | HU-09 | B-015 | `ActivityController` | `ActivityPolicy` | `test_activity_draft_published_closed_states_and_time_windows` | **VALIDADO** | Estados borrador/publicado/cerrado y ventanas de fecha |
| **RF-10** | UC-07 | HU-10 | B-016, B-017 | `QuestionController`, `QuizAttemptController`, `QuizGradingService` | `QuizAttemptPolicy` | `test_quiz_grading_service_scoring_for_all_4_question_types` | **VALIDADO** | 4 tipos de preguntas y autocalificación |
| **RF-11** | UC-08 | HU-11 | B-018, B-019 | `AssignmentSubmissionController` | `AssignmentSubmissionPolicy` | `test_assignment_submission_and_teacher_grading` | **VALIDADO** | Entregas de tareas, calificación y feedback |
| **RF-12** | UC-09 | HU-12 | B-020 | `GradeController`, `AcademicProgressService` | Middleware RBAC | `test_grades_and_consolidated_progress_visibility` | **VALIDADO** | Sábanas de notas y avance consolidado |
| **RF-13** | UC-10 | HU-13 | B-021 | `AnnouncementController` | `AnnouncementPolicy` | `test_announcements_scope_and_creation_restrictions` | **VALIDADO** | Comunicados globales y de paralelo con vigencia |
| **RF-14** | UC-10 | HU-14 | B-022 | `ForumController` | `ForumPolicy` | `test_forums_isolation_parent_id_check_and_lock_toggle` | **VALIDADO** | Foros de debate, hilos y moderación docente |
| **RF-15** | UC-11 | HU-15 | B-023 | `MessageController` | `MessagePolicy` | `test_internal_messaging_rules_and_privacy` | **VALIDADO** | Mensajería docente-estudiante con trazabilidad |
| **RF-16** | UC-12 | HU-16 | B-024, B-025 | `ReportController`, `ReportService`, `ReportExportService` | RBAC & Polices | `test_reports_and_export_pdf_xlsx_functionality` | **VALIDADO** | Generación de reportes PDF/XLSX |
| **RF-17** | UC-13 | HU-17 | B-026 | `BackupController`, `DatabaseBackupService` | `BackupPolicy` | `test_backups_service_and_admin_controller_access` | **VALIDADO** | Respaldos mysqldump y scheduler registrado |
| **RF-18** | UC-14 | HU-18 | B-027 | `DashboardController` | RBAC Middleware | `test_dashboards_render_without_data_leaks_for_all_4_roles` | **VALIDADO** | Dashboards personalizados por rol |
| **RF-19** | UC-02 | HU-19 | B-010 | `ProfileController` | Auth Middleware | `test_profile_update_and_password_change` | **VALIDADO** | Perfil de usuario y cambio seguro de clave |
