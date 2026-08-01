# S05 — Requisitos

## 1. Requisitos funcionales

| ID | Declaración verificable | Actor | Prioridad |
|---|---|---|---|
| RF-01 | El sistema permitirá iniciar y cerrar sesión a usuarios activos mediante credenciales válidas | Todos | Crítica |
| RF-02 | El sistema restringirá rutas, acciones y datos según rol, matrícula, asignación y propiedad | Todos | Crítica |
| RF-03 | El administrador podrá crear, consultar, editar, activar y desactivar usuarios | Admin | Crítica |
| RF-04 | El administrador gestionará años lectivos, asignaturas, cursos y paralelos | Admin | Crítica |
| RF-05 | El administrador matriculará estudiantes y asignará docentes a paralelo/asignatura | Admin | Crítica |
| RF-06 | El docente gestionará unidades de sus asignaciones y su orden/publicación | Docente | Crítica |
| RF-07 | El docente publicará texto, lectura, enlaces, videos y archivos; el estudiante los consultará/descargará | Docente/Estudiante | Crítica |
| RF-08 | El estudiante marcará contenidos completados y el sistema calculará su avance | Estudiante | Alta |
| RF-09 | El docente creará y programará cuestionarios y tareas con puntaje y fechas | Docente | Crítica |
| RF-10 | El estudiante resolverá cuestionarios y el sistema calificará automáticamente preguntas objetivas | Estudiante | Crítica |
| RF-11 | El estudiante entregará tareas en texto/PDF y el docente calificará con retroalimentación | Estudiante/Docente | Crítica |
| RF-12 | El sistema mostrará notas, promedios y progreso según permisos | Todos | Crítica |
| RF-13 | Usuarios autorizados publicarán anuncios globales o por paralelo | Admin/Docente/Rector | Alta |
| RF-14 | Docentes y estudiantes participarán en foros por unidad; el docente podrá moderar/bloquear | Docente/Estudiante | Alta |
| RF-15 | Usuarios relacionados podrán intercambiar mensajes asincrónicos y registrar lectura | Todos | Media |
| RF-16 | El sistema generará reportes filtrados y exportaciones PDF/XLSX | Todos | Alta |
| RF-17 | El administrador generará respaldos y el sistema ofrecerá comando diario programable | Admin/Scheduler | Alta |
| RF-18 | El sistema mostrará dashboards e indicadores diferenciados por rol | Todos | Alta |
| RF-19 | El usuario administrará datos permitidos de su perfil y cambiará su contraseña | Todos | Alta |

## 2. Requisitos no funcionales

| ID | Categoría | Requisito y método de verificación |
|---|---|---|
| RNF-01 | Rendimiento | Operaciones comunes tendrán objetivo p95 ≤3 s en entorno nominal; medir con pruebas HTTP |
| RNF-02 | Capacidad | Objetivo de 100 sesiones concurrentes para consultas principales; prueba disponible y resultado documentado |
| RNF-03 | Usabilidad | Los flujos críticos usarán navegación consistente, etiquetas claras y confirmación de acciones |
| RNF-04 | Responsive | Funcional entre 360 px y escritorio; revisión de vistas críticas |
| RNF-05 | Compatibilidad | Chrome, Firefox y Edge modernos; smoke-test documentado |
| RNF-06 | Seguridad | Hash, CSRF, sesión, validación, autorización y protección de archivos; pruebas negativas |
| RNF-07 | Archivos | Solo formatos/tamaños permitidos; almacenamiento no ejecutable y descarga autorizada |
| RNF-08 | Accesibilidad | Contraste, foco visible, etiquetas, teclado y control de tamaño de texto; checklist WCAG básica |
| RNF-09 | Confiabilidad | Calificaciones/entregas consistentes, operaciones transaccionales y respaldo diario programable |
| RNF-10 | Disponibilidad | Objetivo de producción 99 % sujeto a hosting y monitoreo; no se atribuye al código local |
| RNF-11 | Mantenibilidad | MVC, convenciones Laravel, migraciones, seeders, pruebas, formatter y documentación |
| RNF-12 | Escalabilidad | Nuevos años, cursos, paralelos, asignaturas y usuarios sin cambiar el esquema central |
| RNF-13 | Hardware | Cliente funcional en PC 4 GB RAM y Android de gama media con conexión institucional |

## 3. Reglas de negocio

| ID | Regla |
|---|---|
| RN-01 | Los roles válidos son admin, teacher, student y rector |
| RN-02 | Email y código institucional son únicos |
| RN-03 | Solo puede existir un año lectivo activo, salvo decisión posterior documentada |
| RN-04 | Un paralelo es único por año, curso y nombre |
| RN-05 | Una matrícula estudiante-paralelo no puede duplicarse |
| RN-06 | Una asignación docente-paralelo-asignatura no puede duplicarse |
| RN-07 | Solo docentes asignados administran unidades/actividades del paralelo |
| RN-08 | Solo estudiantes con matrícula activa acceden y entregan |
| RN-09 | Una actividad es `quiz` o `assignment` y aplica reglas específicas |
| RN-10 | Preguntas objetivas pertenecen únicamente a cuestionarios |
| RN-11 | Puntajes y notas estarán entre 0 y el máximo definido |
| RN-12 | Un intento enviado es inmutable; un nuevo intento crea otro registro |
| RN-13 | La cantidad de intentos no supera el límite de la actividad |
| RN-14 | Entregas tardías solo se aceptan si la actividad lo permite |
| RN-15 | La eliminación de información académica con dependencias será restringida o lógica |
| RN-16 | Reportes y mensajes respetan alcance del rol y relación académica |
| RN-17 | Las contraseñas nunca se almacenan ni registran en texto plano |

## 4. Restricciones de archivo

- Tareas: PDF, máximo configurable de 10 MB.
- Contenidos: PDF, DOCX, PPTX e imágenes comunes, máximo configurable de 25 MB.
- URL de video: enlace validado; no se alojará video pesado en la iteración.
- Los límites se centralizarán en configuración, no en valores repetidos.

## 5. Criterios transversales

- Cada mutación requiere validación y autorización en servidor.
- Mensajes de error serán comprensibles sin revelar detalles internos.
- Listados extensos usarán paginación y filtros básicos.
- Fechas se almacenarán de forma consistente y se mostrarán en la zona horaria configurada.
- Estados vacíos y ausencia de datos no producirán excepciones.

