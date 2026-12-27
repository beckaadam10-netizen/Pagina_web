# METALINE.DEV

Web corporativa y panel administrativo. Laravel 13, Blade, Tailwind CSS 4, Vite 8 y MariaDB/MySQL.

## Requisitos

PHP 8.4, Composer 2, Node 22.12 o posterior y MariaDB o MySQL.

## Instalación

1. Crea una base de datos `metaline_web` y un usuario con permisos solo sobre ella.
2. Instala y configura:

   ```bash
   composer install
   npm install
   cp .env.example .env    # completa DB_PASSWORD
   php artisan key:generate
   php artisan migrate --seed    # tablas, roles y contenido inicial
   npm run build
   ```

## Uso diario

```bash
php artisan serve    # http://localhost:8000
npm run dev          # recarga estilos y scripts, en otra terminal
php artisan test
```

El `.htaccess` de la raíz bloquea el acceso por Apache a todo salvo `diseno/`.

## Carpetas

- `app/Http/Controllers/Web` y `Admin`: web pública y panel
- `routes/web.php` y `routes/admin.php`: sus rutas
- `resources/views/web`, `admin` y `components`: vistas
- `diseno/`: maquetas aprobadas, solo como referencia
