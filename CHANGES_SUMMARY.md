# Resumen de Cambios - Migración MVP

## Archivos Creados

1. **app/Http/Controllers/CursoController.php**
   - Endpoints stub para cursos
   - `index()` - Listar cursos (501)
   - `alumnos($cursoId)` - Alumnos de curso (501)

2. **app/Http/Controllers/AsistenciaController.php**
   - Endpoints stub para asistencia
   - `guardarClase()` - Guardar asistencia (501)
   - `obtener()` - Obtener asistencia por curso/fecha (501)

3. **config/cors.php**
   - Configuración CORS para permitir frontend en localhost:5173
   - Headers: Authorization, Content-Type, Accept, X-Requested-With

4. **MIGRATION_SETUP.md**
   - Instrucciones completas de instalación y pruebas

## Archivos Modificados

1. **routes/api.php**
   - Cambiada ruta de login: `/api/auth/login` → `/api/login`
   - Agregadas rutas stub para cursos y asistencia
   - Todas las rutas stub están protegidas con `auth:sanctum`

2. **bootstrap/app.php**
   - Agregada excepción CSRF para rutas API
   - (CORS se maneja automáticamente si existe config/cors.php)

## Rutas Disponibles

### Públicas
- `POST /api/login` - Login

### Protegidas (requieren Bearer token)
- `GET /api/auth/me` - Usuario autenticado
- `POST /api/auth/logout` - Logout
- `GET /api/cursos` - Listar cursos (stub)
- `GET /api/cursos/{cursoId}/alumnos` - Alumnos de curso (stub)
- `POST /api/asistencia/clase` - Guardar asistencia (stub)
- `GET /api/asistencia?cursoId=...&fecha=...` - Obtener asistencia (stub)

## Formato de Respuestas

Todos los endpoints siguen el formato estándar:
```json
{
  "success": true|false,
  "message": "Mensaje descriptivo",
  "data": {}|[]|null
}
```

Los endpoints stub devuelven `501 Not Implemented` con:
```json
{
  "success": true,
  "message": "Endpoint en desarrollo",
  "data": []|null
}
```

## Próximos Pasos

1. Implementar lógica real en `CursoController`
2. Implementar lógica real en `AsistenciaController`
3. Crear modelos y migraciones necesarias
4. Configurar base de datos real (si no es SQLite)
5. Agregar validaciones con Form Requests
6. Agregar tests
