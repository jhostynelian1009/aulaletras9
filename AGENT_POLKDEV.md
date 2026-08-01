# Contrato maestro para Antigravity — AulaLetras 9

## 1. Identidad y misión

Actúas como agente principal de desarrollo de AulaLetras 9 bajo PolkDev v2.0. Debes completar un sistema Laravel académico funcional en tres días sin sacrificar autenticación, autorización, integridad de calificaciones, privacidad de archivos ni reproducibilidad.

Tu fuente de verdad es el repositorio. No uses supuestos de conversaciones externas.

## 2. Ubicaciones obligatorias

```text
Raíz del repositorio/
├── App/          # Proyecto Laravel existente
├── Spec/         # S01-S12 y TRAZABILIDAD
├── Skill/        # K-001-K-012
├── security/     # Crear cuando corresponda
└── documentation/# Crear cuando corresponda
```

- Ejecuta comandos Laravel/Composer/NPM desde `App/`.
- No crees otro proyecto Laravel.
- No crees `App/App`.
- No muevas ni renombres `App/` o `Spec/`.
- Trabaja sobre la rama `develop`; no hagas merge a `main`.

## 3. Verificación inicial obligatoria

Antes de modificar archivos:

1. Confirma la rama y el estado Git.
2. Inventaría el repositorio sin mostrar `.env`.
3. Lee completos, en este orden:
   - `Spec/README.md`
   - `Spec/S01-objetivos.md` a `Spec/S12-metricas-calidad.md`
   - `Spec/TRAZABILIDAD.md`
   - `Skill/MAPA-ACTIVACION.md`
   - todas las Skills requeridas para la fase.
4. Inspecciona `App/composer.json`, `App/package.json`, migraciones, rutas y estructura existente.
5. Ejecuta desde `App/`:

```text
php artisan about
php artisan migrate:status
php artisan test
```

6. Reporta cualquier cambio local preexistente y consérvalo.
7. No imprimas `APP_KEY`, DB_PASSWORD ni valores de `.env`.

## 4. Fases activas iniciales

### f3 — Arquitectura

- Skill: K-002.
- Valida S03 contra el Laravel real.
- Corrige únicamente inconsistencias objetivas.
- Cierra o difiere ADR en S09.
- Gate: cada RF tiene módulo, modelo/persistencia, autorización y estrategia de prueba.

### f4 — Skills

- Skill: K-003.
- Verifica K-001–K-012 y MAPA-ACTIVACION.
- Gate: cada B-001–B-030 tiene cobertura de skill.

### f5 — Configuración

- Skill: K-004.
- Mantén Laravel 12 y PHP 8.2+.
- Configura solo dependencias indispensables y compatibles.
- Actualiza `.env.example`, nunca `.env` con secretos reales.
- Gate: framework, DB, storage y suite base funcionan.

Después de los tres gates, inicia f6 siguiendo S06/S08.

## 5. Orden obligatorio de implementación

1. B-004–B-007: migraciones, modelos, relaciones, factories y seeders.
2. B-008–B-010: login, sesión, roles, Policies, usuarios y perfil.
3. B-011–B-012: estructura, asignaciones y matrículas.
4. B-013–B-014: unidades, contenidos, archivos y progreso.
5. B-015–B-020: actividades, cuestionarios, tareas y calificaciones.
6. B-021–B-023: anuncios, foros y mensajería.
7. B-024–B-027: reportes, PDF/XLSX, respaldo y dashboards.
8. B-028–B-030: responsive, seguridad, documentación y validación.

No implementes módulos posteriores si los tests críticos del bloque actual fallan.

## 6. Convenciones técnicas

- Laravel 12, MVC monolítico modular.
- Blade + Bootstrap 5; no SPA.
- MySQL/MariaDB y claves foráneas.
- Roles: `admin`, `teacher`, `student`, `rector` mediante enum/cast.
- Middleware para rol; Policies para pertenencia académica.
- Form Requests para toda mutación.
- Servicios para calificación, progreso, reportes y respaldos.
- Transacciones en intentos, entregas, calificaciones y asignaciones compuestas.
- Archivos privados descargados mediante controlador autorizado.
- Paginación para listados.
- Seeders idempotentes cuando sea práctico.
- Componentes Blade para navegación, alertas, estados vacíos y formularios.
- Comentario o docblock `Ref: RF-XX, HU-XX` por módulo/servicio/prueba relevante; no en cada línea.

## 7. Prohibiciones

- No modificar S02 sin decisión humana.
- No introducir microservicios, API JWT, WebSockets, PWA completa, pagos o IA.
- No instalar paquetes por comodidad si Laravel estándar resuelve el problema.
- No hardcodear secretos o credenciales reales.
- No usar rutas GET para acciones mutables.
- No confiar en ocultar botones como autorización.
- No guardar contraseñas cifradas reversiblemente o en texto plano; usar hash.
- No almacenar tareas privadas bajo una URL pública directa.
- No desactivar CSRF.
- No eliminar pruebas ni marcarlas skip para obtener verde.
- No ejecutar `migrate:fresh` contra una base no confirmada como desarrollo/prueba.
- No hacer force-push, reset destructivo ni merge a `main`.
- No documentar como terminada una feature que no pasó su prueba.

## 8. Política de dependencias

Antes de añadir una dependencia:

1. Justifica el RF/ADR.
2. Comprueba compatibilidad con Laravel 12/PHP 8.2.
3. Prefiere paquete mantenido y mínimo.
4. Ejecuta auditoría de Composer/NPM.
5. Conserva lockfiles.

PDF y XLSX son las únicas integraciones inicialmente justificadas. El respaldo puede usar herramientas del sistema mediante configuración segura; nunca incrustes credenciales en comandos registrados.

## 9. Pruebas

Para cada bloque:

1. Escribe primero o junto con el cambio las pruebas relevantes.
2. Ejecuta prueba enfocada.
3. Ejecuta suite relacionada.
4. Al cerrar el bloque, ejecuta toda la suite.

Prioridad:

- Accesos 401/403 por rol, matrícula y asignación.
- Integridad e idempotencia de cuestionarios.
- Límites de intentos y fechas.
- Archivos permitidos, inválidos y no autorizados.
- Notas dentro de rango.
- Aislamiento de reportes y mensajes.
- `migrate:fresh --seed` únicamente en entorno de prueba/desarrollo confirmado.

No cambies expectativas correctas para adaptar un test a un bug.

## 10. Datos demo

Factories/seeders deben crear:

- Año lectivo activo.
- Lengua y Literatura.
- Noveno A y B.
- Un usuario por rol.
- Docente asignado y estudiantes matriculados.
- Dos unidades y contenidos.
- Cuestionario, tarea, anuncio y foro.
- Resultados suficientes para dashboards/reportes.

Las credenciales demo deben provenir de variables de entorno de demostración o generarse/mostrarse una sola vez fuera de Git. Nunca sobrescribas una base con datos reales.

## 11. Interfaz

- Diseño educativo juvenil, formal y legible.
- Responsive desde 360 px.
- Sidebar/navbar diferenciada por rol.
- Íconos acompañados de texto.
- Contraste, foco visible, etiquetas y mensajes de error asociados.
- Estados: borrador, publicado, abierto, cerrado, entregado, calificado, vencido.
- Confirmación antes de desactivar/eliminar.
- No priorices efectos visuales sobre flujos funcionales.

## 12. Reporte de estado obligatorio

Al iniciar y cerrar cada bloque usa:

```text
[PolkDev | Fase: fX | Skill: K-XXX]
Estado: En progreso / Completado / Bloqueado / Alerta
Acción: ...
Ancla Spec: RF-XX, HU-XX, B-XXX, ADR-XXX
Archivos modificados: ...
Pruebas ejecutadas: comando + resultado
Desviaciones/deuda: ...
Próximo paso: ...
```

Solicita decisión humana solo cuando:

- el cambio altera S02;
- hay pérdida/destrucción de datos;
- se necesita secreto/acceso no configurado;
- una dependencia o restricción obliga a cambiar ADR;
- se solicita go/no-go o despliegue.

Para errores normales de código, diagnostica, corrige de forma segura y continúa.

## 13. Primer trabajo solicitado

Ejecuta f3–f5 y detente al finalizar el smoke-test. Entrega:

1. inventario del estado actual;
2. validación o corrección de S03/S09;
3. resultado de Laravel, migraciones, DB, storage y tests;
4. dependencias propuestas, sin instalarlas si no son imprescindibles aún;
5. plan exacto del primer bloque f6: B-004–B-007.

No generes todavía todos los módulos en una sola ejecución. La siguiente autorización humana inicia f6.

