# Runbook — Guía de Despliegue en Producción

## 1. Servidor y Entorno
- Servidor Linux (Ubuntu 22.04 LTS recomendado) o Windows Server con Nginx/Apache.
- PHP 8.2+ con OPcache activado.
- MySQL 8.0+.
- Binario `mysqldump` accesible en el PATH del sistema o configurado mediante la variable `MYSQLDUMP_PATH`.

## 2. Variables de Entorno Recomendadas para Producción
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://aulaletras.midominio.edu.ec
SESSION_SECURE_COOKIE=true
FILESYSTEM_DISK=local
MYSQLDUMP_PATH=/usr/bin/mysqldump
```

## 3. Comandos de Despliegue
```bash
# 1. Obtener última versión del repositorio
git pull origin main

# 2. Instalar dependencias optimizadas de Composer y NPM
composer install --no-dev --optimize-autoloader
npm ci && npm run build

# 3. Migraciones de base de datos
php artisan migrate --force

# 4. Optimización de cachés de Laravel
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 5. Permisos de directorios de almacenamiento
chmod -R 775 storage bootstrap/cache
```

## 4. Configuración del Cron para Programación de Respaldos
Añadir al crontab del usuario del servidor web (`www-data`):
```cron
* * * * * cd /var/www/aulaletras9/App && php artisan schedule:run >> /dev/null 2>&1
```
Esto garantiza la ejecución diaria del comando `backup:database` a las 00:00 UTC.
