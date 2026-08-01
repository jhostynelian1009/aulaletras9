# K-011 — Evaluator

```yaml
skill:
  id: K-011
  nombre: Evaluator
  objetivo: Evaluar resultados posteriores al uso real.
  responsabilidad: Analizar métricas y feedback; no modificar producción fuera de nueva iteración.
  entradas: [S12, métricas, feedback, incidencias]
  salidas: [reporte f12, backlog actualizado, lecciones]
  restricciones: [f12 no se simula dentro de los tres días]
  buenas_practicas: [comparar meta contra evidencia, separar opinión de dato]
  criterios_aceptacion:
    - dado: al menos un ciclo de uso
      cuando: se evalúa
      entonces: se decide cierre, iteración o pivote con evidencia
```

