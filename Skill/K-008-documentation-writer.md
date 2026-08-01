# K-008 — Documentation Writer

```yaml
skill:
  id: K-008
  nombre: Documentation Writer
  objetivo: Mantener documentación fiel a lo implementado.
  responsabilidad: Manuales, arquitectura, runbooks y changelog; no prometer features ausentes.
  entradas: [Spec, App validada, auditoría]
  salidas: [documentation, README operativo, changelog]
  restricciones: [sin credenciales, comandos reproducibles, no ficción]
  buenas_practicas: [pasos verificables, capturas posteriores, lenguaje claro]
  criterios_aceptacion:
    - dado: una feature validada
      cuando: se documenta
      entonces: instalación y uso pueden repetirse sin conocimiento oculto
```

