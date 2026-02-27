# School System API - Manual Test Checklist

## Prerequisites
1. Run migrations: `php artisan migrate`
2. Start server: `php artisan serve`
3. Base URL: `http://localhost:8000/api/v1`

---

## ESCUELAS API

### 1. CREATE Escuela (POST /api/v1/escuelas)

```bash
curl -X POST http://localhost:8000/api/v1/escuelas \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "clave": "ESC001",
    "denominacion": "Escuela Primaria N°1",
    "distrito": "Centro",
    "direccion": "Av. Principal 123",
    "email": "escuela1@example.com",
    "telefono": "555-0001"
  }'
```

**Expected Response (201):**
```json
{
  "data": {
    "id": 1,
    "clave": "ESC001",
    "denominacion": "Escuela Primaria N°1",
    "distrito": "Centro",
    "direccion": "Av. Principal 123",
    "email": "escuela1@example.com",
    "telefono": "555-0001",
    "created_at": "2026-02-27T10:00:00.000000Z",
    "updated_at": "2026-02-27T10:00:00.000000Z"
  },
  "message": "Escuela creada exitosamente."
}
```

### 2. LIST Escuelas (GET /api/v1/escuelas)

**Basic list:**
```bash
curl -X GET "http://localhost:8000/api/v1/escuelas" \
  -H "Accept: application/json"
```

**With pagination:**
```bash
curl -X GET "http://localhost:8000/api/v1/escuelas?per_page=10&page=1" \
  -H "Accept: application/json"
```

**With search:**
```bash
curl -X GET "http://localhost:8000/api/v1/escuelas?search=Primaria" \
  -H "Accept: application/json"
```

**With specific filters:**
```bash
curl -X GET "http://localhost:8000/api/v1/escuelas?clave=ESC001&distrito=Centro" \
  -H "Accept: application/json"
```

**With sorting:**
```bash
curl -X GET "http://localhost:8000/api/v1/escuelas?sort=denominacion&direction=asc" \
  -H "Accept: application/json"
```

**Expected Response (200):**
```json
{
  "data": [
    {
      "id": 1,
      "clave": "ESC001",
      "denominacion": "Escuela Primaria N°1",
      "distrito": "Centro",
      "direccion": "Av. Principal 123",
      "email": "escuela1@example.com",
      "telefono": "555-0001",
      "created_at": "2026-02-27T10:00:00.000000Z",
      "updated_at": "2026-02-27T10:00:00.000000Z"
    }
  ],
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 1,
    "per_page": 15,
    "to": 1,
    "total": 1
  }
}
```

### 3. SHOW Escuela (GET /api/v1/escuelas/{id})

```bash
curl -X GET http://localhost:8000/api/v1/escuelas/1 \
  -H "Accept: application/json"
```

**Expected Response (200):**
```json
{
  "data": {
    "id": 1,
    "clave": "ESC001",
    "denominacion": "Escuela Primaria N°1",
    "distrito": "Centro",
    "direccion": "Av. Principal 123",
    "email": "escuela1@example.com",
    "telefono": "555-0001",
    "created_at": "2026-02-27T10:00:00.000000Z",
    "updated_at": "2026-02-27T10:00:00.000000Z"
  }
}
```

### 4. UPDATE Escuela (PUT/PATCH /api/v1/escuelas/{id})

```bash
curl -X PUT http://localhost:8000/api/v1/escuelas/1 \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "denominacion": "Escuela Primaria N°1 - Actualizada",
    "telefono": "555-0002"
  }'
```

**Expected Response (200):**
```json
{
  "data": {
    "id": 1,
    "clave": "ESC001",
    "denominacion": "Escuela Primaria N°1 - Actualizada",
    "distrito": "Centro",
    "direccion": "Av. Principal 123",
    "email": "escuela1@example.com",
    "telefono": "555-0002",
    "created_at": "2026-02-27T10:00:00.000000Z",
    "updated_at": "2026-02-27T10:05:00.000000Z"
  },
  "message": "Escuela actualizada exitosamente."
}
```

### 5. DELETE Escuela (DELETE /api/v1/escuelas/{id})

```bash
curl -X DELETE http://localhost:8000/api/v1/escuelas/1 \
  -H "Accept: application/json"
```

**Expected Response (200):**
```json
{
  "message": "Escuela eliminada exitosamente."
}
```

---

## ALUMNOS API

### 1. CREATE Alumno (POST /api/v1/alumnos)

```bash
curl -X POST http://localhost:8000/api/v1/alumnos \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "clave": "ALU001",
    "dni": "12345678",
    "nombre_apellido": "Juan Pérez",
    "curso": "5to Grado",
    "email": "juan.perez@example.com",
    "telefono": "555-1001"
  }'
```

**Expected Response (201):**
```json
{
  "data": {
    "id": 1,
    "clave": "ALU001",
    "dni": "12345678",
    "nombre_apellido": "Juan Pérez",
    "curso": "5to Grado",
    "email": "juan.perez@example.com",
    "telefono": "555-1001",
    "created_at": "2026-02-27T10:10:00.000000Z",
    "updated_at": "2026-02-27T10:10:00.000000Z"
  },
  "message": "Alumno creado exitosamente."
}
```

### 2. LIST Alumnos (GET /api/v1/alumnos)

**Basic list:**
```bash
curl -X GET "http://localhost:8000/api/v1/alumnos" \
  -H "Accept: application/json"
```

**With search (dni, clave, or nombre):**
```bash
curl -X GET "http://localhost:8000/api/v1/alumnos?search=Juan" \
  -H "Accept: application/json"
```

**With specific filters:**
```bash
curl -X GET "http://localhost:8000/api/v1/alumnos?dni=12345678" \
  -H "Accept: application/json"
```

```bash
curl -X GET "http://localhost:8000/api/v1/alumnos?curso=5to%20Grado" \
  -H "Accept: application/json"
```

**With sorting:**
```bash
curl -X GET "http://localhost:8000/api/v1/alumnos?sort=nombre_apellido&direction=asc" \
  -H "Accept: application/json"
```

**Expected Response (200):**
```json
{
  "data": [
    {
      "id": 1,
      "clave": "ALU001",
      "dni": "12345678",
      "nombre_apellido": "Juan Pérez",
      "curso": "5to Grado",
      "email": "juan.perez@example.com",
      "telefono": "555-1001",
      "created_at": "2026-02-27T10:10:00.000000Z",
      "updated_at": "2026-02-27T10:10:00.000000Z"
    }
  ],
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 1,
    "per_page": 15,
    "to": 1,
    "total": 1
  }
}
```

### 3. SHOW Alumno (GET /api/v1/alumnos/{id})

```bash
curl -X GET http://localhost:8000/api/v1/alumnos/1 \
  -H "Accept: application/json"
```

### 4. UPDATE Alumno (PUT/PATCH /api/v1/alumnos/{id})

```bash
curl -X PUT http://localhost:8000/api/v1/alumnos/1 \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "curso": "6to Grado",
    "email": "juan.perez.nuevo@example.com"
  }'
```

### 5. DELETE Alumno (DELETE /api/v1/alumnos/{id})

```bash
curl -X DELETE http://localhost:8000/api/v1/alumnos/1 \
  -H "Accept: application/json"
```

---

## TRAYECTORIAS API

### 1. CREATE Trayectoria (POST /api/v1/trayectorias)

```bash
curl -X POST http://localhost:8000/api/v1/trayectorias \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "escuela_id": 1,
    "alumno_id": 1,
    "rama": "Matemáticas",
    "tipo": "Parcial",
    "evaluacion_tipo": "Escrita",
    "for_c": "Formativa",
    "fecha": "2026-02-15",
    "nota": 8.50,
    "cantidad_trimestres": 3,
    "cierre_trim": "Primer Trimestre"
  }'
```

**Expected Response (201):**
```json
{
  "data": {
    "id": 1,
    "escuela_id": 1,
    "alumno_id": 1,
    "rama": "Matemáticas",
    "tipo": "Parcial",
    "evaluacion_tipo": "Escrita",
    "for_c": "Formativa",
    "fecha": "2026-02-15",
    "nota": "8.50",
    "cantidad_trimestres": 3,
    "cierre_trim": "Primer Trimestre",
    "created_at": "2026-02-27T10:20:00.000000Z",
    "updated_at": "2026-02-27T10:20:00.000000Z",
    "escuela": {
      "id": 1,
      "clave": "ESC001",
      "denominacion": "Escuela Primaria N°1",
      "distrito": "Centro",
      "direccion": "Av. Principal 123",
      "email": "escuela1@example.com",
      "telefono": "555-0001"
    },
    "alumno": {
      "id": 1,
      "clave": "ALU001",
      "dni": "12345678",
      "nombre_apellido": "Juan Pérez",
      "curso": "5to Grado",
      "email": "juan.perez@example.com",
      "telefono": "555-1001"
    }
  },
  "message": "Trayectoria creada exitosamente."
}
```

### 2. LIST Trayectorias (GET /api/v1/trayectorias)

**Basic list with eager loading:**
```bash
curl -X GET "http://localhost:8000/api/v1/trayectorias" \
  -H "Accept: application/json"
```

**Filter by escuela:**
```bash
curl -X GET "http://localhost:8000/api/v1/trayectorias?escuela_id=1" \
  -H "Accept: application/json"
```

**Filter by alumno:**
```bash
curl -X GET "http://localhost:8000/api/v1/trayectorias?alumno_id=1" \
  -H "Accept: application/json"
```

**Filter by tipo and rama:**
```bash
curl -X GET "http://localhost:8000/api/v1/trayectorias?tipo=Parcial&rama=Matemáticas" \
  -H "Accept: application/json"
```

**Filter by date range:**
```bash
curl -X GET "http://localhost:8000/api/v1/trayectorias?fecha_from=2026-02-01&fecha_to=2026-02-28" \
  -H "Accept: application/json"
```

**With sorting (default is DESC by id):**
```bash
curl -X GET "http://localhost:8000/api/v1/trayectorias?sort=fecha&direction=desc" \
  -H "Accept: application/json"
```

**Combined filters:**
```bash
curl -X GET "http://localhost:8000/api/v1/trayectorias?escuela_id=1&alumno_id=1&fecha_from=2026-01-01&sort=fecha&direction=desc&per_page=20" \
  -H "Accept: application/json"
```

**Expected Response (200):**
```json
{
  "data": [
    {
      "id": 1,
      "escuela_id": 1,
      "alumno_id": 1,
      "rama": "Matemáticas",
      "tipo": "Parcial",
      "evaluacion_tipo": "Escrita",
      "for_c": "Formativa",
      "fecha": "2026-02-15",
      "nota": "8.50",
      "cantidad_trimestres": 3,
      "cierre_trim": "Primer Trimestre",
      "created_at": "2026-02-27T10:20:00.000000Z",
      "updated_at": "2026-02-27T10:20:00.000000Z",
      "escuela": {
        "id": 1,
        "clave": "ESC001",
        "denominacion": "Escuela Primaria N°1"
      },
      "alumno": {
        "id": 1,
        "clave": "ALU001",
        "dni": "12345678",
        "nombre_apellido": "Juan Pérez"
      }
    }
  ],
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 1,
    "per_page": 15,
    "to": 1,
    "total": 1
  }
}
```

### 3. SHOW Trayectoria (GET /api/v1/trayectorias/{id})

```bash
curl -X GET http://localhost:8000/api/v1/trayectorias/1 \
  -H "Accept: application/json"
```

**Expected Response (200):**
```json
{
  "data": {
    "id": 1,
    "escuela_id": 1,
    "alumno_id": 1,
    "rama": "Matemáticas",
    "tipo": "Parcial",
    "evaluacion_tipo": "Escrita",
    "for_c": "Formativa",
    "fecha": "2026-02-15",
    "nota": "8.50",
    "cantidad_trimestres": 3,
    "cierre_trim": "Primer Trimestre",
    "created_at": "2026-02-27T10:20:00.000000Z",
    "updated_at": "2026-02-27T10:20:00.000000Z",
    "escuela": {
      "id": 1,
      "clave": "ESC001",
      "denominacion": "Escuela Primaria N°1",
      "distrito": "Centro",
      "direccion": "Av. Principal 123",
      "email": "escuela1@example.com",
      "telefono": "555-0001"
    },
    "alumno": {
      "id": 1,
      "clave": "ALU001",
      "dni": "12345678",
      "nombre_apellido": "Juan Pérez",
      "curso": "5to Grado",
      "email": "juan.perez@example.com",
      "telefono": "555-1001"
    }
  }
}
```

### 4. UPDATE Trayectoria (PUT/PATCH /api/v1/trayectorias/{id})

```bash
curl -X PUT http://localhost:8000/api/v1/trayectorias/1 \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "nota": 9.00,
    "cierre_trim": "Primer Trimestre - Aprobado"
  }'
```

**Expected Response (200):**
```json
{
  "data": {
    "id": 1,
    "escuela_id": 1,
    "alumno_id": 1,
    "rama": "Matemáticas",
    "tipo": "Parcial",
    "evaluacion_tipo": "Escrita",
    "for_c": "Formativa",
    "fecha": "2026-02-15",
    "nota": "9.00",
    "cantidad_trimestres": 3,
    "cierre_trim": "Primer Trimestre - Aprobado",
    "created_at": "2026-02-27T10:20:00.000000Z",
    "updated_at": "2026-02-27T10:25:00.000000Z",
    "escuela": {...},
    "alumno": {...}
  },
  "message": "Trayectoria actualizada exitosamente."
}
```

### 5. DELETE Trayectoria (DELETE /api/v1/trayectorias/{id})

```bash
curl -X DELETE http://localhost:8000/api/v1/trayectorias/1 \
  -H "Accept: application/json"
```

**Expected Response (200):**
```json
{
  "message": "Trayectoria eliminada exitosamente."
}
```

---

## VALIDATION ERROR EXAMPLES

### Missing required field:
```bash
curl -X POST http://localhost:8000/api/v1/escuelas \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "denominacion": "Test School"
  }'
```

**Expected Response (422):**
```json
{
  "message": "La clave de la escuela es obligatoria. (and 1 more error)",
  "errors": {
    "clave": [
      "La clave de la escuela es obligatoria."
    ]
  }
}
```

### Duplicate unique field:
```bash
curl -X POST http://localhost:8000/api/v1/alumnos \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "clave": "ALU001",
    "dni": "12345678",
    "nombre_apellido": "Test Student"
  }'
```

**Expected Response (422):**
```json
{
  "message": "Esta clave de alumno ya existe. (and 1 more error)",
  "errors": {
    "clave": ["Esta clave de alumno ya existe."],
    "dni": ["Este DNI ya está registrado."]
  }
}
```

### Invalid foreign key:
```bash
curl -X POST http://localhost:8000/api/v1/trayectorias \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "escuela_id": 999,
    "alumno_id": 999
  }'
```

**Expected Response (422):**
```json
{
  "message": "La escuela especificada no existe. (and 1 more error)",
  "errors": {
    "escuela_id": ["La escuela especificada no existe."],
    "alumno_id": ["El alumno especificado no existe."]
  }
}
```

---

## TESTING WORKFLOW

### Complete Test Scenario

1. **Create a school:**
```bash
curl -X POST http://localhost:8000/api/v1/escuelas \
  -H "Content-Type: application/json" \
  -d '{"clave":"ESC001","denominacion":"Escuela Test","distrito":"Centro"}'
```

2. **Create a student:**
```bash
curl -X POST http://localhost:8000/api/v1/alumnos \
  -H "Content-Type: application/json" \
  -d '{"clave":"ALU001","dni":"12345678","nombre_apellido":"Juan Pérez","curso":"5to"}'
```

3. **Create a trajectory:**
```bash
curl -X POST http://localhost:8000/api/v1/trayectorias \
  -H "Content-Type: application/json" \
  -d '{"escuela_id":1,"alumno_id":1,"rama":"Matemáticas","tipo":"Parcial","fecha":"2026-02-15","nota":8.50}'
```

4. **List all trajectories with relationships:**
```bash
curl -X GET "http://localhost:8000/api/v1/trayectorias"
```

5. **Filter trajectories by student:**
```bash
curl -X GET "http://localhost:8000/api/v1/trayectorias?alumno_id=1"
```

6. **Update a trajectory:**
```bash
curl -X PUT http://localhost:8000/api/v1/trayectorias/1 \
  -H "Content-Type: application/json" \
  -d '{"nota":9.50}'
```

7. **Delete resources (soft delete):**
```bash
curl -X DELETE http://localhost:8000/api/v1/trayectorias/1
curl -X DELETE http://localhost:8000/api/v1/alumnos/1
curl -X DELETE http://localhost:8000/api/v1/escuelas/1
```

---

## NOTES

- All endpoints return JSON responses
- Soft deletes are enabled on all tables
- Pagination default: 15 items per page, max: 100
- All IDs in routes are integers
- Foreign key constraints prevent orphaned records
- Date format: YYYY-MM-DD (ISO 8601)
- Decimal nota: max 999.99
- Unique constraints on `clave` and `dni` fields
