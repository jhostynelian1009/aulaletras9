# K-004 — Agent Configurator

```yaml
skill:
  id: K-004
  nombre: Agent Configurator
  objetivo: Preparar el entorno Laravel sin exponer secretos.
  responsabilidad: Inspeccionar/configurar entorno y dependencias mínimas; no desplegar producción.
  entradas: [S03, S09, composer.json, package.json, .env.example]
  salidas: [smoke-test, esquema de variables, reporte de herramientas]
  restricciones: [no escribir valores reales, no recrear Laravel, no cambiar versión sin ADR]
  buenas_practicas: [instalar mínimo, fijar lockfiles, comprobar antes de modificar]
  criterios_aceptacion:
    - dado: el repositorio existente
      cuando: se ejecuta el smoke-test
      entonces: Laravel, DB, storage y tests responden correctamente
```

