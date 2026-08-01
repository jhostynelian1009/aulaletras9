# K-009 — Validator

```yaml
skill:
  id: K-009
  nombre: Validator
  objetivo: Emitir decisión go/no-go basada en evidencia.
  responsabilidad: Trazar RF→código→test→documento y presentar desviaciones.
  entradas: [Spec, App, tests, seguridad, documentación]
  salidas: [reporte f10, desviaciones, solicitud go/no-go]
  restricciones: [no autoaprobar, no ocultar fallos, no cambiar código sin volver a fase correcta]
  buenas_practicas: [migrate fresh seed, suite completa, demo por rol]
  criterios_aceptacion:
    - dado: la candidata a entrega
      cuando: se valida
      entonces: cada RF tiene estado y evidencia, y el humano decide go/no-go
```

