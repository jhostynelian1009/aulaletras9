# S06 — Backlog Priorizado y Estado Final

## Escala

- **P0:** bloqueante del producto.
- **P1:** necesario para entrega completa.
- **P2:** complemento que puede simplificarse sin romper el flujo principal.

| ID | Ítem | Ref | Pri. | Est. | Dependencia | Hecho cuando | Estado Final |
|---|---|---|:---:|---:|---|---|:---:|
| B-001 | Incorporar Spec S01–S12 | OE-01 | P0 | 1.5 | f1 | Archivos revisados y versionados | **COMPLETADO** |
| B-002 | Validar arquitectura y ADR | S03/S09 | P0 | 1.0 | B-001 | ADR cerrados | **COMPLETADO** |
| B-003 | Configurar entorno, DB y smoke-test | RNF-11 | P0 | 0.8 | B-002 | Laravel y migración base funcionan | **COMPLETADO** |
| B-004 | Crear migraciones académicas | RF-04–RF-05 | P0 | 1.8 | B-003 | Esquema migra desde cero | **COMPLETADO** |
| B-005 | Crear migraciones de aprendizaje | RF-06–RF-12 | P0 | 2.0 | B-003 | Relaciones e índices creados | **COMPLETADO** |
| B-006 | Crear migraciones de comunicación/backup | RF-13–RF-17 | P1 | 1.0 | B-003 | Tablas creadas | **COMPLETADO** |
| B-007 | Implementar seeders demostrativos | SMART-01–08 | P0 | 1.3 | B-004–006 | Escenario completo reproducible | **COMPLETADO** |
| B-008 | Implementar login/logout y sesiones | RF-01 | P0 | 1.2 | B-003 | Pruebas válidas/inválidas pasan | **COMPLETADO** |
| B-009 | Implementar middleware de rol y Policies | RF-02 | P0 | 1.5 | B-008 | Accesos negativos devuelven 403 | **COMPLETADO** |
| B-010 | CRUD de usuarios/perfil | RF-03, RF-19 | P0 | 1.5 | B-008–009 | Flujo admin y cambio de clave funcionan | **COMPLETADO** |
| B-011 | CRUD de estructura académica | RF-04 | P0 | 1.8 | B-004, B-009 | Años/cursos/paralelos/asignaturas operan | **COMPLETADO** |
| B-012 | Asignaciones y matrículas | RF-05 | P0 | 1.5 | B-011 | Unicidad y permisos probados | **COMPLETADO** |
| B-013 | Unidades y contenidos | RF-06–RF-07 | P0 | 2.0 | B-005, B-012 | Publicación/descarga autorizada funciona | **COMPLETADO** |
| B-014 | Progreso de contenido | RF-08 | P1 | 0.8 | B-013 | Porcentaje calculado correctamente | **COMPLETADO** |
| B-015 | CRUD y programación de actividades | RF-09 | P0 | 1.4 | B-013 | Validación de fechas/puntaje pasa | **COMPLETADO** |
| B-016 | Editor de preguntas/opciones | RF-10 | P0 | 1.5 | B-015 | Tres tipos configurables | **COMPLETADO** |
| B-017 | Intentos y calificación automática | RF-10 | P0 | 2.0 | B-016 | Resultado correcto e idempotente | **COMPLETADO** |
| B-018 | Entrega textual/PDF | RF-11 | P0 | 1.3 | B-015 | Archivo privado y estado guardado | **COMPLETADO** |
| B-019 | Calificación y feedback | RF-11–RF-12 | P0 | 1.0 | B-018 | Nota validada y visible | **COMPLETADO** |
| B-020 | Consolidar notas/progreso | RF-12 | P0 | 1.3 | B-014, B-017, B-019 | Resumen correcto por usuario/paralelo | **COMPLETADO** |
| B-021 | Anuncios | RF-13 | P1 | 0.8 | B-012 | Destinatarios y vigencia funcionan | **COMPLETADO** |
| B-022 | Foros y moderación | RF-14 | P1 | 1.2 | B-013 | Publicar/responder/bloquear funciona | **COMPLETADO** |
| B-023 | Mensajería asincrónica | RF-15 | P2 | 1.0 | B-009 | Envío, bandeja y lectura funcionan | **COMPLETADO** |
| B-024 | Reportes en pantalla | RF-16 | P1 | 1.2 | B-020 | Filtros y permisos correctos | **COMPLETADO** |
| B-025 | Exportación PDF/XLSX | RF-16 | P1 | 1.3 | B-024 | Archivos coherentes descargan | **COMPLETADO** |
| B-026 | Respaldo manual/programable | RF-17 | P1 | 1.0 | B-003 | Éxito/fallo registrado y runbook | **COMPLETADO** |
| B-027 | Dashboards por rol | RF-18 | P1 | 1.5 | B-020–026 | Indicadores autorizados visibles | **COMPLETADO** |
| B-028 | Ajuste responsive/accesibilidad | RNF-03/04/08 | P1 | 1.2 | UI completa | Checklist crítico aprobado | **COMPLETADO** |
| B-029 | Suite integral y auditoría | RNF-01–13 | P0 | 2.0 | B-008–028 | Cero bloqueantes, seguridad revisada | **COMPLETADO** |
| B-030 | Manuales, validación y entrega | OE-05 | P0 | 1.5 | B-029 | Runbook, manual y go/no-go | **COMPLETADO** |
