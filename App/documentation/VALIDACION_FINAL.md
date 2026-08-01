# Reporte de Validación Final (F10) — AulaLetras 9

## 1. Resumen de Pruebas y Cobertura
- **Total de Pruebas Ejecutadas:** 40 pruebas.
- **Total de Aserciones:** 206 aserciones.
- **Resultado:** **100% de las pruebas ejecutadas pasaron exitosamente (0 fallos, 0 errores).**
- **Cobertura de Código en CLI:** No disponible en el entorno local debido a la ausencia de los drivers/extensiones PCOV o Xdebug en el CLI de PHP. Se compensó mediante la verificación completa de la matriz de trazabilidad y 40 pruebas de integración de punta a punta sobre todos los controladores y políticas del sistema.

## 2. Resultados de Build y Auditorías
- **Compilación de Assets (Vite):** `npm run build` ejecutado exitosamente. Los archivos compilados se encuentran listos en `public/build`.
- **Formato de Código:** `vendor/bin/pint` ejecutado exitosamente (100% del código en estándar PSR-12/Pint).
- **Auditoría de Seguridad PHP (Composer):** 0 vulnerabilidades detectadas (`composer audit`).
- **Auditoría de Seguridad JS (NPM):** 0 vulnerabilidades detectadas (`npm audit`).

## 3. Evidencia de Programador (Scheduler) y Respaldos
- **Scheduler de Laravel:** Comando `php artisan schedule:list` confirma el registro diario del respaldo:
  ```text
  0 0 * * * php artisan backup:database .... Next Due: en 7 horas
  ```
- **Prueba Real de Respaldo:** Comando `php artisan backup:database` ejecutado exitosamente sobre la base de datos local:
  ```text
  Respaldo generado exitosamente: backups/backup_20260801_164613.sql (Tamaño: 35916 bytes)
  ```
- **Seguridad del Respaldo:** El archivo se almacena de forma privada en `storage/app/private/backups/`, está ignorado en Git (`.gitignore`) y su descarga web está restringida exclusivamente a usuarios con rol `ADMIN` (verificado con respuesta HTTP 403 para otros roles).

## 4. Matriz de Requisitos (RF-01 a RF-19)
- **Requisitos Implementados (100%):**
  - **RF-01 a RF-05:** Autenticación RBAC, control de sesiones, inactivación, CRUD de usuarios, estructura académica (años lectivos, cursos, paralelos, asignaturas) y asignaciones/matrículas únicas.
  - **RF-06 a RF-08:** Unidades pedagógicas, contenidos multimedia, descargas privadas autorizadas y marcaje/cálculo de avance de contenidos.
  - **RF-09 a RF-12:** Evaluación (cuestionarios con 4 tipos de preguntas, autocalificación, límites de intentos y tareas con archivo/texto, calificación y sábanas de notas).
  - **RF-13 a RF-15:** Comunicación (anuncios institucionales/paralelo con fechas de vigencia, foros con hilos/moderación docente y mensajería interna aislada).
  - **RF-16 a RF-19:** Reportes en pantalla, exportaciones oficiales PDF y XLSX con celdas numéricas, respaldos automatizados, dashboards por rol y gestión de perfil/clave.

- **Requisitos Parciales o Diferidos:**
  - Ninguno. El 100% de los requisitos funcionales del alcance S02 están completados.
  - Deuda técnica planificada mantenida: Mensajería mediante datos calculados al cargar la página (sin WebSockets); modo offline restringido a descarga previa de documentos.

## 5. Riesgos Residuales
1. **Rendimiento bajo alta concurrencia (100 usuarios simultáneos):** Dependerá de la memoria RAM y capacidad del servidor MySQL en producción.
2. **Ejecución del Scheduler en Producción:** Requiere la adición de la línea de cron (`* * * * * cd /ruta/App && php artisan schedule:run >> /dev/null 2>&1`) en el servidor de hosting.

## 6. Guion de Demostración para Validación Humana
1. **Rol Administrador (`admin@aulaletras.test`):**
   - Iniciar sesión, revisar Dashboard global, gestionar usuarios y la estructura académica.
   - Navegar a **Respaldos**, presionar **Generar Respaldo Ahora** y descargar el archivo `.sql`.
2. **Rol Docente (`docente1@aulaletras.test`):**
   - Iniciar sesión, ver paralelas asignadas.
   - Crear una Unidad, un Contenido y una Tarea/Cuestionario.
   - Moderar un Foro (bloquear tema) y calificar una entrega de estudiante.
3. **Rol Estudiante (`estudiante1@aulaletras.test`):**
   - Iniciar sesión, ver porcentaje de avance en el Dashboard.
   - Marcar contenido como completado, rendir cuestionario, enviar tarea.
   - Participar en foro y enviar mensaje a su docente asignado.
4. **Rol Rector (`rector@aulaletras.test`):**
   - Iniciar sesión, consultar indicadores institucionales y sábanas de notas.
   - Exportar reporte institucional en PDF y Excel (XLSX).

## 7. Decisión Recomendada
**Recomendación:** **Go Condicionado** a la aprobación humana formal del gate de f10.

*Nota:* No se ha realizado commit ni despliegue a rama principal (`main`), permaneciendo en `develop` conforme a las reglas del protocolo PolkDev.
