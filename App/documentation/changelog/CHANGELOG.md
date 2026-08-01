# CHANGELOG — AulaLetras 9

## [1.0.0] - 2026-08-01

### Añadido
- **Bloques B-001 al B-003:** Configuración inicial, entorno Laravel 12, Bootstrap 5, Vite y sistema de autenticación RBAC.
- **Bloques B-004 al B-007:** Estructura académica, modelos, migraciones, relaciones, factories y seeders idempotentes.
- **Bloques B-008 al B-012:** Gestión de usuarios, perfiles, años lectivos, asignaciones docentes y matrículas de estudiantes.
- **Bloques B-013 al B-020:** Módulo de aprendizaje y evaluación (unidades, contenidos, progreso, actividades, cuestionarios autocalificables y entregas).
- **Bloques B-021 al B-027:** Módulo de comunicación y reportes (anuncios dirigidos, foros con hilos y moderación, mensajería interna, reportes en pantalla, exportación PDF/XLSX, respaldos y dashboards por rol).
- **Bloques B-028 al B-030:** Ajustes responsivos y accesibilidad, ampliación de pruebas automatizadas, auditoría de seguridad y documentación exhaustiva.

### Cambios y Mejoras
- Corrección de rotación segura de `DEMO_PASSWORD` vía `config/demo.php`.
- Creación de Form Requests y Policies para el 100% de controladores de mutación.
- Soporte para tipos de preguntas en español con normalización multibyte en `QuizGradingService`.
- Integración de respaldos automatizados mediante el scheduler de Laravel.
