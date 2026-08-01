# K-012 — Planner

```yaml
skill:
  id: K-012
  nombre: Planner
  objetivo: Proteger alcance, orden y tiempo del proyecto.
  responsabilidad: Roadmap, supuestos, bloqueos y replanificación; no implementar.
  entradas: [brief, S02, S06, S08, S11]
  salidas: [plan, estado, decisiones requeridas]
  restricciones: [tres días, no ampliar sin sustitución, máximo una fase activa]
  buenas_practicas: [bloques cortos, ruta crítica, reportes concisos]
  criterios_aceptacion:
    - dado: un retraso o cambio
      cuando: se replanifica
      entonces: alcance crítico se conserva y el impacto queda documentado
```

