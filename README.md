# API Estudiantes

API REST sencilla construida con Laravel para gestionar estudiantes (create, read, update, delete).

**Propósito:** servir como ejemplo didáctico y punto de partida para una API básica de recursos (`students`).

**Stack:** PHP, Laravel, Eloquent ORM, SQLite/MySQL (configurable), Laravel Sanctum (opcional para auth).

**Estado:** funcional — incluye migración, seeder y un controlador API (`StudentApiController`) con validación básica.

**Ubicación del código relevante:**
- `routes/api.php` — define `Route::apiResource('students', StudentApiController::class)`.
- `app/Http/Controllers/Api/StudentApiController.php` — controlador con acciones REST.
- `app/Models/Student.php` — modelo Eloquent (`name`, `email`, `age`).
- `database/migrations/*create_students_table.php` — esquema de la tabla `students`.
- `database/seeders/StudentsTableSeeder.php` — datos de ejemplo.

## Requisitos
- PHP 8+ (según la versión de la instalación de Laravel en este repositorio)
- Composer
- Node.js + npm (si desea compilar assets con Vite)
- Base de datos: SQLite (rápida en local) o MySQL/Postgres — configurar en `.env`

## Instalación rápida (Windows — PowerShell)
Ejecute en la raíz del proyecto:

```powershell
composer install
Copy-Item -Path .env.example -Destination .env
php artisan key:generate
```

Instale dependencias de frontend (opcional):

```powershell
npm install; npm run dev
```

## Configurar la base de datos
1. Abra `.env` y ajuste `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
2. Para SQLite (rápido en local):

```powershell
# crear archivo sqlite vacío
New-Item -Path database\database.sqlite -ItemType File
# en .env cambiar DB_CONNECTION=sqlite y DB_DATABASE=database\database.sqlite
```

## Migraciones y seeders
Para crear las tablas y poblar con datos de ejemplo:

```powershell
php artisan migrate --seed
```

Esto ejecuta la migración `create_students_table` y el seeder `StudentsTableSeeder` incluido.

## Ejecutar servidor (desarrollo)

```powershell
php artisan serve
# Por defecto: http://127.0.0.1:8000
```

## Endpoints API
La API expone un recurso REST para `students` usando `Route::apiResource`:

- GET `/api/students` : lista todos los estudiantes. Opcionales query params para ordenar:
	- `order`: `id`, `name`, `email`, `age`, `created_at` (por defecto `id`)
	- `direction`: `asc` o `desc` (por defecto `asc`)

- POST `/api/students` : crea un estudiante.
	- Body JSON: `{ "name": "...", "email": "...", "age": 21 }`.

- GET `/api/students/{id}` : obtiene un estudiante.
- PUT/PATCH `/api/students/{id}` : actualiza un estudiante.
- DELETE `/api/students/{id}` : elimina un estudiante.

Ejemplos con `curl` (suponiendo servidor en `http://127.0.0.1:8000`):

```bash
# Listar estudiantes
curl -X GET "http://127.0.0.1:8000/api/students"

# Crear estudiante
curl -X POST "http://127.0.0.1:8000/api/students" -H "Content-Type: application/json" -d '{"name":"Ana Pérez","email":"ana.perez@example.com","age":20}'

# Actualizar estudiante
curl -X PUT "http://127.0.0.1:8000/api/students/1" -H "Content-Type: application/json" -d '{"name":"Ana P.","email":"ana.perez@example.com","age":21}'

# Eliminar estudiante
curl -X DELETE "http://127.0.0.1:8000/api/students/1"
```

Respuesta y validación
- El controlador valida `name` (required), `email` (required, único) y `age` (integer, opcional).
- Al crear devuelve `201 Created` con el recurso; al eliminar devuelve `204 No Content`.

## Autenticación
Actualmente las rutas de `students` no están protegidas por middleware en `routes/api.php`. Existe una ruta `/user` que utiliza `auth:sanctum` si configura autenticación con Sanctum.

## Estructura rápida del proyecto
- `app/Models/Student.php` — modelo con `fillable: name, email, age`.
- `app/Http/Controllers/Api/StudentApiController.php` — index/store/show/update/destroy con validación.
- `routes/api.php` — registro del resource API.
- `database/migrations/2025_12_08_223000_create_students_table.php` — esquema `students`.
- `database/seeders/StudentsTableSeeder.php` — inserta 10 estudiantes de ejemplo.

## Resolución de problemas comunes
- Error de conexión a BD: revisar `.env` y ejecutar `php artisan migrate` para ver errores.
- Permisos en SQLite: asegúrese de que `database\database.sqlite` tenga permisos de escritura.
- Email duplicado al crear: el campo `email` es único; use otro correo o actualice el registro existente.

## ¿Qué puedo hacer ahora?
- Ejecutar migraciones y probar endpoints con `curl` o Postman.
- Proteger las rutas con `sanctum` si quiere autenticación.
- Ampliar validaciones y paginación en `index()` según necesite.

---

Si quieres que además cree ejemplos de pruebas (`Feature` tests) para los endpoints o que proteja las rutas con autenticación, dime y lo hago.
