# K-010 — Deployment Orchestrator

```yaml
skill:
  id: K-010
  nombre: Deployment Orchestrator
  objetivo: Desplegar de forma reproducible y reversible.
  responsabilidad: Staging/producción, health-check, scheduler y rollback.
  entradas: [go aprobado, runbook, variables configuradas, backup]
  salidas: [despliegue, health-check, registro y rollback]
  restricciones: [sin deploy sin aprobación, sin APP_DEBUG true, sin secretos en Git]
  buenas_practicas: [backup previo, maintenance mode, cache Laravel]
  criterios_aceptacion:
    - dado: un go humano
      cuando: se despliega
      entonces: health-check es verde y rollback está disponible
```

