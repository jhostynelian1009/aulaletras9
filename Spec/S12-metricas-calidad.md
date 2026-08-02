# S12 — Métricas de Calidad y Resultados Reales (Gate f10)

| ID | Dimensión | Métrica | Umbral Requerido | Resultado Real Medido | Estado |
|---|---|---|---|---|:---:|
| MQ-01 | Funcionalidad | RF trazados e implementados | 19/19 (100%) | **19/19 RFs trazados, implementados y verificados** | **CUMPLIDO** |
| MQ-02 | Defectos | Bloqueantes abiertos | 0 | **0 defectos abiertos** | **CUMPLIDO** |
| MQ-03 | Pruebas | Pruebas automatizadas aprobadas | 100% de ejecutadas | **40/40 pruebas PASSED — 206 aserciones** | **CUMPLIDO** |
| MQ-04 | Cobertura | Cobertura de líneas | Objetivo ≥80% (dominio crítico) | **No medida** — PCOV/Xdebug no instalados en CLI PHP local | **PENDIENTE f11** |
| MQ-05 | Cobertura | Cobertura de ramas | Objetivo ≥70% (dominio crítico) | **No medida** — misma limitación de entorno | **PENDIENTE f11** |
| MQ-06 | Seguridad | Accesos negativos por rol/propiedad | 100% rechazados | **100% de casos negativos devuelven HTTP 403** | **CUMPLIDO** |
| MQ-07 | Rendimiento | Tiempo medio de respuesta | Objetivo ≤3 s | **~0.05 s – 0.49 s** (medido por la suite de pruebas) | **CUMPLIDO** |
| MQ-08 | Capacidad | Sesiones concurrentes | Objetivo 100 | **No probado** — sin infraestructura de carga disponible | **PENDIENTE f11** |
| MQ-09 | Responsive | Vistas a 360/768/1366 px | Sin overflow crítico | Bootstrap 5 + CSS de accesibilidad implementado; revisión visual pendiente en dispositivos físicos | **PARCIAL** |
| MQ-10 | Compatibilidad | Chrome / Firefox / Edge | Smoke-test crítico | **No verificado sistemáticamente** en navegadores físicos | **PENDIENTE f11** |
| MQ-11 | Confiabilidad | `migrate:fresh --seed` | 100% exitoso | **10 migraciones RAN, seeders idempotentes verificados** | **CUMPLIDO** |
| MQ-12 | Integridad | Errores en casos de calificación | 0 errores en casos definidos | **0 errores** — QuizGradingService con normalización multibyte | **CUMPLIDO** |
| MQ-13 | Archivos | Cargas y descargas no autorizadas | 100% rechazadas | **100% rechazadas** — pruebas de archivos privados verificadas | **CUMPLIDO** |
| MQ-14 | Respaldo | Generación del volcado y scheduler | 1 éxito documentado | **35,916 bytes generados** — scheduler registrado `0 0 * * *` | **CUMPLIDO** |
| MQ-14b | Respaldo | Restauración sobre base temporal | Verificación de integridad del SQL | **Pendiente** — no ejecutada en esta fase (ver §7 de AUDITORIA_FINAL.md) | **PENDIENTE f11** |
| MQ-15 | Documentación | RF implementado con prueba y doc | 100% crítico | **Trazabilidad, manuales, runbooks y changelog completos** | **CUMPLIDO** |

---

## Resumen Ejecutivo de Métricas

- **RF trazados:** 19 / 19.
- **Pruebas aprobadas:** 40 / 40.
- **Aserciones:** 206.
- **Cobertura de líneas/ramas:** No medida (limitación de entorno — PCOV/Xdebug ausentes).
- **Hallazgos de seguridad críticos/altos:** 0.
- **Hallazgos informativos:** 7 (residuales aceptados para f11).

## Criterios Go/No-Go

**Go:** MQ-01, MQ-02, MQ-03, MQ-06, MQ-11, MQ-12, MQ-13, MQ-14 y MQ-15 cumplen el umbral. Sin defectos bloqueantes.

**Go condicionado a f11:** MQ-04, MQ-05, MQ-08, MQ-09, MQ-10 y MQ-14b pendientes de entorno productivo.

**No-Go:** Fallos de autorización, integridad de notas, migraciones, archivos privados o instalación reproducible. **Ninguno de estos fallos fue observado.**
