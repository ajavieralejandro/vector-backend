# Configuración para Migración MVP - VECTOR Backend Laravel

## Cambios Realizados

### 1. Controllers Creados
- `CursoController.php` - Endpoints stub para cursos
- `AsistenciaController.php` - Endpoints stub para asistencia

### 2. Rutas Configuradas
- `POST /api/login` - Login (público)
- `GET /api/auth/me` - Usuario autenticado (protegido)
- `POST /api/auth/logout` - Logout (protegido)
- `GET /api/cursos` - Listar cursos (stub, protegido)
- `GET /api/cursos/{cursoId}/alumnos` - Alumnos de curso (stub, protegido)
- `POST /api/asistencia/clase` - Guardar asistencia (stub, protegido)
- `GET /api/asistencia?cursoId=...&fecha=...` - Obtener asistencia (stub, protegido)

### 3. CORS Configurado
- Archivo `config/cors.php` creado
- Middleware HandleCors agregado en `bootstrap/app.php`
- Orígenes permitidos: `http://localhost:5173`, `http://127.0.0.1:5173`
- Headers permitidos: `Authorization`, `Content-Type`, `Accept`, `X-Requested-With`

## Instrucciones de Instalación

### 1. Instalar Dependencias
```bash
cd vector-backend
composer install
```

### 2. Configurar .env
Si no existe `.env`, copiar desde `.env.example`:
```bash
copy .env.example .env
```

O crear manualmente con estas variables mínimas:
```env
APP_NAME="VECTOR Backend"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite

SANCTUM_STATEFUL_DOMAINS=localhost:5173,127.0.0.1:5173
SESSION_DOMAIN=localhost
```

### 3. Generar Key
```bash
php artisan key:generate
```

### 4. Crear Base de Datos SQLite (si no existe)
```bash
# En Windows PowerShell
New-Item -ItemType File -Path database\database.sqlite -Force
```

### 5. Ejecutar Migraciones
```bash
php artisan migrate
```

### 6. Crear Usuario de Prueba (opcional)
```bash
php artisan tinker
```
Luego en tinker:
```php
$user = \App\Models\User::create([
    'name' => 'Admin',
    'email' => 'admin@test.com',
    'password' => \Illuminate\Support\Facades\Hash::make('password'),
    'is_active' => true,
]);
$user->role()->associate(\App\Models\Role::firstOrCreate(['name' => 'DOCENTE']));
$user->save();
```

### 7. Iniciar Servidor
```bash
php artisan serve
```
El servidor estará en `http://localhost:8000`

## Pruebas con PowerShell

### 1. Login
```powershell
$body = @{
    email = "admin@test.com"
    password = "password"
} | ConvertTo-Json

$response = Invoke-RestMethod -Uri "http://localhost:8000/api/login" `
    -Method POST `
    -ContentType "application/json" `
    -Body $body

$token = $response.data.token
Write-Host "Token: $token"
```

### 2. Obtener Usuario Autenticado
```powershell
$headers = @{
    "Authorization" = "Bearer $token"
    "Accept" = "application/json"
}

$me = Invoke-RestMethod -Uri "http://localhost:8000/api/auth/me" `
    -Method GET `
    -Headers $headers

$me | ConvertTo-Json -Depth 5
```

### 3. Logout
```powershell
Invoke-RestMethod -Uri "http://localhost:8000/api/auth/logout" `
    -Method POST `
    -Headers $headers
```

### 4. Endpoints Stub (requieren autenticación)
```powershell
# Cursos
Invoke-RestMethod -Uri "http://localhost:8000/api/cursos" `
    -Method GET `
    -Headers $headers | ConvertTo-Json -Depth 5

# Alumnos de curso
Invoke-RestMethod -Uri "http://localhost:8000/api/cursos/5-2/alumnos" `
    -Method GET `
    -Headers $headers | ConvertTo-Json -Depth 5

# Asistencia
Invoke-RestMethod -Uri "http://localhost:8000/api/asistencia?cursoId=5-2&fecha=2025-01-15" `
    -Method GET `
    -Headers $headers | ConvertTo-Json -Depth 5
```

## Verificar CORS

Desde el navegador (consola JavaScript en `http://localhost:5173`):
```javascript
fetch('http://localhost:8000/api/login', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
  },
  body: JSON.stringify({
    email: 'admin@test.com',
    password: 'password'
  })
})
.then(r => r.json())
.then(console.log)
.catch(console.error);
```

Si no hay errores de CORS, verás la respuesta JSON con el token.

## Notas

- Los endpoints stub devuelven `501 Not Implemented` con estructura JSON estándar
- Todos los endpoints protegidos requieren token Bearer en header `Authorization`
- El frontend debe configurar la base URL del API en su código (ej: `http://localhost:8000/api`)
