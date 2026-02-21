# API TEST CHECKLIST - Authentication & User Management

## Prerequisites

1. **Reset database and seed data:**
```bash
php artisan migrate:fresh --seed
```

2. **Start the Laravel development server:**
```bash
php artisan serve
```

The API will be available at: `http://127.0.0.1:8000`

---

## Sample User Credentials (from seeder)

| Email | Password | Role | Cargo |
|-------|----------|------|-------|
| maria.gonzalez@escuela.edu | password123 | Equipo Directivo | Jefe de Área |
| juan.perez@escuela.edu | password123 | Docente | - |
| ana.martinez@escuela.edu | password123 | Preceptor | - |

---

## Test 1: Login as Admin (Equipo Directivo)

```bash
curl -X POST http://127.0.0.1:8000/api/auth/login ^
  -H "Content-Type: application/json" ^
  -H "Accept: application/json" ^
  -d "{\"email\":\"maria.gonzalez@escuela.edu\",\"password\":\"password123\"}"
```

**Expected Response (200):**
```json
{
  "success": true,
  "message": "Inicio de sesión exitoso.",
  "data": {
    "token": "1|...",
    "user": {
      "id": 1,
      "first_name": "María",
      "last_name": "González",
      "email": "maria.gonzalez@escuela.edu",
      "dni": "12345678",
      "is_active": true,
      "role": {
        "id": 1,
        "slug": "equipo_directivo",
        "name": "Equipo Directivo"
      },
      "cargo_directivo": {
        "id": 3,
        "slug": "jefe_area",
        "name": "Jefe de Área"
      }
    }
  }
}
```

**⚠️ SAVE THE TOKEN** from the response for subsequent requests. Set it as an environment variable:
```bash
# PowerShell
$ADMIN_TOKEN = "1|..."

# CMD
set ADMIN_TOKEN=1|...
```

---

## Test 2: Get Current User Info (Me)

```bash
curl -X GET http://127.0.0.1:8000/api/auth/me ^
  -H "Content-Type: application/json" ^
  -H "Accept: application/json" ^
  -H "Authorization: Bearer %ADMIN_TOKEN%"
```

**Expected Response (200):**
```json
{
  "success": true,
  "message": "Usuario autenticado.",
  "data": {
    "id": 1,
    "first_name": "María",
    "last_name": "González",
    ...
  }
}
```

---

## Test 3: List All Users (Admin Only)

```bash
curl -X GET http://127.0.0.1:8000/api/users ^
  -H "Content-Type: application/json" ^
  -H "Accept: application/json" ^
  -H "Authorization: Bearer %ADMIN_TOKEN%"
```

**Expected Response (200):**
```json
{
  "success": true,
  "message": "Lista de usuarios obtenida exitosamente.",
  "data": [
    { "id": 1, "first_name": "María", ... },
    { "id": 2, "first_name": "Juan", ... },
    { "id": 3, "first_name": "Ana", ... }
  ]
}
```

---

## Test 4: Get Single User (Admin Only)

```bash
curl -X GET http://127.0.0.1:8000/api/users/2 ^
  -H "Content-Type: application/json" ^
  -H "Accept: application/json" ^
  -H "Authorization: Bearer %ADMIN_TOKEN%"
```

**Expected Response (200):**
```json
{
  "success": true,
  "message": "Usuario obtenido exitosamente.",
  "data": {
    "id": 2,
    "first_name": "Juan",
    "last_name": "Pérez",
    "email": "juan.perez@escuela.edu",
    "role": {
      "slug": "docente",
      "name": "Docente"
    },
    "cargo_directivo": null
  }
}
```

---

## Test 5: Create Equipo Directivo User WITH Cargo (Should Succeed)

First, get the role_id for equipo_directivo and cargo_directivo_id for director:
```bash
php artisan tinker
```
```php
$roleEquipoDirectivo = \App\Models\Role::where('slug', 'equipo_directivo')->first()->id;
$cargoDirector = \App\Models\CargoDirectivo::where('slug', 'director')->first()->id;
echo "role_id: " . $roleEquipoDirectivo . ", cargo_id: " . $cargoDirector;
exit
```

Then create the user:
```bash
curl -X POST http://127.0.0.1:8000/api/users ^
  -H "Content-Type: application/json" ^
  -H "Accept: application/json" ^
  -H "Authorization: Bearer %ADMIN_TOKEN%" ^
  -d "{\"first_name\":\"Carlos\",\"last_name\":\"Ramírez\",\"email\":\"carlos.ramirez@escuela.edu\",\"password\":\"password123\",\"dni\":\"45678901\",\"role_id\":1,\"cargo_directivo_id\":1,\"is_active\":true}"
```

**Expected Response (201):**
```json
{
  "success": true,
  "message": "Usuario creado exitosamente.",
  "data": {
    "id": 4,
    "first_name": "Carlos",
    "last_name": "Ramírez",
    "email": "carlos.ramirez@escuela.edu",
    "role": {
      "slug": "equipo_directivo",
      "name": "Equipo Directivo"
    },
    "cargo_directivo": {
      "slug": "director",
      "name": "Director"
    }
  }
}
```

---

## Test 6: Create Equipo Directivo User WITHOUT Cargo (Should FAIL)

```bash
curl -X POST http://127.0.0.1:8000/api/users ^
  -H "Content-Type: application/json" ^
  -H "Accept: application/json" ^
  -H "Authorization: Bearer %ADMIN_TOKEN%" ^
  -d "{\"first_name\":\"Invalid\",\"last_name\":\"User\",\"email\":\"invalid@escuela.edu\",\"password\":\"password123\",\"role_id\":1,\"cargo_directivo_id\":null,\"is_active\":true}"
```

**Expected Response (422):**
```json
{
  "message": "El campo cargo directivo es obligatorio para el equipo directivo.",
  "errors": {
    "cargo_directivo_id": [
      "El campo cargo directivo es obligatorio para el equipo directivo."
    ]
  }
}
```

---

## Test 7: Create Docente WITH Cargo (Should FAIL)

```bash
curl -X POST http://127.0.0.1:8000/api/users ^
  -H "Content-Type: application/json" ^
  -H "Accept: application/json" ^
  -H "Authorization: Bearer %ADMIN_TOKEN%" ^
  -d "{\"first_name\":\"Invalid\",\"last_name\":\"Docente\",\"email\":\"invalid.docente@escuela.edu\",\"password\":\"password123\",\"role_id\":2,\"cargo_directivo_id\":1,\"is_active\":true}"
```

**Expected Response (422):**
```json
{
  "message": "El campo cargo directivo debe estar vacío para roles que no sean equipo directivo.",
  "errors": {
    "cargo_directivo_id": [
      "El campo cargo directivo debe estar vacío para roles que no sean equipo directivo."
    ]
  }
}
```

---

## Test 8: Create Docente WITHOUT Cargo (Should Succeed)

```bash
curl -X POST http://127.0.0.1:8000/api/users ^
  -H "Content-Type: application/json" ^
  -H "Accept: application/json" ^
  -H "Authorization: Bearer %ADMIN_TOKEN%" ^
  -d "{\"first_name\":\"Pedro\",\"last_name\":\"Gómez\",\"email\":\"pedro.gomez@escuela.edu\",\"password\":\"password123\",\"dni\":\"56789012\",\"role_id\":2,\"is_active\":true}"
```

**Expected Response (201):**
```json
{
  "success": true,
  "message": "Usuario creado exitosamente.",
  "data": {
    "id": 5,
    "first_name": "Pedro",
    "last_name": "Gómez",
    "email": "pedro.gomez@escuela.edu",
    "role": {
      "slug": "docente",
      "name": "Docente"
    },
    "cargo_directivo": null
  }
}
```

---

## Test 9: Update User

```bash
curl -X PUT http://127.0.0.1:8000/api/users/2 ^
  -H "Content-Type: application/json" ^
  -H "Accept: application/json" ^
  -H "Authorization: Bearer %ADMIN_TOKEN%" ^
  -d "{\"first_name\":\"Juan Carlos\",\"last_name\":\"Pérez López\"}"
```

**Expected Response (200):**
```json
{
  "success": true,
  "message": "Usuario actualizado exitosamente.",
  "data": {
    "id": 2,
    "first_name": "Juan Carlos",
    "last_name": "Pérez López",
    ...
  }
}
```

---

## Test 10: Delete User

```bash
curl -X DELETE http://127.0.0.1:8000/api/users/5 ^
  -H "Content-Type: application/json" ^
  -H "Accept: application/json" ^
  -H "Authorization: Bearer %ADMIN_TOKEN%"
```

**Expected Response (200):**
```json
{
  "success": true,
  "message": "Usuario eliminado exitosamente.",
  "data": null
}
```

---

## Test 11: Login as Docente (Non-Admin)

```bash
curl -X POST http://127.0.0.1:8000/api/auth/login ^
  -H "Content-Type: application/json" ^
  -H "Accept: application/json" ^
  -d "{\"email\":\"juan.perez@escuela.edu\",\"password\":\"password123\"}"
```

**Save the token:**
```bash
# PowerShell
$DOCENTE_TOKEN = "2|..."

# CMD
set DOCENTE_TOKEN=2|...
```

---

## Test 12: Attempt to List Users as Docente (Should FAIL with 403)

```bash
curl -X GET http://127.0.0.1:8000/api/users ^
  -H "Content-Type: application/json" ^
  -H "Accept: application/json" ^
  -H "Authorization: Bearer %DOCENTE_TOKEN%"
```

**Expected Response (403):**
```json
{
  "success": false,
  "message": "Acceso denegado. Se requieren permisos de administrador.",
  "errors": {
    "authorization": [
      "No tienes permisos para realizar esta acción"
    ]
  }
}
```

---

## Test 13: Attempt to Create User as Docente (Should FAIL with 403)

```bash
curl -X POST http://127.0.0.1:8000/api/users ^
  -H "Content-Type: application/json" ^
  -H "Accept: application/json" ^
  -H "Authorization: Bearer %DOCENTE_TOKEN%" ^
  -d "{\"first_name\":\"Test\",\"last_name\":\"User\",\"email\":\"test@escuela.edu\",\"password\":\"password123\",\"role_id\":2,\"is_active\":true}"
```

**Expected Response (403):**
```json
{
  "success": false,
  "message": "Acceso denegado. Se requieren permisos de administrador.",
  "errors": {
    "authorization": [
      "No tienes permisos para realizar esta acción"
    ]
  }
}
```

---

## Test 14: Docente Can Access Their Own Info

```bash
curl -X GET http://127.0.0.1:8000/api/auth/me ^
  -H "Content-Type: application/json" ^
  -H "Accept: application/json" ^
  -H "Authorization: Bearer %DOCENTE_TOKEN%"
```

**Expected Response (200):**
```json
{
  "success": true,
  "message": "Usuario autenticado.",
  "data": {
    "id": 2,
    "first_name": "Juan Carlos",
    "last_name": "Pérez López",
    "email": "juan.perez@escuela.edu",
    "role": {
      "slug": "docente",
      "name": "Docente"
    },
    "cargo_directivo": null
  }
}
```

---

## Test 15: Logout

```bash
curl -X POST http://127.0.0.1:8000/api/auth/logout ^
  -H "Content-Type: application/json" ^
  -H "Accept: application/json" ^
  -H "Authorization: Bearer %ADMIN_TOKEN%"
```

**Expected Response (200):**
```json
{
  "success": true,
  "message": "Sesión cerrada exitosamente.",
  "data": null
}
```

---

## Test 16: Attempt to Use Revoked Token (Should FAIL with 401)

```bash
curl -X GET http://127.0.0.1:8000/api/auth/me ^
  -H "Content-Type: application/json" ^
  -H "Accept: application/json" ^
  -H "Authorization: Bearer %ADMIN_TOKEN%"
```

**Expected Response (401):**
```json
{
  "message": "Unauthenticated."
}
```

---

## Test 17: Invalid Login Credentials

```bash
curl -X POST http://127.0.0.1:8000/api/auth/login ^
  -H "Content-Type: application/json" ^
  -H "Accept: application/json" ^
  -d "{\"email\":\"maria.gonzalez@escuela.edu\",\"password\":\"wrongpassword\"}"
```

**Expected Response (401):**
```json
{
  "success": false,
  "message": "Las credenciales proporcionadas son incorrectas.",
  "errors": {
    "email": [
      "Credenciales inválidas"
    ]
  }
}
```

---

## Test Summary Checklist

- ✅ Test 1: Admin login successful
- ✅ Test 2: Get current user info (me)
- ✅ Test 3: List all users (admin)
- ✅ Test 4: Get single user (admin)
- ✅ Test 5: Create equipo_directivo WITH cargo (success)
- ✅ Test 6: Create equipo_directivo WITHOUT cargo (validation fail)
- ✅ Test 7: Create docente WITH cargo (validation fail)
- ✅ Test 8: Create docente WITHOUT cargo (success)
- ✅ Test 9: Update user
- ✅ Test 10: Delete user
- ✅ Test 11: Docente login successful
- ✅ Test 12: Docente cannot list users (403)
- ✅ Test 13: Docente cannot create users (403)
- ✅ Test 14: Docente can access own info
- ✅ Test 15: Logout successful
- ✅ Test 16: Revoked token fails (401)
- ✅ Test 17: Invalid credentials fail (401)

---

## Available API Endpoints

### Public
- `POST /api/auth/login` - Login and get token

### Protected (auth:sanctum)
- `GET /api/auth/me` - Get current user info
- `POST /api/auth/logout` - Logout (revoke token)

### Admin Only (auth:sanctum + admin)
- `GET /api/users` - List all users
- `POST /api/users` - Create user
- `GET /api/users/{id}` - Get specific user
- `PUT /api/users/{id}` - Update user
- `DELETE /api/users/{id}` - Delete user

---

## Notes

- All API responses follow the format: `{ "success": bool, "message": string, "data": any, "errors"?: object }`
- All protected routes require `Authorization: Bearer {token}` header
- Admin routes additionally check that the user's role is `equipo_directivo`
- Validation enforces:
  - Equipo Directivo MUST have `cargo_directivo_id`
  - Docente/Preceptor MUST NOT have `cargo_directivo_id`
- Tokens are revoked on logout and cannot be reused
