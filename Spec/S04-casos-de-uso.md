# S04 — Casos de uso

## Convenciones

- **Precondición global:** el sistema y la base de datos están disponibles.
- **Postcondición global:** las operaciones exitosas quedan persistidas y autorizadas.
- Los errores de validación no deben producir cambios parciales.

## UC-01 — Autenticarse

- **Actor:** cualquier usuario activo.
- **Precondición:** cuenta existente.
- **Flujo:** abre login → ingresa credenciales → sistema valida → regenera sesión → redirige al dashboard del rol.
- **Alternativas:** credenciales inválidas, cuenta inactiva o sesión expirada muestran mensaje sin revelar cuál dato falló.
- **Postcondición:** sesión autenticada con rol disponible.
- **Ref:** RF-01, RF-02, HU-01, HU-02.

## UC-02 — Administrar usuarios

- **Actor:** administrador.
- **Precondición:** sesión administrativa.
- **Flujo:** lista usuarios → crea/edita datos y rol → valida unicidad → guarda → activa, desactiva o restablece acceso.
- **Alternativas:** email/código duplicado; no se permite desactivar al único administrador activo.
- **Postcondición:** cuenta lista o estado actualizado.
- **Ref:** RF-03, RF-19, HU-03, HU-19.

## UC-03 — Configurar estructura académica

- **Actor:** administrador.
- **Flujo:** crea año → asignatura → curso → paralelo → asigna docente → matricula estudiantes.
- **Alternativas:** duplicados o fechas incoherentes son rechazados.
- **Postcondición:** paralelo operativo con docente y estudiantes.
- **Ref:** RF-04, RF-05, HU-04, HU-05.

## UC-04 — Gestionar unidades y contenidos

- **Actor:** docente asignado.
- **Precondición:** asignación docente activa.
- **Flujo:** selecciona paralelo → crea unidad → agrega contenido → ordena → publica.
- **Alternativas:** archivo inválido, enlace incorrecto o usuario sin asignación.
- **Postcondición:** contenido visible para estudiantes matriculados.
- **Ref:** RF-06, RF-07, HU-06, HU-07.

## UC-05 — Registrar progreso

- **Actor:** estudiante.
- **Precondición:** matrícula activa y contenido publicado.
- **Flujo:** consulta contenido → marca completado → sistema registra fecha → recalcula porcentaje.
- **Alternativa:** no puede marcar contenido fuera de su matrícula.
- **Postcondición:** avance actualizado sin duplicados.
- **Ref:** RF-08, HU-08.

## UC-06 — Crear actividad

- **Actor:** docente asignado.
- **Flujo:** selecciona unidad → elige cuestionario/tarea → define fechas, puntaje e intentos → guarda borrador → publica.
- **Alternativas:** fecha límite anterior a apertura o puntaje inválido.
- **Postcondición:** actividad disponible según programación.
- **Ref:** RF-09, HU-09.

## UC-07 — Resolver cuestionario

- **Actor:** estudiante.
- **Precondición:** actividad publicada, abierta e intentos disponibles.
- **Flujo:** inicia intento → responde → envía → sistema compara respuestas → calcula nota → muestra resultado.
- **Alternativas:** intento vencido, incompleto o doble envío; el servidor conserva un único resultado.
- **Postcondición:** intento cerrado con respuestas y nota.
- **Ref:** RF-10, HU-10.

## UC-08 — Entregar y calificar tarea

- **Actores:** estudiante y docente.
- **Precondición:** tarea abierta y matrícula/asignación válidas.
- **Flujo estudiante:** escribe respuesta o adjunta PDF → envía → recibe confirmación.
- **Flujo docente:** abre entrega → asigna nota y retroalimentación → guarda calificación.
- **Alternativas:** formato/tamaño inválido, entrega tardía no permitida o nota fuera de rango.
- **Postcondición:** entrega y calificación trazables.
- **Ref:** RF-11, HU-11.

## UC-09 — Consultar calificaciones y progreso

- **Actores:** estudiante, docente, administrador y rectorado.
- **Flujo:** selecciona filtro autorizado → sistema consolida cuestionarios, tareas y avance → muestra resultados.
- **Alternativa:** ausencia de datos muestra estado vacío, no error.
- **Postcondición:** consulta sin modificar información.
- **Ref:** RF-12, HU-12.

## UC-10 — Comunicar anuncios y foro

- **Actores:** administrador, docente, estudiante, rectorado según permiso.
- **Flujo:** autorizado publica anuncio/foro → destinatarios consultan → participan → docente modera o bloquea.
- **Alternativas:** anuncio vencido o foro bloqueado impiden nuevas participaciones.
- **Postcondición:** comunicación asociada a contexto académico.
- **Ref:** RF-13, RF-14, HU-13, HU-14.

## UC-11 — Intercambiar mensajes

- **Actor:** usuario autenticado.
- **Flujo:** selecciona destinatario permitido → escribe → envía → destinatario consulta → sistema registra lectura.
- **Alternativas:** destinatario inactivo o no relacionado académicamente.
- **Postcondición:** mensaje persistido; interfaz se actualiza periódicamente.
- **Ref:** RF-15, HU-15.

## UC-12 — Generar reporte

- **Actores:** estudiante, docente, administrador y rectorado.
- **Flujo:** selecciona filtros permitidos → visualiza → elige PDF/XLSX → sistema genera archivo.
- **Alternativas:** filtros no autorizados o sin datos.
- **Postcondición:** archivo coherente con la vista y los permisos.
- **Ref:** RF-16, HU-16.

## UC-13 — Ejecutar respaldo

- **Actor:** administrador o scheduler.
- **Precondición:** acceso a base, directorio y herramienta de respaldo.
- **Flujo:** solicita respaldo → sistema ejecuta → almacena archivo → registra tamaño/estado → permite descarga autorizada.
- **Alternativas:** fallo de comando/espacio produce estado fallido y mensaje seguro.
- **Postcondición:** respaldo registrado sin exponer credenciales.
- **Ref:** RF-17, HU-17.

## UC-14 — Consultar dashboard

- **Actor:** cualquier rol.
- **Flujo:** inicia sesión → sistema determina rol → calcula indicadores autorizados → muestra accesos rápidos.
- **Postcondición:** panel personalizado, sin datos ajenos.
- **Ref:** RF-18, HU-18.

