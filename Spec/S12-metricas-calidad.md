# S12 — Métricas de calidad

| ID | Dimensión | Métrica | Umbral | Evidencia |
|---|---|---|---|---|
| MQ-01 | Funcionalidad | RF críticos aprobados | 100 % | TRAZABILIDAD + reporte f10 |
| MQ-02 | Defectos | Bloqueantes abiertos | 0 | Registro de pruebas |
| MQ-03 | Pruebas | Suite crítica aprobada | 100 % | Salida CI/local |
| MQ-04 | Cobertura | Líneas del dominio crítico | Objetivo ≥80 % | Reporte de cobertura |
| MQ-05 | Cobertura | Ramas del dominio crítico | Objetivo ≥70 % | Reporte de cobertura |
| MQ-06 | Seguridad | Accesos negativos por rol/propiedad | 100 % rechazados | Feature tests 403 |
| MQ-07 | Rendimiento | p95 operaciones comunes | Objetivo ≤3 s | Prueba HTTP documentada |
| MQ-08 | Capacidad | Sesiones concurrentes de consulta | Objetivo 100 | Script/reporte de carga |
| MQ-09 | Responsive | Vistas críticas a 360/768/1366 px | Sin bloqueo/overflow crítico | Evidencia visual |
| MQ-10 | Compatibilidad | Chrome/Firefox/Edge | Smoke-test crítico | Checklist |
| MQ-11 | Confiabilidad | `migrate:fresh --seed` | 100 % exitoso | Log de instalación |
| MQ-12 | Integridad | Errores en casos de calificación | 0 en casos definidos | Unit tests |
| MQ-13 | Archivos | Cargas inválidas rechazadas | 100 % | Feature tests |
| MQ-14 | Respaldo | Comando manual | 1 éxito o fallo controlado documentado | Registro/runbook |
| MQ-15 | Documentación | RF implementado con prueba y doc | 100 % crítico | Matriz de trazabilidad |

## Casos mínimos de prueba

1. Login válido, inválido e inactivo.
2. Acceso cruzado entre roles y paralelos.
3. Unicidad de matrícula/asignación.
4. Descarga autorizada y no autorizada.
5. Cuestionario con respuestas correctas, incorrectas, completar y doble envío.
6. Límite de intentos y ventana temporal.
7. Tarea válida, archivo inválido, entrega tardía y nota fuera de rango.
8. Progreso con cero contenidos, avance parcial y completo.
9. Reporte vacío, filtrado y exportado.
10. Respaldo exitoso/fallido sin exponer secretos.

## Go/no-go

**Go:** MQ-01–03, MQ-06, MQ-11–13 y MQ-15 cumplen; no hay defectos bloqueantes.  
**Go condicionado:** metas de rendimiento/capacidad no se prueban por infraestructura, pero quedan scripts y limitación documentada.  
**No-go:** fallo de autorización, integridad de notas, migraciones, archivos privados o instalación reproducible.

