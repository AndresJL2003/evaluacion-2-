# Taller Automotriz - Sistema de Autenticación Manual y Módulo Servicios

Proyecto desarrollado para el Segundo Examen Parcial (Parte Práctica) de Programación Web II.

## Descripción

Sistema de autenticación manual (sin Breeze/Jetstream/make:auth) con un módulo de Servicios
para un taller automotriz. Cada servicio registrado queda asociado automáticamente al usuario
autenticado que lo creó.

## Requisitos

- PHP 8.3+
- MySQL
- Composer

## Instalación

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Configurar en `.env` los datos de conexión a MySQL:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=evaluacion
DB_USERNAME=root
DB_PASSWORD=
```

Ejecutar migraciones y seeders (crea dos usuarios de prueba con contraseña hasheada):

```bash
php artisan migrate --seed
php artisan serve
```

## Usuarios de prueba

| Email | Password |
|---|---|
| juan@taller.com | password123 |
| maria@taller.com | password123 |

Las contraseñas se almacenan usando `Hash::make()` (bcrypt).

## Estructura del módulo Servicios

- **Modelo**: `app/Models/Servicio.php` (relación `belongsTo(User::class)`)
- **Migración**: `database/migrations/*_create_servicios_table.php`
- **Controlador**: `app/Http/Controllers/ServicioController.php`
- **Rutas**: protegidas con middleware `auth` en `routes/web.php`
- **Vistas**: `resources/views/servicios/index.blade.php` y `create.blade.php`

El campo `user_id` se asigna automáticamente en el controlador con `auth()->id()` y nunca
se solicita ni se acepta desde el formulario.

## Autenticación

- `AuthController::login()` usa `Auth::attempt()`, regenera la sesión con
  `$request->session()->regenerate()` y redirige al módulo Servicios.
- `AuthController::logout()` invalida la sesión y regenera el token CSRF antes de volver al Login.
- Middleware `guest` protege las rutas de login (no accesibles si ya se está autenticado).
- Middleware `auth` protege las rutas de Servicios y logout (no accesibles sin autenticación).
- La ruta raíz `/` redirige a `/login`, que es la primera pantalla del sistema.

## Pruebas de funcionamiento realizadas

Todas las pruebas se ejecutaron manualmente contra el servidor local (`php artisan serve`)
con `curl`, verificando cookies de sesión, tokens CSRF y respuestas HTTP.

| Prueba | Resultado |
|---|---|
| Acceder a `http://127.0.0.1:8000/` muestra el Login (no welcome.blade.php) | ✅ Redirige (302) a `/login` |
| Existen al menos dos usuarios en la base de datos | ✅ `juan@taller.com` y `maria@taller.com` creados por el seeder con contraseña hasheada |
| Ambos usuarios pueden iniciar sesión | ✅ `Auth::attempt()` exitoso para ambos, redirigidos a `/servicios` |
| Login con credenciales incorrectas muestra mensaje de error | ✅ Mensaje "Las credenciales no coinciden con nuestros registros." mostrado en la vista |
| Cada usuario registra servicios | ✅ Juan registró "Cambio de aceite", Maria registró "Frenos" |
| Los servicios se almacenan en MySQL | ✅ Verificado con `Servicio::with('user')->latest()->get()` contra la tabla `servicios` en MySQL |
| La tabla muestra el usuario que registró cada servicio | ✅ Columna "Registrado por" muestra `Juan Perez` y `Maria Lopez` correctamente junto a su servicio |
| Logout funciona correctamente | ✅ Sesión invalidada, token regenerado, redirección a `/login` (302) |
| No es posible acceder a Servicios sin autenticación | ✅ Tras logout, `GET /servicios` redirige (302) a `/login` |

### Detalle de pruebas por consola

```
GET  /                -> 302 Found -> Location: /login
GET  /login           -> 200 OK
POST /login (juan)    -> 302 Found -> Location: /servicios
POST /servicios       -> 302 Found (servicio creado con user_id de Juan)
GET  /servicios       -> muestra "Cambio de aceite | Bs 150.50 | pendiente | Juan Perez"

POST /login (maria)   -> 302 Found -> Location: /servicios
POST /servicios       -> 302 Found (servicio creado con user_id de Maria)
GET  /servicios       -> muestra también "Frenos | Bs 300.00 | en_proceso | Maria Lopez"

POST /login (password incorrecto) -> 302 Found -> vuelve a /login con mensaje de error

POST /logout          -> 302 Found -> Location: /login
GET  /servicios (sin sesión) -> 302 Found -> Location: /login
```

## Restricciones respetadas

- No se utilizó Breeze, Jetstream ni `make:auth`.
- No se usaron datos simulados: todos los servicios se guardan realmente en MySQL.
- Las contraseñas se almacenan hasheadas, nunca en texto plano.
- El `user_id` nunca se solicita ni se acepta desde el formulario; se asigna con `auth()->id()`.
- El módulo Servicios no es accesible sin autenticación.
