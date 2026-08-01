# Runbook — Respaldo y Restauración de Base de Datos

## 1. Generación de Respaldos
### Generación Automática
El programador de tareas de Laravel (`routes/console.php`) ejecuta diariamente la tarea:
```bash
php artisan backup:database
```
Los respaldos se almacenan en `storage/app/private/backups/backup_YYYYMMDD_HHMMSS.sql`.

### Generación Manual vía Web
Los usuarios con rol `ADMIN` pueden ir al menú **Respaldos** y presionar **Generar Respaldo Ahora**.

## 2. Restauración de Base de Datos
Para restaurar la base de datos a partir de un archivo de respaldo `.sql`:

1. Detener los servicios web temporalmente si es necesario:
   ```bash
   php artisan down
   ```
2. Ejecutar la restauración usando la herramienta `mysql` de línea de comandos:
   ```bash
   mysql -h 127.0.0.1 -u root -p aulaletras9 < storage/app/private/backups/backup_20260801_164613.sql
   ```
3. Limpiar las cachés de la aplicación:
   ```bash
   php artisan cache:clear
   php artisan up
   ```
