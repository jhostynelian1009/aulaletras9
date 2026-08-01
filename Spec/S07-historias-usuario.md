# S07 — Historias de usuario

## HU-01 — Iniciar sesión

**Como** usuario activo, **quiero** iniciar sesión **para** acceder a mi panel.  
**Ref:** RF-01, UC-01.

```gherkin
Dado que tengo credenciales válidas y una cuenta activa
Cuando envío el formulario de acceso
Entonces el sistema regenera mi sesión y muestra el dashboard de mi rol
```

## HU-02 — Protección por rol

**Como** propietario institucional, **quiero** restringir funciones y datos **para** impedir accesos indebidos.  
**Ref:** RF-02, UC-01.

```gherkin
Dado que un usuario intenta acceder a una función o recurso no autorizado
Cuando el servidor evalúa rol y pertenencia
Entonces rechaza la operación con 403 y no modifica información
```

## HU-03 — Gestionar usuarios

**Como** administrador, **quiero** gestionar cuentas **para** controlar el acceso institucional.  
**Ref:** RF-03, UC-02.

```gherkin
Dado que no existe otro usuario con el mismo email o código
Cuando registro datos válidos y un rol permitido
Entonces la cuenta se crea y aparece en el listado administrativo
```

## HU-04 — Configurar estructura académica

**Como** administrador, **quiero** crear año, asignatura, curso y paralelo **para** organizar la institución.  
**Ref:** RF-04, UC-03.

```gherkin
Dado un año lectivo válido
Cuando creo un paralelo con combinación no repetida de año, curso y nombre
Entonces queda disponible para asignaciones y matrículas
```

## HU-05 — Asignar y matricular

**Como** administrador, **quiero** asignar docentes y matricular estudiantes **para** habilitar el trabajo académico.  
**Ref:** RF-05, UC-03.

```gherkin
Dado un paralelo, una asignatura y usuarios activos
Cuando realizo asignación y matrícula no duplicadas
Entonces docente y estudiante acceden al contexto correspondiente
```

## HU-06 — Gestionar unidades

**Como** docente, **quiero** organizar unidades **para** estructurar los temas del curso.  
**Ref:** RF-06, UC-04.

```gherkin
Dado que estoy asignado al paralelo
Cuando creo y publico una unidad válida
Entonces los estudiantes matriculados pueden verla en el orden definido
```

## HU-07 — Publicar contenidos

**Como** docente, **quiero** publicar recursos variados **para** apoyar el aprendizaje.  
**Ref:** RF-07, UC-04.

```gherkin
Dado una unidad propia y un recurso válido
Cuando publico el contenido
Entonces el estudiante matriculado puede consultarlo o descargarlo
```

## HU-08 — Registrar avance

**Como** estudiante, **quiero** marcar contenidos completados **para** conocer mi progreso.  
**Ref:** RF-08, UC-05.

```gherkin
Dado un contenido publicado de mi paralelo
Cuando lo marco como completado
Entonces el sistema registra una sola finalización y recalcula mi porcentaje
```

## HU-09 — Crear actividades

**Como** docente, **quiero** programar cuestionarios y tareas **para** evaluar a mis estudiantes.  
**Ref:** RF-09, UC-06.

```gherkin
Dado una unidad propia
Cuando guardo tipo, fechas y puntaje válidos y publico
Entonces la actividad se muestra durante su periodo disponible
```

## HU-10 — Resolver cuestionario

**Como** estudiante, **quiero** responder un cuestionario **para** conocer inmediatamente mi resultado.  
**Ref:** RF-10, UC-07.

```gherkin
Dado un cuestionario abierto y un intento disponible
Cuando envío mis respuestas
Entonces el sistema cierra el intento, califica una vez y muestra la nota
```

## HU-11 — Entregar y calificar tarea

**Como** estudiante, **quiero** entregar texto o PDF; **como** docente, quiero calificarlo **para** recibir/ofrecer retroalimentación.  
**Ref:** RF-11, UC-08.

```gherkin
Dado una tarea abierta
Cuando el estudiante envía contenido válido y el docente asigna nota y feedback
Entonces ambos consultan la entrega y su estado actualizado según permisos
```

## HU-12 — Consultar progreso y notas

**Como** usuario autorizado, **quiero** consultar resultados **para** identificar avances y dificultades.  
**Ref:** RF-12, UC-09.

```gherkin
Dado resultados académicos existentes
Cuando aplico un filtro dentro de mi alcance
Entonces veo notas y progreso correctos sin datos no autorizados
```

## HU-13 — Publicar anuncios

**Como** docente o autoridad, **quiero** publicar avisos **para** informar oportunamente.  
**Ref:** RF-13, UC-10.

```gherkin
Dado un anuncio vigente dirigido a un paralelo o a todos
Cuando un destinatario abre su panel
Entonces visualiza el aviso mientras se encuentre vigente
```

## HU-14 — Participar en foros

**Como** estudiante o docente, **quiero** participar en foros de unidad **para** resolver dudas académicas.  
**Ref:** RF-14, UC-10.

```gherkin
Dado un foro abierto de mi contexto académico
Cuando publico o respondo contenido válido
Entonces la participación aparece con autor y fecha
```

## HU-15 — Enviar mensajes

**Como** usuario relacionado, **quiero** enviar mensajes internos **para** comunicarme sin WhatsApp.  
**Ref:** RF-15, UC-11.

```gherkin
Dado un destinatario activo permitido
Cuando envío un mensaje válido
Entonces aparece en enviados, en la bandeja del destinatario y registra lectura
```

## HU-16 — Exportar reportes

**Como** usuario autorizado, **quiero** exportar resultados **para** analizarlos o presentarlos.  
**Ref:** RF-16, UC-12.

```gherkin
Dado un filtro autorizado con resultados
Cuando selecciono PDF o XLSX
Entonces descargo un archivo con los mismos datos y filtros visibles
```

## HU-17 — Respaldar información

**Como** administrador, **quiero** generar respaldos **para** reducir el riesgo de pérdida.  
**Ref:** RF-17, UC-13.

```gherkin
Dado acceso válido a base de datos y almacenamiento
Cuando ejecuto el respaldo
Entonces el sistema registra éxito/fallo y, si es exitoso, conserva el archivo
```

## HU-18 — Consultar dashboard

**Como** usuario, **quiero** un panel correspondiente a mi rol **para** acceder rápidamente a información relevante.  
**Ref:** RF-18, UC-14.

```gherkin
Dado que inicié sesión
Cuando ingreso al dashboard
Entonces veo únicamente indicadores y accesos autorizados para mi rol
```

## HU-19 — Administrar perfil

**Como** usuario, **quiero** actualizar datos permitidos y mi contraseña **para** mantener mi cuenta.  
**Ref:** RF-19, UC-02.

```gherkin
Dado que confirmo mi contraseña actual
Cuando ingreso una contraseña nueva válida y confirmada
Entonces el sistema actualiza el hash e invalida condiciones inseguras previas
```

