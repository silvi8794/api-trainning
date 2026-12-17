```md
# GymSystem / API Trainning

Aplicación de gestión para un gimnasio, construida con Laravel 10.  
Incluye un panel web para administración diaria y una API REST para integraciones.

## Funcionalidades

- **Dashboard**: resumen de socios activos, pagos del mes y asistencias del día.
- **Socios**: alta y listado de alumnos (DNI, nombre, email, fecha de nacimiento, estado).
- **Pagos**: registro y listado de cuotas (monto, vencimiento, fecha de pago, método, estado).
- **Asistencias**: check-in por DNI desde el panel, con validaciones de negocio (por ejemplo, control de cuota al día).
- **Autenticación**:
  - Panel web: login por sesión (`guard web`).
  - API: autenticación con token Bearer usando Laravel Passport (`guard api`).
- **Roles y permisos**: `admin` y `coach` (Spatie Permission).
- **Auditoría**: registro de actividad en modelos con Spatie Activitylog.
- **Logs**: visor web con Log Viewer.

## Stack

- **Backend**: PHP 8.2, Laravel 10
- **Base de datos**: MySQL 5.7
- **Auth API**: Laravel Passport
- **Roles/permisos**: spatie/laravel-permission
- **Activity log**: spatie/laravel-activitylog
- **Docs API**: darkaonline/l5-swagger
- **Frontend**: Blade + Tailwind CSS + Vite
- **Infra local**: Docker Compose (app PHP-FPM, Nginx, MySQL, phpMyAdmin, Redis)

## Requisitos

- Docker Desktop
- Node.js y npm (para compilar assets frontend)

> El código PHP corre dentro de Docker. Node/npm se usa para generar el build de Vite.

## Levantar el proyecto con Docker

1. Clonar el repositorio y entrar a la carpeta del proyecto.

2. Crear el archivo de entorno (si no existe):

   ```powershell
   copy .env.example .env
   ```

3. Revisar variables importantes en `.env`:

   ```env
   APP_URL=http://localhost:8000

   DB_CONNECTION=mysql
   DB_HOST=mysql
   DB_PORT=3306
   DB_DATABASE=api-trainning
   DB_USERNAME=laravel
   DB_PASSWORD=secret

   REDIS_HOST=redis

   TOKEN_NAME="Gym API Token"
   ```

4. Levantar contenedores:

   ```powershell
   docker compose up -d --build
   ```

5. Instalar dependencias PHP (si `vendor/` no existe):

   ```powershell
   docker compose run --rm -u root app composer install
   ```

6. Generar key, migrar y cargar datos demo:

   ```powershell
   docker compose exec app php artisan key:generate
   docker compose exec app php artisan migrate --seed
   ```

7. Instalar Passport (necesario para tokens de la API):

   ```powershell
   docker compose exec app php artisan passport:install
   ```

8. Compilar assets frontend:

   ```powershell
   npm install
   npm run build
   ```

9. Limpiar cache (opcional, recomendado después de cambios de config):

   ```powershell
   docker compose exec app php artisan optimize:clear
   ```

## URLs útiles

- Panel web: http://localhost:8000
- Login web: http://localhost:8000/login
- phpMyAdmin: http://localhost:8081
- Log Viewer: http://localhost:8000/log-viewer

## Usuarios demo (seeders)

| Rol   | Email           | Contraseña |
|-------|-----------------|------------|
| Admin | admin@admin.com | admin123   |
| Coach | coach@gym.com   | coach123   |

## API (resumen)

Base URL: `http://localhost:8000/api`

### Auth

- `POST /api/auth/login` — login y emisión de token
- `POST /api/auth/register` — registrar usuario (requiere token + rol `admin`)

### Recursos protegidos (`auth:api` + rol `admin|coach`)

- `GET /api/students` — listar socios
- `POST /api/students` — crear socio
- `GET /api/students/{id}` — ver socio
- `PUT/PATCH /api/students/{id}` — actualizar socio
- `DELETE /api/students/{id}` — eliminar socio
- `GET /api/payments` — listar pagos
- `POST /api/payments` — registrar pago
- `GET /api/payments/debtors` — listar deudores
- `GET /api/payments/{id}` — ver pago
- `PUT/PATCH /api/payments/{id}` — actualizar pago
- `DELETE /api/payments/{id}` — eliminar pago
- `GET /api/attendances` — listar asistencias
- `POST /api/attendances` — registrar asistencia
- `GET /api/attendances/{id}` — ver asistencia

### Ejemplo de login

```powershell
$body = @{ email = "admin@admin.com"; password = "admin123" } | ConvertTo-Json

$response = Invoke-RestMethod `
  -Method Post `
  -Uri "http://localhost:8000/api/auth/login" `
  -ContentType "application/json" `
  -Headers @{ Accept = "application/json" } `
  -Body $body

$response.token
```

### Ejemplo de request autenticado

```powershell
Invoke-RestMethod `
  -Uri "http://localhost:8000/api/students" `
  -Headers @{
    Accept = "application/json"
    Authorization = "Bearer $($response.token)"
  }
```

## Tests

Ejecutar toda la suite:

```powershell
docker compose exec app php artisan test
```

Ejecutar solo tests de auth:

```powershell
docker compose exec app php artisan test --filter=Auth
```

## Comandos útiles

```powershell
# Levantar contenedores
docker compose up -d

# Ver estado
docker compose ps

# Rebuild de la imagen app (no borra la DB)
docker compose up -d --build app

# Instalar dependencias PHP
docker compose exec -u root app composer install

# Limpiar caches de Laravel
docker compose exec app php artisan optimize:clear

# Compilar frontend (producción/build)
npm run build

# Modo desarrollo frontend (requiere dejarlo corriendo)
npm run dev
```

## Notas

- No usar `docker compose down -v` si no querés borrar la base de datos (`-v` elimina volúmenes).
- El panel web usa sesión (`web` guard). La API usa Passport (`api` guard).
- Para que la API emita tokens, Passport debe estar instalado (`php artisan passport:install`) y las claves deben existir en `storage/`.
- Si se borró `vendor/` local, hay que reinstalar dependencias dentro del contenedor porque `./:/app` monta la carpeta del proyecto sobre `/app`.
- El check-in de asistencia se realiza por DNI y puede estar sujeto a reglas de negocio (por ejemplo, impedir el ingreso si el socio no tiene la cuota al día).
```