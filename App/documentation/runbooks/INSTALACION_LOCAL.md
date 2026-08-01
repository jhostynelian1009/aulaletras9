# Runbook — Instalación y Configuración Local

## 1. Requisitos Previos
- PHP >= 8.2 con extensiones `pdo_mysql`, `mbstring`, `gd`, `zip`, `xml`.
- Composer >= 2.5.
- Node.js >= 18 y NPM.
- MySQL / MariaDB Server.
- XAMPP / WampServer o MariaDB local.

## 2. Pasos de Instalación
1. Ubicarse en el directorio del proyecto:
   ```bash
   cd c:\xampp\htdocs\aulaletras9\App
   ```
2. Instalar dependencias de PHP:
   ```bash
   composer install
   ```
3. Instalar dependencias de JavaScript:
   ```bash
   npm install
   ```
4. Configurar el archivo de entorno `.env`:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
5. Configurar los parámetros de base de datos en `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=aulaletras9
   DB_USERNAME=root
   DB_PASSWORD=
   DEMO_PASSWORD=Password123!
   ```
6. Ejecutar migraciones y datos demostrativos:
   ```bash
   php artisan migrate --seed
   ```
7. Compilar recursos con Vite:
   ```bash
   npm run build
   ```
8. Iniciar el servidor local:
   ```bash
   php artisan serve
   ```
   Acceder a la aplicación en `http://localhost:8000`.
