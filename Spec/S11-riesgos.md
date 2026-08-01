# S11 — Registro de riesgos

## Escala

- Probabilidad e impacto: 1 bajo, 2 medio, 3 alto.
- Exposición = probabilidad × impacto.

| ID | Riesgo | P | I | Exp. | Mitigación | Disparador/contingencia |
|---|---|:---:|:---:|:---:|---|---|
| R-01 | Expansión de alcance | 3 | 3 | 9 | Congelar S02 y política de sustitución | Solicitud nueva → registrar y diferir |
| R-02 | Plazo insuficiente | 3 | 3 | 9 | Bloques S08 y pruebas inmediatas | Retraso >25 % → simplificar P2/UI |
| R-03 | Permisos incorrectos | 2 | 3 | 6 | Policies y pruebas negativas tempranas | Fuga observada → bloquear entrega |
| R-04 | Errores de calificación | 2 | 3 | 6 | Servicio puro, casos límite e idempotencia | Diferencia de nota → congelar módulo |
| R-05 | Pérdida/corrupción de archivos | 2 | 3 | 6 | Validación, almacenamiento privado y limpieza transaccional | Archivo huérfano → reparar/registrar |
| R-06 | Hosting no disponible | 2 | 3 | 6 | Demo local reproducible y runbook | Sin acceso día 3 → entrega local |
| R-07 | Dependencias PDF/XLSX fallan | 2 | 2 | 4 | Smoke-test en f5 y adaptadores simples | Incompatibilidad → cambiar librería ADR |
| R-08 | Respaldo no ejecutable en Windows/hosting | 2 | 3 | 6 | Configurar binario/ruta y registrar fallo | Sin dump → runbook + alternativa hosting |
| R-09 | Contenido real no disponible | 3 | 2 | 6 | Seeders demostrativos reemplazables | Sin archivos → mantener demo |
| R-10 | Génesis no domina el sistema | 2 | 3 | 6 | Manual, guion y escenario único | Confusión → sesión guiada de defensa |
| R-11 | Rendimiento no probado a 100 usuarios | 3 | 2 | 6 | Prueba de carga disponible y declarar entorno | Infra insuficiente → no prometer garantía |
| R-12 | Secretos incluidos en Git | 1 | 3 | 3 | `.gitignore`, `.env.example`, escaneo | Hallazgo → retirar y rotar inmediatamente |
| R-13 | Migración inconsistente | 2 | 3 | 6 | Probar `migrate:fresh --seed` | Falla → priorizar antes de UI |
| R-14 | Interfaz incompleta en móvil | 2 | 2 | 4 | Bootstrap y revisión 360/768/desktop | Defecto crítico → ajustar antes de f10 |

## Riesgos aceptados

- La disponibilidad 99 % depende del proveedor de hosting.
- La mensajería no será tiempo real.
- El modo offline se limita a descargas.
- f12 no puede cerrarse dentro de tres días porque requiere observación real.

