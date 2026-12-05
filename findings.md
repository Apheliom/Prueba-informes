# Findings - SISTEMA INFORMES

- **Stack**: PHP `>=8.4` (`composer.json`), autoload PSR-4 (`App\` -> `app/`), sin dependencias externas en `vendor/` (`autoload_psr4.php` usa rutas relativas).
- **Entrypoint / Routing**: `public/router.php` sirve estáticos desde `public/` y delega el resto a `public/index.php`. Compatible con `php -S 0.0.0.0:${PORT:-10000} -t public public/router.php`.
- **Base de datos**: `config/database.php` es el único punto de conexión PDO MySQL; adaptado para leer `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS` con respaldo local.
- **Entorno y sesiones**: `config/app.php` lee `APP_ENV`; `config/session.php` detecta HTTPS también mediante `HTTP_X_FORWARDED_PROTO` (proxy inverso de Render).
