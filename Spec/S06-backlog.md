# S06 — Backlog priorizado

## Escala

- **P0:** bloqueante del producto.
- **P1:** necesario para entrega completa.
- **P2:** complemento que puede simplificarse sin romper el flujo principal.
- Estimaciones en horas asistidas por agente; incluyen implementación y prueba inmediata.

| ID | Ítem | Ref | Pri. | Est. | Dependencia | Hecho cuando |
|---|---|---|:---:|---:|---|---|
| B-001 | Incorporar Spec S01–S12 | OE-01 | P0 | 1.5 | f1 | Archivos revisados y versionados |
| B-002 | Validar arquitectura y ADR | S03/S09 | P0 | 1.0 | B-001 | ADR cerrados |
| B-003 | Configurar entorno, DB y smoke-test | RNF-11 | P0 | 0.8 | B-002 | Laravel y migración base funcionan |
| B-004 | Crear migraciones académicas | RF-04–RF-05 | P0 | 1.8 | B-003 | Esquema migra desde cero |
| B-005 | Crear migraciones de aprendizaje | RF-06–RF-12 | P0 | 2.0 | B-003 | Relaciones e índices creados |
| B-006 | Crear migraciones de comunicación/backup | RF-13–RF-17 | P1 | 1.0 | B-003 | Tablas creadas |
| B-007 | Implementar seeders demostrativos | SMART-01–08 | P0 | 1.3 | B-004–006 | Escenario completo reproducible |
| B-008 | Implementar login/logout y sesiones | RF-01 | P0 | 1.2 | B-003 | Pruebas válidas/inválidas pasan |
| B-009 | Implementar middleware de rol y Policies | RF-02 | P0 | 1.5 | B-008 | Accesos negativos devuelven 403 |
| B-010 | CRUD de usuarios/perfil | RF-03, RF-19 | P0 | 1.5 | B-008–009 | Flujo admin y cambio de clave funcionan |
| B-011 | CRUD de estructura académica | RF-04 | P0 | 1.8 | B-004, B-009 | Años/cursos/paralelos/asignaturas operan |
| B-012 | Asignaciones y matrículas | RF-05 | P0 | 1.5 | B-011 | Unicidad y permisos probados |
| B-013 | Unidades y contenidos | RF-06–RF-07 | P0 | 2.0 | B-005, B-012 | Publicación/descarga autorizada funciona |
| B-014 | Progreso de contenido | RF-08 | P1 | 0.8 | B-013 | Porcentaje calculado correctamente |
| B-015 | CRUD y programación de actividades | RF-09 | P0 | 1.4 | B-013 | Validación de fechas/puntaje pasa |
| B-016 | Editor de preguntas/opciones | RF-10 | P0 | 1.5 | B-015 | Tres tipos configurables |
| B-017 | Intentos y calificación automática | RF-10 | P0 | 2.0 | B-016 | Resultado correcto e idempotente |
| B-018 | Entrega textual/PDF | RF-11 | P0 | 1.3 | B-015 | Archivo privado y estado guardado |
| B-019 | Calificación y feedback | RF-11–RF-12 | P0 | 1.0 | B-018 | Nota validada y visible |
| B-020 | Consolidar notas/progreso | RF-12 | P0 | 1.3 | B-014, B-017, B-019 | Resumen correcto por usuario/paralelo |
| B-021 | Anuncios | RF-13 | P1 | 0.8 | B-012 | Destinatarios y vigencia funcionan |
| B-022 | Foros y moderación | RF-14 | P1 | 1.2 | B-013 | Publicar/responder/bloquear funciona |
| B-023 | Mensajería asincrónica | RF-15 | P2 | 1.0 | B-009 | Envío, bandeja y lectura funcionan |
| B-024 | Reportes en pantalla | RF-16 | P1 | 1.2 | B-020 | Filtros y permisos correctos |
| B-025 | Exportación PDF/XLSX | RF-16 | P1 | 1.3 | B-024 | Archivos coherentes descargan |
| B-026 | Respaldo manual/programable | RF-17 | P1 | 1.0 | B-003 | Éxito/fallo registrado y runbook |
| B-027 | Dashboards por rol | RF-18 | P1 | 1.5 | B-020–026 | Indicadores autorizados visibles |
| B-028 | Ajuste responsive/accesibilidad | RNF-03/04/08 | P1 | 1.2 | UI completa | Checklist crítico aprobado |
| B-029 | Suite integral y auditoría | RNF-01–13 | P0 | 2.0 | B-008–028 | Cero bloqueantes, seguridad revisada |
| B-030 | Manuales, validación y entrega | OE-05 | P0 | 1.5 | B-029 | Runbook, manual y go/no-go |

**Estimación total:** 40,9 horas asistidas. El cronograma S08 reserva 35 horas concentradas y absorbe la diferencia mediante generación asistida y solapamiento de documentación, pruebas y revisión; no autoriza omitir gates.

## Deuda permitida explícita

| ID | Deuda aceptable para la entrega | Motivo |
|---|---|---|
| DT-01 | Mensajería mediante polling, no WebSockets | Plazo y complejidad operacional |
| DT-02 | Offline limitado a descargas | PWA completa fuera de S02 |
| DT-03 | Prueba de 100 usuarios condicionada al entorno | Capacidad de infraestructura |
| DT-04 | Ejecución automática del respaldo condicionada al cron | Dependencia del hosting |

No se acepta deuda en autenticación, autorización, notas, entregas ni aislamiento de archivos.
