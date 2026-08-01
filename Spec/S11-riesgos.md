# S11 — Registro de Riesgos y Estado Residual

## Escala

- Probabilidad e impacto: 1 bajo, 2 medio, 3 alto.
- Exposición = probabilidad × impacto.

| ID | Riesgo | P | I | Exp. | Mitigación Implementada | Estado Residual |
|---|---|:---:|:---:|:---:|---|:---:|
| R-01 | Expansión de alcance | 3 | 3 | 9 | Congelado estricto en S02 y PolkDev gates | **MITIGADO** |
| R-02 | Plazo insuficiente | 3 | 3 | 9 | Ejecución asistida y pruebas continuas | **MITIGADO** |
| R-03 | Permisos incorrectos | 2 | 3 | 6 | Policies e integración RBAC verificada | **MITIGADO** |
| R-04 | Errores de calificación | 2 | 3 | 6 | QuizGradingService con normalización multibyte | **MITIGADO** |
| R-05 | Pérdida/corrupción de archivos | 2 | 3 | 6 | Almacenamiento privado y transacciones | **MITIGADO** |
| R-06 | Hosting no disponible | 2 | 3 | 6 | Entorno local reproducible y respaldos SQL | **MITIGADO** |
| R-07 | Dependencias PDF/XLSX fallan | 2 | 2 | 4 | Probadas dompdf (v3.1.2) y phpspreadsheet (5.9.0) | **MITIGADO** |
| R-08 | Respaldo no ejecutable en Windows/hosting | 2 | 3 | 6 | Detectado `mysqldump.exe` local y `MYSQLDUMP_PATH` configurado | **MITIGADO** |
| R-09 | Contenido real no disponible | 3 | 2 | 6 | DatabaseSeeder idempotente completo | **MITIGADO** |
| R-10 | Usuario no domina el sistema | 2 | 3 | 6 | Manuales por rol en `documentation/manuals/` | **MITIGADO** |
| R-11 | Rendimiento a 100 usuarios | 3 | 2 | 6 | Consultas indexadas y eager loading en servicios | **RESIDUAL ACEPTADO** |
| R-12 | Secretos incluidos en Git | 1 | 3 | 3 | Búsqueda de secretos limpia y `.env` ignorado | **MITIGADO** |
| R-13 | Migración inconsistente | 2 | 3 | 6 | Migraciones probadas desde cero | **MITIGADO** |
| R-14 | Interfaz incompleta en móvil | 2 | 2 | 4 | Responsivo verificado en 360px, 768px y 1366px | **MITIGADO** |

## Riesgos residuales aceptados para fase f10:
1. **R-11 (Rendimiento 100 usuarios concurrentes):** El rendimiento de alta concurrencia dependerá de los recursos del servidor de producción (CPU/RAM MySQL).
2. **Cron-job externo de hosting:** El respaldo diario automático requiere la activación de `php artisan schedule:run` en el crontab del servidor de producción.
