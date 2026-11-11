# Proyecto Deposiciones

Aplicación web para registrar y analizar tus deposiciones: cuándo, de qué forma, de qué color y con qué urgencia. Cada usuario tiene su propio historial privado, con gráficas para ver la evolución en el tiempo.

## Funcionalidades

- **Registro de deposiciones**: día, hora, nivel de urgencia (1–4), forma, color y una descripción opcional.
- **Historial**: listado paginado con filtros por rango de fechas, forma, color y urgencia, y opción de borrar registros.
- **Exportación**: descarga del historial filtrado en un archivo HTML.
- **Resumen**: gráficas por días del mes, por meses del año y por color, con navegación a meses y años anteriores, y la forma más habitual.
- **Cuentas de usuario**: registro, inicio de sesión, verificación de email, recuperación de contraseña y ajustes de perfil, contraseña y apariencia.

La forma sigue los 7 tipos de la [escala de Bristol](https://es.wikipedia.org/wiki/Escala_de_heces_de_Bristol), de *Bolitas duras* a *Líquida*.

## Tecnologías

- PHP 8.2+ y Laravel 12
- Livewire 4, Volt y Flux para la interfaz
- Tailwind CSS 4 y Vite
- Chart.js para las gráficas
- SQLite como base de datos por defecto
- Pest para los tests

## Instalación

Requisitos: PHP 8.2 o superior, Composer, Node.js y pnpm.

```bash
composer install
pnpm install

cp .env.example .env
php artisan key:generate

touch database/database.sqlite
php artisan migrate

pnpm run build
```

## Uso en desarrollo

```bash
composer run dev
```

Arranca a la vez el servidor de Laravel, la cola de trabajos, el visor de logs (Pail) y Vite. La aplicación queda en <http://localhost:8000>.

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
