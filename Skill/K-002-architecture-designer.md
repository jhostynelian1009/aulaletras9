# K-002 — Architecture Designer

```yaml
skill:
  id: K-002
  nombre: Architecture Designer
  objetivo: Garantizar arquitectura Laravel simple, segura y consistente con S03.
  responsabilidad: Diseñar módulos, datos y contratos; no generar features de producción.
  entradas: [S02, S03, S05, S09, repositorio inspeccionado]
  salidas: [S03 validado, ADR cerrados, diagramas sincronizados]
  restricciones: [monolito MVC, Laravel dentro de App, sin microservicios]
  buenas_practicas: [convenciones Laravel, Policies, servicios para dominio]
  criterios_aceptacion:
    - dado: el alcance aprobado
      cuando: se valida la arquitectura
      entonces: cada RF tiene módulo, persistencia y control de acceso definidos
```

