# TestLaravel — Proyecto de ejemplo (Laravel 12)

Este repositorio contiene una pequeña aplicación Laravel (v12) creada como ejemplo para manejar tareas simples (modelo `Tareas`) y demostrar rutas API. Este README documenta paso a paso los componentes desarrollados, cómo ejecutar el proyecto y cómo extenderlo.

## Resumen rápido

- Framework: Laravel 12.
- DB: Eloquent ORM con una migración para la tabla `tareas`.
- Modelo: `App\\Models\\Tareas`.
- Controlador: `App\\Http\\Controllers\\TareasController` (CRUD básico implementado).
- Rutas: `routes/api.php` contiene la ruta API raíz; nota sobre el prefijo `/api` en Laravel.

---

## Requisitos

- PHP (compatible con la versión requerida por Laravel 12 en tu entorno).
- Composer.
- Un servidor web o usar `php artisan serve`.
- Base de datos soportada por Laravel (MySQL recomendado para XAMPP).

En Windows PowerShell, los comandos que usarás se ven así:

```powershell
# Instalar dependencias
composer install

# Crear archivo .env (si no existe) y generar clave de aplicación
copy .env.example .env; php artisan key:generate

# Ejecutar migraciones
php artisan migrate

# Ejecutar servidor de desarrollo
php artisan serve
```

---

## Estructura relevante del proyecto

- `app/Models/Tareas.php` — Modelo Eloquent para la entidad `tareas`.
- `app/Http/Controllers/TareasController.php` — Controlador con métodos para manejar operaciones CRUD (getData, store, update, show, destroy).
- `database/migrations/2025_10_01_030016_create_tareas_table.php` — Migración que crea la tabla `tareas` con columnas `Tittle`, `Description`, `State` y timestamps.
- `routes/api.php` — Archivo de rutas para la API (prefijo `/api` automático en Laravel 12).
- `bootstrap/app.php` — Archivo bootstrap que fue actualizado para cargar `routes/api.php` con `withRouting(...)`.

---

## Componentes desarrollados (detalle)

1) Modelo: `App\\Models\\Tareas`

- Archivo: `app/Models/Tareas.php`.
- Campos rellenables (`$fillable`): `Tittle`, `Description`, `State`.
- Observaciones: Los nombres de columna respetan mayúsculas según la migración (ej: `Tittle`). Puedes renombrarlos a convenciones snake_case (`title`, `description`, `state`) para mayor compatibilidad con prácticas comunes.

2) Migración: `create_tareas_table`

- Archivo: `database/migrations/2025_10_01_030016_create_tareas_table.php`.
- Crea la tabla `tareas` con columnas:
	- `id` (PK auto-incremental)
	- `Tittle` (string)
	- `Description` (text, nullable)
	- `State` (boolean, por defecto `false`)
	- `created_at` y `updated_at`

3) Controlador: `App\\Http\\Controllers\\TareasController`

- Archivo: `app/Http/Controllers/TareasController.php`.
- Métodos implementados:
	- `getData()` — devuelve todas las tareas (GET).
	- `store(Request $request)` — crea una nueva tarea con los datos recibidos (POST).
	- `update(Request $request, $id)` — actualiza la tarea especificada (PUT/PATCH).
	- `show($id)` — (está definido pero no retorna actualmente; ver nota abajo).
	- `destroy($id)` — elimina la tarea (DELETE).

- Notas sobre el controlador:
	- `show()` actualmente busca la tarea y, si no existe, devuelve 404. Sin embargo, falta la respuesta JSON cuando la tarea existe; conviene agregar `return response()->json($tareas);` dentro de `show()`.

4) Rutas API

- Archivo: `routes/api.php`.
- Observación importante: en Laravel, todas las rutas definidas en `routes/api.php` se exponen automáticamente con el prefijo `/api`. Por ejemplo, si defines `Route::get('/', ...)` en `api.php`, la URL pública será `/api`.

- Estado actual en este proyecto:
	- Se añadió `Route::get('/', ...)` que devuelve un JSON de prueba: { "message": "API funcionando correctamente" }.
	- Nota: a pesar de que el controlador `TareasController` existe, actualmente no hay rutas registradas que apunten a sus métodos. Si quieres exponer el CRUD por API, añade rutas como las de ejemplo abajo.

Ejemplo para registrar rutas CRUD de `TareasController` en `routes/api.php`:

```php
use App\\Http\\Controllers\\TareasController;

Route::get('/tareas', [TareasController::class, 'getData']);
Route::post('/tareas', [TareasController::class, 'store']);
Route::get('/tareas/{id}', [TareasController::class, 'show']);
Route::put('/tareas/{id}', [TareasController::class, 'update']);
Route::delete('/tareas/{id}', [TareasController::class, 'destroy']);
```

Con las rutas anteriores, las URLs públicas serían:

- GET  /api/tareas       — listar tareas
- POST /api/tareas       — crear tarea
- GET  /api/tareas/{id}  — obtener tarea por id
- PUT  /api/tareas/{id}  — actualizar tarea
- DELETE /api/tareas/{id}— eliminar tarea

---

## Cambios realizados para solucionar 404 en `/api`

Descripción del problema:

- Inicialmente, `routes/api.php` no se estaba cargando desde `bootstrap/app.php`, por lo que las rutas definidas en `api.php` no existían y al navegar a `/api` el servidor devolvía 404.

Acción tomada en el proyecto:

- Se editó `bootstrap/app.php` para incluir `api: __DIR__.'/../routes/api.php'` dentro de la llamada `withRouting(...)`. Esto garantiza que Laravel cargue las rutas definidas en `routes/api.php`.
- También se ajustó la ruta de prueba en `routes/api.php` a `Route::get('/', ...)` (en lugar de `Route::get('/api', ...)`) porque el prefijo `/api` se añade automáticamente.

Si sigues viendo 404 después de estos cambios:

1. Reinicia el servidor de desarrollo: `php artisan serve` (detén el anterior y vuelve a ejecutar).
2. Asegúrate de limpiar la caché de rutas si procede: `php artisan route:clear`.
3. En entornos con despliegue en Apache/Nginx, asegúrate de que la configuración de host apunte al directorio `public/`.

---

## Pasos recomendados y mejoras pendientes

- Arreglar `show()` en `TareasController` para devolver la tarea encontrada.
- Registrar las rutas CRUD en `routes/api.php` (ve ejemplo arriba).
- Normalizar nombres de columnas/atributos a snake_case (`title`, `description`, `state`) para seguir convención Laravel y evitar problemas con Eloquent y serialización.
- Añadir validación en `store()` y `update()` (usar `Request` con reglas o `FormRequest`). Actualmente el controlador toma `$request->all()` sin validar.
- Añadir pruebas unitarias/feature para las rutas API (`tests/Feature`).

---

## Comprobación rápida (smoke test)

1. Ejecuta migraciones: `php artisan migrate`.
2. Inicia el servidor: `php artisan serve`.
3. Abre en tu navegador o usa curl/Postman: `http://127.0.0.1:8000/api` — deberías ver:

```json
{ "message": "API funcionando correctamente" }
```

Si agregas las rutas CRUD sugeridas, prueba:

```powershell
# listar tareas (devolverá [] si no hay datos)
curl http://127.0.0.1:8000/api/tareas

# crear tarea (ejemplo JSON)
curl -Method POST -Body (@{Tittle='Mi tarea'; Description='Descripción'; State=0} | ConvertTo-Json) -ContentType 'application/json' http://127.0.0.1:8000/api/tareas
```

---

## Contacto / notas finales

Si quieres, puedo:

- Añadir las rutas CRUD de `TareasController` ahora.
- Corregir `show()` y agregar validación en `store()`/`update()`.
- Normalizar nombres de columnas y actualizar migración/modelo.

Indícame cuál de esas mejoras quieres que aplique y lo hago.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
