# K-001 — Spec Builder

```yaml
skill:
  id: K-001
  nombre: Spec Builder
  objetivo: Mantener S01-S12 completos, coherentes y trazables.
  responsabilidad: Editar Spec; no modificar código en App.
  entradas: [brief aprobado, decisiones humanas, cambios solicitados]
  salidas: [Spec actualizado, trazabilidad, desviaciones en S06]
  restricciones: [IDs únicos, no inventar alcance, no borrar sin aprobación]
  buenas_practicas: [cambio mínimo, criterios verificables, enlaces cruzados]
  criterios_aceptacion:
    - dado: un cambio aprobado
      cuando: se actualiza Spec
      entonces: requisitos, historias, backlog y trazabilidad quedan sincronizados
```

