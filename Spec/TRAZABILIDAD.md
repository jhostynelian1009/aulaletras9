# Matriz de trazabilidad

| RF | UC | HU | Backlog principal | Prueba prevista |
|---|---|---|---|---|
| RF-01 | UC-01 | HU-01 | B-008 | Login válido/inválido/inactivo |
| RF-02 | UC-01 | HU-02 | B-009 | Middleware/Policies y accesos 403 |
| RF-03 | UC-02 | HU-03 | B-010 | CRUD, duplicados, activación |
| RF-04 | UC-03 | HU-04 | B-011 | CRUD y restricciones académicas |
| RF-05 | UC-03 | HU-05 | B-012 | Matrícula/asignación única |
| RF-06 | UC-04 | HU-06 | B-013 | Propiedad docente/publicación |
| RF-07 | UC-04 | HU-07 | B-013 | Carga/descarga autorizada |
| RF-08 | UC-05 | HU-08 | B-014 | Idempotencia y porcentaje |
| RF-09 | UC-06 | HU-09 | B-015 | Fechas, estado y puntaje |
| RF-10 | UC-07 | HU-10 | B-016–017 | Tipos, intentos y calificación |
| RF-11 | UC-08 | HU-11 | B-018–019 | Entrega, archivo, nota, feedback |
| RF-12 | UC-09 | HU-12 | B-020 | Consolidación y aislamiento |
| RF-13 | UC-10 | HU-13 | B-021 | Audiencia y vigencia |
| RF-14 | UC-10 | HU-14 | B-022 | Participación y bloqueo |
| RF-15 | UC-11 | HU-15 | B-023 | Relación, bandeja y lectura |
| RF-16 | UC-12 | HU-16 | B-024–025 | Filtros, PDF y XLSX |
| RF-17 | UC-13 | HU-17 | B-026 | Éxito/fallo, registro y scheduler |
| RF-18 | UC-14 | HU-18 | B-027 | Dashboard por rol |
| RF-19 | UC-02 | HU-19 | B-010 | Contraseña actual/nueva y perfil |

## Regla de actualización

Al implementar cada fila se añadirá:

- ruta del módulo/controlador/servicio;
- nombre exacto de la prueba automatizada;
- estado: pendiente, implementado, validado o diferido;
- desviación y ADR, si existe.

