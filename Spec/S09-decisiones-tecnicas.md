# S09 — Decisiones técnicas (ADR)

## ADR-001 — Laravel 12

- **Estado:** aceptada.
- **Contexto:** aplicación académica MVC, equipo familiarizado con PHP/Laravel y plazo de tres días.
- **Decisión:** Laravel 12 sobre PHP 8.2+.
- **Alternativas:** Django; Laravel 11.
- **Consecuencia:** alta productividad y convenciones integradas. Laravel 11 se descarta por fin de soporte de seguridad en marzo de 2026.
- **Fuente:** https://laravel.com/docs/13.x/releases

## ADR-002 — Monolito modular MVC

- **Estado:** aceptada.
- **Decisión:** una aplicación Laravel organizada por módulos lógicos, sin microservicios.
- **Razón:** transacciones simples, despliegue económico y menor riesgo.
- **Consecuencia:** escalará verticalmente; futuras extracciones requieren nuevo ADR.

## ADR-003 — Blade y Bootstrap 5

- **Estado:** aceptada.
- **Decisión:** interfaz renderizada en servidor con Blade y componentes Bootstrap reutilizables.
- **Alternativas:** SPA React/Vue, Tailwind personalizado.
- **Razón:** menor tiempo, menos estado cliente y demostración sencilla.

## ADR-004 — MySQL/MariaDB

- **Estado:** aceptada.
- **Decisión:** persistencia relacional con claves foráneas, índices y migraciones.
- **Razón:** compatibilidad con XAMPP/hosting y naturaleza relacional del dominio.
- **Consecuencia:** pruebas deben usar motor compatible para validar restricciones.

## ADR-005 — Roles simples más Policies

- **Estado:** aceptada.
- **Decisión:** campo enumerado `role` en usuarios, middleware para rol y Policies para pertenencia.
- **Alternativa:** paquete de permisos dinámicos.
- **Razón:** cuatro roles estables y plazo corto.
- **Consecuencia:** permisos granulares futuros exigirán migrar a roles/permisos normalizados.

## ADR-006 — Autenticación por sesión

- **Estado:** aceptada.
- **Decisión:** sesiones web y CSRF; no API token/JWT para la iteración.
- **Razón:** aplicación Blade monolítica.
- **Consecuencia:** una futura app móvil requerirá API y nuevo esquema de autenticación.

## ADR-007 — Archivos privados

- **Estado:** aceptada.
- **Decisión:** tareas y recursos sensibles se almacenan fuera del acceso público y se descargan mediante controlador autorizado.
- **Razón:** impedir acceso por URL adivinada.
- **Consecuencia:** cada descarga pasa por Policy y puede requerir streaming.

## ADR-008 — Mensajería asincrónica

- **Estado:** aceptada.
- **Decisión:** mensajes persistidos con recarga o polling moderado; no WebSockets.
- **Razón:** satisface comunicación interna sin infraestructura adicional.
- **Consecuencia:** no existe presencia ni entrega instantánea garantizada.

## ADR-009 — Offline mediante descarga

- **Estado:** aceptada.
- **Decisión:** permitir descarga de recursos para consulta local; no PWA completa.
- **Razón:** interpretación viable de RF-07/RNF-13 en tres días.

## ADR-010 — Exportaciones

- **Estado:** aceptada condicionada a smoke-test f5.
- **Decisión:** PDF mediante integración Dompdf compatible y XLSX mediante PhpSpreadsheet o adaptador equivalente mantenido.
- **Razón:** formatos requeridos sin construir motores propios.
- **Consecuencia:** dependencias deben auditarse y fijarse en lockfile.

## ADR-011 — Respaldo

- **Estado:** aceptada condicionada al servidor.
- **Decisión:** servicio que invoca mecanismo seguro de dump, registra resultado y se expone a comando Artisan; scheduler diario.
- **Razón:** respaldo real sin introducir panel de infraestructura complejo.
- **Consecuencia:** requiere binario, permisos, ruta y cron en producción; secretos nunca van en argumentos/logs visibles.

## ADR-012 — Pruebas

- **Estado:** aceptada.
- **Decisión:** Feature tests para flujos/permisos y Unit tests para servicios de cálculo; E2E manual documentado.
- **Razón:** mayor riesgo está en autorización y reglas de evaluación.
- **Umbral:** objetivo 80 % líneas y 70 % ramas en dominio crítico; todas las pruebas críticas obligatorias.

## ADR-013 — Eliminación restringida/lógica

- **Estado:** aceptada.
- **Decisión:** catálogos sin uso pueden eliminarse; registros académicos dependientes se desactivan o usan soft delete.
- **Razón:** preservar trazabilidad de notas, intentos y entregas.

