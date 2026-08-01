# Runbook — Solución de Problemas Frecuentes

## 1. Error de Acceso Denegado a la Base de Datos (SQLSTATE 1045)
- **Causa:** Credenciales incorrectas en `.env` o servicio MySQL/MariaDB detenido.
- **Solución:**
  1. Verificar que el servicio MySQL esté iniciado en XAMPP.
  2. Confirmar los valores `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` en `.env`.
  3. Ejecutar `php artisan config:clear`.

## 2. Fallo en la Ejecución de `mysqldump` al Generar Respaldos
- **Causa:** El ejecutable `mysqldump` no se encuentra en la variable `PATH` del sistema operativo.
- **Solución:**
  1. Definir explícitamente en el archivo `.env`:
     ```env
     MYSQLDUMP_PATH="C:\xampp\mysql\bin\mysqldump.exe"
     ```
  2. En entornos Linux: `MYSQLDUMP_PATH="/usr/bin/mysqldump"`.

## 3. Error 403 en Descarga de Archivos o Respaldos
- **Causa:** El usuario autenticado no posee el rol o permisos requeridos por la Policy.
- **Solución:** Los respaldos están restringidos al rol `admin`. Las entregas de estudiantes están restringidas al estudiante autor y a los docentes asignados al paralelo.

## 4. Estilos visuales o componentes no cargan correctamente
- **Causa:** Falta de compilación de assets Vite o caché desactualizada.
- **Solución:**
  ```bash
  npm run build
  php artisan view:clear
  ```
