# S02 — Alcance

## 1. Definición del producto

AulaLetras 9 es un sistema web responsive para organizar el proceso académico de Lengua y Literatura: usuarios, paralelos, contenidos, actividades, calificaciones, comunicación y reportes.

## 2. Actores

| Actor | Responsabilidad |
|---|---|
| Administrador | Usuarios, estructura académica, asignaciones, matrículas y respaldos |
| Docente | Contenidos, actividades, calificaciones, comunicación y reportes de sus paralelos |
| Estudiante | Aprendizaje, intentos, entregas, progreso y comunicación dentro de su matrícula |
| Rectorado | Consulta institucional y exportación de reportes, sin modificación académica |

## 3. Alcance incluido

| Módulo | Funciones incluidas |
|---|---|
| Autenticación | Login, logout, sesiones, estado activo y cambio de contraseña |
| Usuarios | CRUD, rol, código institucional, activación y restablecimiento administrado |
| Estructura académica | Años, asignaturas, cursos, paralelos, asignaciones y matrículas |
| Unidades | Crear, ordenar, publicar y administrar por asignación docente |
| Contenidos | Texto, lectura, video/enlace y archivo descargable |
| Progreso | Completar contenido y calcular avance por unidad |
| Actividades | Cuestionarios y tareas con fechas, puntaje y estado |
| Cuestionarios | Opción múltiple, verdadero/falso, completar, intentos y calificación automática |
| Tareas | Respuesta textual/PDF, entrega, nota y retroalimentación manual |
| Calificaciones | Historial, promedio y avance según permisos |
| Anuncios | Avisos globales o por paralelo con vigencia |
| Foros | Foro por unidad, temas/respuestas y bloqueo docente |
| Mensajería | Bandeja, envío, lectura y actualización periódica; sin WebSockets |
| Reportes | Consulta y exportación PDF/XLSX por estudiante y paralelo |
| Respaldos | Generación manual y comando programable diariamente |
| Dashboards | Indicadores diferenciados para cuatro roles |

## 4. Alcance excluido

- Chat en tiempo real mediante WebSockets.
- Uso completo de la plataforma sin conexión; solo descarga de recursos.
- Videollamadas, streaming o clases en vivo.
- Aplicación Android/iOS nativa.
- Integración con WhatsApp, SMS, correo institucional o Ministerio de Educación.
- IA generativa o corrección automática de redacciones.
- Pagos o suscripciones.
- Edición colaborativa simultánea.
- Arquitectura distribuida, microservicios o clúster de alta disponibilidad.
- Gestión de todas las asignaturas en la experiencia inicial, aunque el modelo permite agregarlas.

## 5. Matriz resumida de permisos

| Capacidad | Admin | Docente | Estudiante | Rectorado |
|---|:---:|:---:|:---:|:---:|
| Usuarios/estructura | CRUD | No | No | Lectura |
| Unidades/contenidos | Supervisión | CRUD propios | Lectura matriculada | Lectura |
| Actividades | Supervisión | CRUD propias | Resolver/entregar | Lectura |
| Calificaciones | Global | Paralelos propios | Propias | Global |
| Comunicación | Moderar | Publicar/participar | Participar | Lectura/mensaje |
| Reportes | Global | Paralelos propios | Reporte propio | Global |
| Respaldos | Ejecutar | No | No | No |

## 6. Restricciones

- Tres días de desarrollo.
- Laravel 12 sobre PHP 8.2+.
- MySQL/MariaDB.
- Cliente compatible con PC de 4 GB RAM y Android de gama media.
- Interfaz usable desde 360 px.
- Datos pedagógicos iniciales demostrativos y reemplazables.
- Producción condicionada a disponer de hosting PHP, base de datos, cron y almacenamiento.

## 7. Supuestos

- La institución entregará posteriormente usuarios y contenido real.
- Cada estudiante pertenece a un paralelo activo por año lectivo.
- Una asignación docente relaciona docente, paralelo y asignatura.
- Los contenidos descargables satisfacen el requisito offline inicial.
- El 99 % de disponibilidad es objetivo del hosting, no garantía del software local.
- El respaldo diario requiere configurar el scheduler/cron en producción.

## 8. Control de cambios

Durante los tres días, cualquier requisito nuevo exige:

1. registrar la solicitud en S06;
2. estimar impacto;
3. retirar o diferir trabajo equivalente;
4. aprobar el cambio antes de modificar App.

