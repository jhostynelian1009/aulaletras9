# S08 — Cronograma de tres días

## 1. Condiciones

- Rama de trabajo: `develop`.
- Entorno Laravel y DB verificados antes del bloque D1-B1.
- Trabajo asistido por agente y revisión humana al cierre de cada gate.
- Los tiempos son agresivos; ampliar alcance invalida el cronograma.

## 2. Plan por bloques

| Bloque | Fase | Duración | Trabajo | Gate de salida |
|---|---|---:|---|---|
| D1-B1 | f2 | 1.5 h | Incorporar y aprobar S01–S12; congelar RF/HU | Spec íntegro y versionado |
| D1-B2 | f3–f4 | 1.5 h | Revisar arquitectura, ADR y skills | S03/S09 aprobados; backlog con skills |
| D1-B3 | f5 | 1.0 h | DB, entorno, dependencias mínimas, smoke-test | Laravel, DB, storage y tests responden |
| D1-B4 | f6–f7 | 3.0 h | Migraciones, modelos, factories y seeders | Esquema desde cero y demo reproducible |
| D1-B5 | f6–f7 | 3.0 h | Auth, roles, Policies, usuarios y perfil | Pruebas de acceso pasan |
| D1-B6 | f6–f7 | 2.5 h | Estructura, asignaciones y matrículas | Admin configura escenario completo |
| D2-B1 | f6–f7 | 3.0 h | Unidades, contenidos, archivos y progreso | Flujo docente-estudiante verde |
| D2-B2 | f6–f7 | 4.0 h | Actividades, preguntas, intentos y calificación | Quiz objetivo correcto |
| D2-B3 | f6–f7 | 2.5 h | Tareas, PDF, notas y feedback | Entrega/calificación verde |
| D2-B4 | f6–f7 | 2.0 h | Consolidación de notas y reportes en pantalla | Resultados por alcance correctos |
| D3-B1 | f6–f7 | 2.5 h | Anuncios, foro y mensajería | Comunicación básica completa |
| D3-B2 | f6–f7 | 2.5 h | PDF/XLSX, respaldo y dashboards | Descargas y backup verificados |
| D3-B3 | f7–f8 | 3.0 h | Suite integral, permisos, archivos, auditoría | Cero bloqueantes/altos conocidos |
| D3-B4 | f9 | 1.5 h | Manuales, runbook, changelog | Documentación sincronizada |
| D3-B5 | f10 | 1.5 h | Validación de trazabilidad y demostración | Reporte go/no-go humano |
| Posterior | f11 | Variable | Despliegue y smoke-test producción | Health-check verde y rollback listo |
| Posterior | f12 | ≥1 ciclo | Uso, métricas y feedback | Cierre/nueva iteración |

**Carga estimada:** 35 horas antes del despliegue. S06 conserva una estimación conservadora de 40,9 horas; la diferencia se absorbe mediante generación asistida y paralelismo entre documentación y pruebas.

## 3. Hitos diarios

### Fin del día 1

- Spec y arquitectura aprobados.
- Base de datos completa.
- Seeders.
- Login, roles, usuarios y administración académica.

### Fin del día 2

- Contenidos y progreso.
- Cuestionarios, tareas y calificaciones.
- Reportes base.

### Fin del día 3

- Comunicación.
- Exportaciones, respaldo y dashboards.
- Pruebas, seguridad, manuales y validación.

## 4. Política de recorte

Si un bloque excede 25 % de su tiempo:

1. conservar autenticación, autorización, estructura, contenidos y evaluación;
2. simplificar primero mensajería visual, estadísticas decorativas y estilos no esenciales;
3. nunca eliminar validación de servidor, Policies, integridad de notas o pruebas críticas;
4. registrar el recorte en S06 y S11.

## 5. Ritmo de commits

```text
docs: incorporar especificación PolkDev
chore: configurar arquitectura y entorno
feat: implementar autenticación y autorización
feat: implementar estructura académica
feat: implementar contenidos y progreso
feat: implementar actividades y evaluación
feat: implementar comunicación
feat: implementar reportes y respaldos
test: validar flujos críticos y seguridad
docs: completar manuales y validación
```
