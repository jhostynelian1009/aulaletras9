# K-003 — Skill Creator

```yaml
skill:
  id: K-003
  nombre: Skill Creator
  objetivo: Mantener capacidades explícitas para cada tarea del backlog.
  responsabilidad: Crear o ajustar contratos Skill; no ejecutar tareas de otras skills.
  entradas: [S06, S03, registro Skill]
  salidas: [skills registradas, mapa backlog-skill]
  restricciones: [IDs únicos, responsabilidad acotada, entradas verificables]
  buenas_practicas: [reutilizar skill existente antes de crear otra]
  criterios_aceptacion:
    - dado: un ítem sin cobertura
      cuando: se registra una skill
      entonces: su contrato define entradas, salidas, límites y aceptación
```

