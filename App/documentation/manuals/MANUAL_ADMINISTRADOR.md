# Manual del Administrador del Sistema — AulaLetras 9

## 1. Introducción
El módulo de administración permite gestionar usuarios, estructura académica institicional, asignaciones, respaldos de base de datos y la seguridad global de la plataforma.

## 2. Gestión de Usuarios y Roles
1. En el menú **Usuarios**, cree cuentas con roles: `admin`, `teacher`, `student` o `rector`.
2. Asigne un `institutional_code` único.
3. Habilite o deshabilite cuentas mediante el botón **Activar/Desactivar**. El sistema protege al menos una cuenta de administrador activa.
4. Ejecute el blanqueo seguro de contraseña cuando el usuario lo solicite.

## 3. Estructura Académica y Asignaciones
- **Años Lectivos:** Registre periodos lectivos y active el periodo vigente.
- **Cursos y Paralelos:** Gestione los niveles (9no EGB) y paralelos (A, B, etc.).
- **Asignaturas:** Cree asignaturas con código único (ej. `LL9`).
- **Asignaciones Docentes:** Vincule un docente con una asignatura y paralelo determinado.
- **Matrículas:** Inscriba a los estudiantes en sus paralelos correspondientes.

## 4. Comunicados Globales
Cree anuncios institucionales sin restricción de paralelo. Dichos anuncios serán visibles para todos los usuarios de la plataforma mientras estén vigentes.

## 5. Respaldos y Mantenimiento
1. En el menú **Respaldos**, ejecute respaldos manuales con el botón **Generar Respaldo Ahora**.
2. El sistema almacena los archivos `.sql` en el directorio de almacenamiento privado seguro (`storage/app/private/backups`).
3. Descargue únicamente respaldos autorizados mediante `BackupPolicy`.
