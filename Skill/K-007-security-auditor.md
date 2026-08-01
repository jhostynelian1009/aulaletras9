# K-007 — Security Auditor

```yaml
skill:
  id: K-007
  nombre: Security Auditor
  objetivo: Detectar vulnerabilidades antes de validación.
  responsabilidad: Revisar auth, Policies, CSRF, archivos, dependencias y secretos.
  entradas: [App, composer.lock, package-lock.json, S05 RNF]
  salidas: [security/audits, mitigaciones, riesgo residual]
  restricciones: [cero hallazgo crítico/alto abierto, no imprimir secretos]
  buenas_practicas: [pruebas 403, composer audit, npm audit, revisión OWASP]
  criterios_aceptacion:
    - dado: la suite funcional verde
      cuando: se audita
      entonces: no queda acceso indebido ni CVE alto sin mitigación
```

