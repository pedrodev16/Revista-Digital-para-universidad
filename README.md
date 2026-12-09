# Revista universitaria

Este repositorio conserva el sistema PHP original y contiene una nueva aplicación Laravel 12 en `laravel/`. La nueva versión usa identidad institucional configurable y ofrece portada de noticias, búsqueda y filtros, panel administrativo, editor con borradores/publicación/archivo, categorías, sedes, programas, agenda de eventos, formulario de contacto y bandeja de mensajes. Laravel 12 funciona con PHP 8.2 o superior.

## Requisitos

- PHP 8.2+ con extensiones PDO MySQL o SQLite, fileinfo, mbstring y OpenSSL.
- Composer 2.
- MySQL/MariaDB en producción. SQLite queda configurado para desarrollo local.

## Instalación local

Desde PowerShell:

```powershell
cd laravel
Copy-Item .env.example .env
composer install
php artisan key:generate
New-Item -ItemType File -Force database/database.sqlite
php artisan migrate
```

Edita `laravel/.env` y define `INSTITUTION_NAME`, `INSTITUTION_SHORT`, `INSTITUTION_DESCRIPTION`, `INSTITUTION_ADDRESS`, `INSTITUTION_HISTORY`, `INSTITUTION_MISSION`, `INSTITUTION_VISION`, y las credenciales administrativas `ADMIN_NAME`, `ADMIN_EMAIL`, `ADMIN_PASSWORD` (mínimo 12 caracteres). Luego:

```powershell
php artisan db:seed
php artisan storage:link
php artisan serve
```

Abre `http://127.0.0.1:8000`. El acceso editorial está en `/acceso`. Para enviar los formularios de contacto a una dirección, configura `CONTACT_TO` y el transporte `MAIL_*` del proveedor de correo. Aunque el correo no esté configurado, los mensajes quedan guardados para que el equipo los revise en Administración → Mensajes.

## Migrar contenido desde el PHP original

1. Exporta una copia de respaldo de la base antigua e importa `infosucre_db.sql` en una instancia de MySQL/MariaDB accesible.
2. Configura en `laravel/.env` la base nueva con `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD`.
3. Configura `LEGACY_DB_HOST`, `LEGACY_DB_PORT`, `LEGACY_DB_DATABASE`, `LEGACY_DB_USERNAME` y `LEGACY_DB_PASSWORD` para la base origen. Configura primero la cuenta administrativa y corre `php artisan db:seed`.
4. Ejecuta `php artisan migrate` y `php artisan storage:link`.
5. Ejecuta `php artisan revista:import-legacy`. El importador traslada noticias, estado, fecha, categorías, aldeas/sedes, PNF/programas e imágenes locales. Si los archivos antiguos están en otra ruta, indica `php artisan revista:import-legacy --images="C:\ruta\al\sitio\public\img"`.
6. Revisa algunas noticias e imágenes en la web nueva. El contenido HTML antiguo se muestra escapado por seguridad; enlaces a imágenes hospedadas en terceros deben comprobarse y, si se desea, reemplazarse por imágenes cargadas localmente.

El importador requiere que las dos conexiones sean accesibles al mismo tiempo. Mantén el sitio anterior y su respaldo disponibles hasta revisar el contenido importado. Las tablas de Laravel tienen nombres nuevos, así que la base de destino debe estar vacía o ser una base dedicada a la aplicación migrada.

## Despliegue

Apunta el document root del servidor a `laravel/public`, define todas las variables del `.env` en el entorno de producción, usa `APP_ENV=production` y `APP_DEBUG=false`, configura HTTPS, correo, base de datos y permisos de escritura para `storage/` y `bootstrap/cache/`. No publiques `.env` ni la carpeta `vendor/` como raíz web.

## Seguridad pendiente del sistema legado

La aplicación PHP antigua contiene credenciales de acceso y base de datos incrustadas en su archivo de configuración. Rótalas en el proveedor de base de datos y reemplázalas por variables de entorno antes de volver a publicar ese sistema. La nueva aplicación no reutiliza esas credenciales y no las incluye en su configuración.
