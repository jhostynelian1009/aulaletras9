# K-005 — Code Generator

```yaml
skill:
  id: K-005
  nombre: Code Generator
  objetivo: Implementar RF trazables usando convenciones Laravel.
  responsabilidad: Crear migraciones, modelos, requests, policies, servicios, controladores, rutas y vistas.
  entradas: [Spec aprobado, arquitectura, tests o criterios, entorno verde]
  salidas: [código App, migraciones, seeders, scripts]
  restricciones: [sin secretos, sin features fuera de S02, sin lógica crítica solo en controladores]
  buenas_practicas: [test-first, transacciones, relaciones Eloquent, Ref RF/HU]
  criterios_aceptacion:
    - dado: un backlog P0/P1 seleccionado
      cuando: se implementa
      entonces: compila, está autorizado, probado y documentado
```

