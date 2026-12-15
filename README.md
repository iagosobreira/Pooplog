# Proyecto Deposiciones

Aplicación web para registrar y analizar tus deposiciones: cuándo, de qué forma, de qué color y con qué urgencia. Cada usuario tiene su propio historial privado, con gráficas para ver la evolución en el tiempo.

## Funcionalidades

- **Registro de deposiciones**: día, hora, nivel de urgencia (1–4), forma, color y una descripción opcional.
- **Historial**: listado paginado con filtros por rango de fechas, forma, color y urgencia, y opción de borrar registros.
- **Exportación**: descarga del historial filtrado en un archivo HTML.
- **Resumen**: gráficas por días del mes, por meses del año y por color, con navegación a meses y años anteriores, y la forma más habitual.
- **Cuentas de usuario**: registro, inicio de sesión, verificación de email, recuperación de contraseña y ajustes de perfil, contraseña y apariencia.

La forma sigue los 7 tipos de la [escala de Bristol](https://es.wikipedia.org/wiki/Escala_de_heces_de_Bristol), de *Trozos duros* a *Líquida*.

## Tecnologías

- PHP 8.2+ y Laravel 12
- Livewire 4, Volt y Flux para la interfaz
- Tailwind CSS 4 y Vite
- Chart.js para las gráficas
- SQLite como base de datos por defecto
- Pest para los tests

## Instalación

### Con Docker (recomendado)

Solo necesitas Docker y Git. No hace falta instalar PHP, Composer, Node ni pnpm.

- **Linux:** [Docker Engine](https://docs.docker.com/engine/install/) con el plugin `docker compose`. Tu usuario tiene que estar en el grupo `docker`: ejecuta `sudo usermod -aG docker $USER` y vuelve a iniciar sesión.
- **Windows y Mac:** [Docker Desktop](https://www.docker.com/products/docker-desktop/). **Tiene que estar abierto** antes de lanzar `docker compose up`, con *Engine running* abajo a la izquierda. Si está cerrado, sale el error *unable to get image … the system cannot find the file specified*. Para no tener que abrirlo cada vez, activa *Settings → General → Start Docker Desktop when you sign in*. En Windows funciona sobre WSL 2: si te pide instalarlo o actualizarlo, ejecuta `wsl --install` o `wsl --update` en PowerShell como administrador.

```bash
git clone https://github.com/iagosobreira/Pooplog.git
cd Pooplog
docker compose up
```

La primera vez construye la imagen, instala las dependencias, crea el `.env` y la base de datos SQLite, y añade un usuario de prueba con unos meses de registros:

- **Email:** `usuario@example.com`
- **Contraseña:** `password`

La aplicación queda en <http://localhost:8000>. Arranca lo mismo que `composer run dev`: el servidor de Laravel, la cola de trabajos, el visor de logs (Pail) y Vite, con recarga automática al cambiar el código.

Comandos útiles:

```bash
docker compose run --rm app php artisan test       # cualquier comando de artisan
docker compose run --rm app composer require ...   # dependencias de PHP
docker compose run --rm vite pnpm add ...          # dependencias de JavaScript
docker compose down                                # parar
```

> Solo en Linux: los contenedores usan el UID y GID 1000 para que los archivos creados sean tuyos. Si tu usuario tiene otro (`id -u`), arranca con `UID=$(id -u) GID=$(id -g) docker compose up`.

### Sin Docker

#### Requisitos

- PHP 8.2 o superior, con las extensiones `pdo_sqlite`, `mbstring`, `xml` y `curl`
- [Composer](https://getcomposer.org/)
- [Node.js](https://nodejs.org/) 20 o superior y [pnpm](https://pnpm.io/)
- Git

#### Pasos

1. Clona el repositorio y entra en la carpeta:

   ```bash
   git clone https://github.com/iagosobreira/Pooplog.git
   cd Pooplog
   ```

2. Instala las dependencias de PHP y de JavaScript:

   ```bash
   composer install
   pnpm install
   ```

3. Crea el archivo de entorno y genera la clave de la aplicación:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   El `.env` no está en el repositorio porque es propio de cada máquina. Se crea a partir de `.env.example`.

4. Crea la base de datos SQLite y sus tablas:

   ```bash
   touch database/database.sqlite
   php artisan migrate
   ```

5. Compila los recursos del frontend:

   ```bash
   pnpm run build
   ```

6. Arranca la aplicación:

   ```bash
   composer run dev
   ```

   Abre <http://localhost:8000> y crea una cuenta desde *Register*.

> **Correos:** por defecto `MAIL_MAILER=log`, así que los correos de verificación y de recuperación de contraseña no se envían. Se escriben en `storage/logs/laravel.log`, y desde ahí puedes copiar el enlace de verificación.

## Uso en desarrollo

```bash
composer run dev
```

Arranca a la vez el servidor de Laravel, la cola de trabajos, el visor de logs (Pail) y Vite. La aplicación queda en <http://localhost:8000>.

Con Docker, el equivalente es `docker compose up` (ver [Con Docker](#con-docker-recomendado)).

## Tests

```bash
php artisan test
```

GitHub Actions ejecuta los tests y Pint (formato del código) en cada push.

## Base de datos

Además de las tablas internas de Laravel (sesiones, caché, colas y migraciones), la aplicación usa dos tablas:

| Tabla | Contenido |
|---|---|
| `users` | Cuentas de usuario |
| `deposiciones` | Registros de cada usuario, enlazados por `id_usuario` (se borran si se borra el usuario) |

## Estructura relevante

| Ruta | Contenido |
|---|---|
| `app/Models/Deposicion.php` | Modelo de las deposiciones |
| `app/Enums/` | Formas y colores disponibles, con sus etiquetas y colores |
| `resources/views/components/⚡*.blade.php` | Componentes Livewire: crear, ver y resumen |
| `routes/web.php` | Rutas de la aplicación |
| `tests/Feature/` | Tests de funcionalidad |