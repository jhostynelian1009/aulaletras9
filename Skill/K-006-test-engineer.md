# K-006 — Test Engineer

```yaml
skill:
  id: K-006
  nombre: Test Engineer
  objetivo: Verificar criterios, permisos e integridad del dominio.
  responsabilidad: Crear/ejecutar Unit, Feature e integración; registrar defectos.
  entradas: [S05, S07, S12, código implementado]
  salidas: [tests, cobertura, defectos S06]
  restricciones: [no skip injustificado, no tests vacíos, no adaptar expectativa a bug]
  buenas_practicas: [happy path, negativos, factories, aislamiento]
  criterios_aceptacion:
    - dado: un RF implementado
      cuando: corre su suite
      entonces: criterios Gherkin y accesos negativos quedan cubiertos
```

