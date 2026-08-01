# S01 — Objetivos

## 1. Identificación

- **Sistema:** AulaLetras 9.
- **Institución:** Unidad Educativa “22 de Marzo”.
- **Área:** Lengua y Literatura.
- **Población inicial:** estudiantes de noveno curso.
- **Responsable académica:** Génesis Nicole Valencia Charcopa.
- **Plazo de desarrollo:** tres días intensivos con asistencia de agente.

## 2. Problema que resuelve

El proceso de Lengua y Literatura depende de metodologías y recursos poco interactivos, con seguimiento disperso de contenidos, tareas, cuestionarios y progreso. Esto limita la participación estudiantil, la retroalimentación oportuna y la disponibilidad de información académica para docentes y autoridades.

## 3. Objetivo general corregido

Desarrollar e implementar una aplicación web educativa para apoyar el aprendizaje de Lengua y Literatura y fortalecer la comprensión lectora, la producción escrita y el análisis literario de estudiantes de noveno curso de la Unidad Educativa “22 de Marzo”, mediante contenidos digitales, actividades interactivas, comunicación académica y seguimiento del progreso.

## 4. Objetivos específicos

| ID | Objetivo | Evidencia de cumplimiento |
|---|---|---|
| OE-01 | Analizar y documentar los requisitos funcionales y no funcionales | S01–S12 aprobados |
| OE-02 | Diseñar arquitectura, datos e interfaces según roles | S03, S04, S09 y vistas implementadas |
| OE-03 | Implementar gestión académica, contenidos, evaluación, comunicación y reportes | RF-01–RF-19 validados |
| OE-04 | Verificar funcionamiento, seguridad básica y usabilidad | Suite crítica verde y reporte f10 |
| OE-05 | Preparar instalación, operación y despliegue | Seeders, manuales y runbook reproducible |

## 5. Objetivos SMART de la iteración

| ID | Meta medible al terminar el día 3 |
|---|---|
| SMART-01 | Cuatro roles pueden iniciar sesión y solo acceder a funciones autorizadas |
| SMART-02 | El administrador puede completar la estructura académica y asignar usuarios |
| SMART-03 | El docente puede publicar al menos una unidad, un contenido, un cuestionario y una tarea |
| SMART-04 | El estudiante puede completar contenido, cuestionario y tarea, recibiendo resultados |
| SMART-05 | El docente puede calificar una tarea y exportar un reporte del paralelo |
| SMART-06 | Anuncios, foro y mensajería interna funcionan de forma asincrónica |
| SMART-07 | El administrador puede ejecutar respaldo manual y existe programación diaria documentada |
| SMART-08 | Cero defectos bloqueantes y todas las pruebas críticas pasan antes del go/no-go |

## 6. Criterio de producto terminado

El sistema se considera listo para validación cuando:

- Las migraciones se ejecutan desde una base vacía.
- Los seeders generan un escenario demostrable sin datos sensibles.
- Los flujos críticos de los cuatro roles funcionan.
- No existen accesos indebidos conocidos entre roles o paralelos.
- Las operaciones de evaluación conservan notas y respuestas correctamente.
- Los reportes PDF/XLSX se descargan con filtros y datos válidos.
- Existe respaldo recuperable o, como mínimo, comando verificado y runbook de restauración.
- El proyecto puede instalarse mediante instrucciones documentadas.

## 7. No objetivos

No se busca reemplazar Moodle, integrar sistemas ministeriales, desarrollar una aplicación móvil, ofrecer videollamadas, ni certificar infraestructura de alta disponibilidad en esta iteración.

