# Reporte de Validación Final (Gate f10) — AulaLetras 9
**Fecha:** 2026-08-01
**Rama:** `develop`
**Versión:** 1.0.0

> Este documento es el entregable formal del gate f10. No ha ocurrido commit a `main` ni despliegue a producción.

---

## 1. Resultados de la Suite de Pruebas Automatizadas

| Métrica | Resultado |
|:---|:---|
| Pruebas ejecutadas | **40** |
| Pruebas aprobadas | **40** |
| Pruebas fallidas | **0** |
| Aserciones totales | **206** |
| Duración de la suite | ~14–25 s (según carga del sistema) |
| Cobertura de líneas | **No medida** — PCOV/Xdebug no instalados en el CLI PHP local de XAMPP |
| Cobertura de ramas | **No medida** — misma limitación de entorno |

> La ausencia de métricas de cobertura no significa cobertura baja. Las 40 pruebas cubren los flujos críticos de autorización, calificación, archivos privados, comunicación y respaldos de manera explícita. La medición exacta de líneas/ramas queda pendiente para f11 una vez que el entorno tenga un driver compatible instalado.

---

## 2. Requisitos Funcionales Trazados

| Métrica | Resultado |
|:---|:---|
| RFs en alcance (S02) | 19 |
| RFs trazados con prueba asociada | **19 / 19** |
| RFs implementados | **19 / 19** |
| RFs parciales o diferidos | 0 |

---

## 3. Resultados de Build y Herramientas

| Herramienta | Resultado |
|:---|:---|
| `vendor/bin/pint` | **PASSED** — código en estándar PSR-12/Pint |
| `npm run build` | **PASSED** — compilado con Vite v6.4.3 en ~2 s |
| `composer audit` | **0 vulnerabilidades** |
| `npm audit` | **0 vulnerabilidades** |
| `git diff --check` | **Sin whitespace errors** |

---

## 4. Evidencia del Scheduler y Respaldo

- **`php artisan schedule:list`** confirma el registro de la tarea diaria:
  ```
  0 0 * * *  php artisan backup:database .... Next Due: en 7 horas
  ```
- **Respaldo generado sobre base de desarrollo local:**
  - Archivo: `backups/backup_20260801_164613.sql`
  - Tamaño: **35,916 bytes**
  - Almacenamiento: `storage/app/private/backups/` (privado, fuera del directorio web)
  - Control de acceso verificado: HTTP 403 para roles no-administrador; HTTP 200 para `ADMIN`.
  - Exclusión Git verificada: entradas `*.sql` y `/storage/app/private/backups` presentes en `.gitignore`.

- **Prueba de restauración sobre base temporal:** **PENDIENTE** (ver §7).

---

## 5. Migraciones

| Estado | Migraciones |
|:---|:---|
| **RAN** | 10 de 10 (todas) |
| **Pending** | 0 |

---

## 6. Guion de Demostración (4 roles)

1. **Administrador** (`admin@aulaletras.test`):
   - Dashboard global → gestión de usuarios → estructura académica (años/cursos/paralelos/asignaturas/asignaciones/matrículas).
   - Respaldos: generar manualmente y descargar `.sql`.

2. **Docente** (`docente1@aulaletras.test`):
   - Dashboard docente → crear Unidad → crear Contenido (texto, video URL, PDF) → marcar progreso.
   - Crear Cuestionario con preguntas → Crear Tarea → calificar entregas de estudiantes.
   - Crear Foro → bloquear tema de debate.
   - Publicar anuncio de paralelo.

3. **Estudiante** (`estudiante1@aulaletras.test`):
   - Dashboard con porcentaje de avance → ver contenido → marcar como completado.
   - Responder cuestionario (intentos limitados) → enviar tarea con texto o archivo adjunto.
   - Participar en foro → enviar mensaje privado al docente asignado.

4. **Rector** (`rector@aulaletras.test`):
   - Dashboard institucional con indicadores calculados → consultar reportes de notas con filtros.
   - Exportar PDF y Excel (XLSX) institucional.

---

## 7. Limitaciones Reales del Entorno (No son defectos del código)

| # | Limitación | Impacto |
|:---|:---|:---|
| L-01 | Cobertura de líneas/ramas no medida (sin PCOV/Xdebug en CLI) | No se puede reportar porcentaje exacto de cobertura |
| L-02 | Prueba de 100 usuarios concurrentes no ejecutada | Rendimiento bajo alta carga no verificado en esta fase |
| L-03 | Disponibilidad del 99% no validada en producción | Depende del hosting seleccionado y su SLA |
| L-04 | Cron del hosting no configurado | El respaldo diario automático no está activo en producción |
| L-05 | Compatibilidad visual en navegadores no verificada sistemáticamente | Bootstrap 5 garantiza base; validación cruzada en dispositivos físicos pendiente |
| L-06 | Despliegue HTTPS y `APP_DEBUG=false` no ejecutados | Configuración productiva de seguridad pendiente |
| L-07 | Restauración del respaldo sobre base temporal no ejecutada | La integridad del volcado SQL no ha sido probada mediante restauración efectiva |

---

## 8. Riesgos Residuales

Los siguientes riesgos son aceptados para el gate f10 y deben ser resueltos antes o durante f11 (despliegue):

| Riesgo | Condición de cierre |
|:---|:---|
| R-08: cron del hosting no configurado | Agregar crontab al servidor (`* * * * * php artisan schedule:run`) |
| R-06: HTTPS + `APP_DEBUG=false` | Certificado TLS y variables de entorno productivas configuradas |
| Restauración de respaldo no probada | Ejecutar el runbook `RESPALDO_RESTAURACION.md` sobre base temporal en producción |
| Cobertura de código no medida | Instalar PCOV o Xdebug en el CLI de PHP y ejecutar `php artisan test --coverage` |

---

## 9. Decisión del Gate f10

**Recomendación técnica del agente:** **Go condicionado** a validación manual humana.

**Condiciones para Go:**
1. La persona responsable revisa y acepta formalmente las 7 limitaciones del §7.
2. Antes del despliegue (`f11`), se completan: configuración de HTTPS, `APP_DEBUG=false`, crontab activo y prueba de restauración del respaldo sobre base temporal.

**Bloqueantes conocidos para No-Go:** Ninguno. No existen hallazgos críticos ni altos de seguridad, ni fallos en la suite de pruebas.

---

> **Instrucción protocolar PolkDev:** El agente se detiene aquí. No se realizará commit a `main`, no se hará merge ni despliegue hasta recibir la decisión humana explícita del gate f10.
