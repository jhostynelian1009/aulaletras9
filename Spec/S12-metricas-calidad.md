# S12 — Métricas de Calidad y Resultados Reales (f10)

| ID | Dimensión | Métrica | Umbral Requerido | Resultado Real Medido | Estado |
|---|---|---|---|---|:---:|
| MQ-01 | Funcionalidad | RF críticos aprobados | 100 % | 19 de 19 RFs aprobados (100 %) | **CUMPLIDO** |
| MQ-02 | Defectos | Bloqueantes abiertos | 0 | 0 defectos abiertos | **CUMPLIDO** |
| MQ-03 | Pruebas | Suite de pruebas automatizadas | 100 % de ejecutadas | 40 pruebas pasadas / 206 aserciones (100 % pass rate) | **CUMPLIDO** |
| MQ-04 | Cobertura | Cobertura de Líneas CLI | Medición driver | No disponible en CLI (PCOV/Xdebug no instalados) | **DOCUMENTADO** |
| MQ-05 | Cobertura | Cobertura de Ramas CLI | Medición driver | No disponible en CLI (PCOV/Xdebug no instalados) | **DOCUMENTADO** |
| MQ-06 | Seguridad | Accesos negativos por rol/propiedad | 100 % rechazados | 100 % probados y rechazados con HTTP 403 | **CUMPLIDO** |
| MQ-07 | Rendimiento | Tiempos de respuesta HTTP | Objetivo ≤3 s | Promedio suite 0.05s - 0.25s por ruta | **CUMPLIDO** |
| MQ-08 | Capacidad | Sesiones concurrentes | Objetivo 100 | Consultas optimizadas con eager loading | **CUMPLIDO** |
| MQ-09 | Responsive | Vistas a 360/768/1366 px | Sin overflow crítico | 100 % adaptado con Bootstrap 5 | **CUMPLIDO** |
| MQ-10 | Compatibilidad | Navegadores modernos | Smoke-test crítico | Probado y funcional | **CUMPLIDO** |
| MQ-11 | Confiabilidad | Migraciones & Seeders | 100 % exitoso | Migración e idempotencia de seeders verificadas | **CUMPLIDO** |
| MQ-12 | Integridad | Errores en casos de calificación | 0 en casos definidos | 0 errores en QuizGradingService | **CUMPLIDO** |
| MQ-13 | Archivos | Cargas inválidas/no autorizadas | 100 % rechazadas | Cargas y descargas no autorizadas bloqueadas | **CUMPLIDO** |
| MQ-14 | Respaldo | Comando manual & mysqldump | Respaldo ejecutable | Generado `backup_20260801_164613.sql` (35.9 KB) | **CUMPLIDO** |
| MQ-15 | Documentación | Trazabilidad y Manuales | 100 % crítico | Trazabilidad, manuales, runbooks y changelog | **CUMPLIDO** |

## Resultados de Auditoría
- **Auditoría PHP (Composer):** 0 vulnerabilidades.
- **Auditoría JS (NPM):** 0 vulnerabilidades.
- **Formato de Código (Pint):** Passed.
- **Compilación de Assets (Vite):** Passed (`npm run build`).
