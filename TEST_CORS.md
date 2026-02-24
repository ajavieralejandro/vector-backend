# Guía de Prueba CORS - VECTOR Backend

## 1. Iniciar Servidor Laravel

```powershell
cd vector-backend
php artisan serve
```

El servidor debe estar corriendo en `http://localhost:8000`

---

## 2. Prueba desde PowerShell

### A) Preflight OPTIONS (verificar headers CORS)

```powershell
# Preflight request
$headers = @{
    "Origin" = "http://localhost:5173"
    "Access-Control-Request-Method" = "POST"
    "Access-Control-Request-Headers" = "Content-Type,Authorization"
}

try {
    $response = Invoke-WebRequest -Uri "http://localhost:8000/api/login" `
        -Method OPTIONS `
        -Headers $headers `
        -UseBasicParsing

    Write-Host "✅ Status: $($response.StatusCode)" -ForegroundColor Green
    Write-Host "✅ Access-Control-Allow-Origin: $($response.Headers['Access-Control-Allow-Origin'])" -ForegroundColor Green
    Write-Host "✅ Access-Control-Allow-Methods: $($response.Headers['Access-Control-Allow-Methods'])" -ForegroundColor Green
    Write-Host "✅ Access-Control-Allow-Headers: $($response.Headers['Access-Control-Allow-Headers'])" -ForegroundColor Green
    
    if ($response.Headers['Access-Control-Allow-Credentials']) {
        Write-Host "✅ Access-Control-Allow-Credentials: $($response.Headers['Access-Control-Allow-Credentials'])" -ForegroundColor Green
    }
} catch {
    Write-Host "❌ Error: $_" -ForegroundColor Red
}
```

**Resultado esperado:**
- Status: `200` o `204`
- `Access-Control-Allow-Origin: http://localhost:5173`
- `Access-Control-Allow-Methods` debe incluir `POST`
- `Access-Control-Allow-Headers` debe incluir `Content-Type, Authorization`

---

### B) POST real a /api/login

```powershell
# Test POST real
$body = @{
    email = "admin@test.com"
    password = "password"
} | ConvertTo-Json

try {
    $response = Invoke-RestMethod -Uri "http://localhost:8000/api/login" `
        -Method POST `
        -ContentType "application/json" `
        -Headers @{"Origin" = "http://localhost:5173"} `
        -Body $body

    Write-Host "✅ Login exitoso!" -ForegroundColor Green
    Write-Host "Token: $($response.data.token)" -ForegroundColor Cyan
    $response | ConvertTo-Json -Depth 5
} catch {
    Write-Host "❌ Error: $_" -ForegroundColor Red
    if ($_.Exception.Response) {
        $reader = New-Object System.IO.StreamReader($_.Exception.Response.GetResponseStream())
        $responseBody = $reader.ReadToEnd()
        Write-Host "Response: $responseBody" -ForegroundColor Yellow
    }
}
```

**Resultado esperado:**
- Respuesta JSON con `success: true`
- Token en `data.token`
- Sin errores de CORS

---

### C) Test con token (GET /api/auth/me)

```powershell
# Primero obtener token
$body = @{email="admin@test.com";password="password"} | ConvertTo-Json
$loginResponse = Invoke-RestMethod -Uri "http://localhost:8000/api/login" `
    -Method POST -ContentType "application/json" -Body $body
$token = $loginResponse.data.token

# Test endpoint protegido
$headers = @{
    "Authorization" = "Bearer $token"
    "Accept" = "application/json"
    "Origin" = "http://localhost:5173"
}

try {
    $me = Invoke-RestMethod -Uri "http://localhost:8000/api/auth/me" `
        -Method GET -Headers $headers
    
    Write-Host "✅ Usuario autenticado:" -ForegroundColor Green
    $me | ConvertTo-Json -Depth 5
} catch {
    Write-Host "❌ Error: $_" -ForegroundColor Red
}
```

---

## 3. Prueba desde Navegador (más realista)

Abre la consola del navegador en `http://localhost:5173` (o cualquier página) y ejecuta:

### A) Test básico de CORS

```javascript
// Test preflight y POST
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
.then(response => {
  console.log('✅ Status:', response.status);
  console.log('✅ Headers:', [...response.headers.entries()]);
  return response.json();
})
.then(data => {
  console.log('✅ Response:', data);
  if (data.success && data.data.token) {
    console.log('✅ Token recibido:', data.data.token);
  }
})
.catch(error => {
  console.error('❌ Error CORS:', error);
  console.error('Si ves "CORS policy", el problema está en la configuración');
});
```

**Resultado esperado:**
- No debe aparecer error de CORS en la consola
- Debe mostrar la respuesta JSON con el token

---

### B) Test con token (desde navegador)

```javascript
// Primero login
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
.then(data => {
  const token = data.data.token;
  
  // Test endpoint protegido
  return fetch('http://localhost:8000/api/auth/me', {
    method: 'GET',
    headers: {
      'Authorization': `Bearer ${token}`,
      'Accept': 'application/json',
    }
  });
})
.then(r => r.json())
.then(data => {
  console.log('✅ Usuario autenticado:', data);
})
.catch(error => {
  console.error('❌ Error:', error);
});
```

---

## 4. Verificar Headers en DevTools

1. Abre DevTools (F12)
2. Ve a la pestaña **Network**
3. Haz una petición desde la consola JavaScript
4. Click en la petición `login`
5. Ve a la pestaña **Headers**

**Debes ver:**
- **Request Headers:**
  - `Origin: http://localhost:5173`
  
- **Response Headers:**
  - `Access-Control-Allow-Origin: http://localhost:5173`
  - `Access-Control-Allow-Methods: POST, GET, OPTIONS, ...`
  - `Access-Control-Allow-Headers: Authorization, Content-Type, Accept, X-Requested-With`
  - `Access-Control-Allow-Credentials: true`

---

## 5. Errores Comunes

### Error: "CORS policy: No 'Access-Control-Allow-Origin' header"
**Solución:** Verifica que `config/cors.php` tenga `allowed_origins` correcto y que el middleware esté registrado.

### Error: "CORS policy: Method POST is not allowed"
**Solución:** Verifica que `allowed_methods` sea `['*']` en `config/cors.php`.

### Error: "CORS policy: Request header field Authorization is not allowed"
**Solución:** Verifica que `allowed_headers` incluya `'Authorization'` en `config/cors.php`.

### Error: 401 Unauthorized
**Solución:** Esto NO es error de CORS, es problema de autenticación. Verifica credenciales.

---

## 6. Script de Prueba Completo (PowerShell)

Guarda esto como `test-cors.ps1`:

```powershell
Write-Host "=== Test CORS VECTOR Backend ===" -ForegroundColor Cyan

# 1. Preflight
Write-Host "`n1. Testing Preflight OPTIONS..." -ForegroundColor Yellow
$headers = @{
    "Origin" = "http://localhost:5173"
    "Access-Control-Request-Method" = "POST"
    "Access-Control-Request-Headers" = "Content-Type,Authorization"
}

try {
    $preflight = Invoke-WebRequest -Uri "http://localhost:8000/api/login" `
        -Method OPTIONS -Headers $headers -UseBasicParsing
    
    if ($preflight.StatusCode -in @(200, 204)) {
        Write-Host "✅ Preflight OK" -ForegroundColor Green
        Write-Host "   Allow-Origin: $($preflight.Headers['Access-Control-Allow-Origin'])" -ForegroundColor Gray
    }
} catch {
    Write-Host "❌ Preflight FAILED: $_" -ForegroundColor Red
    exit 1
}

# 2. POST Login
Write-Host "`n2. Testing POST /api/login..." -ForegroundColor Yellow
$body = @{email="admin@test.com";password="password"} | ConvertTo-Json

try {
    $login = Invoke-RestMethod -Uri "http://localhost:8000/api/login" `
        -Method POST -ContentType "application/json" `
        -Headers @{"Origin"="http://localhost:5173"} -Body $body
    
    if ($login.success -and $login.data.token) {
        Write-Host "✅ Login OK" -ForegroundColor Green
        Write-Host "   Token: $($login.data.token.Substring(0,20))..." -ForegroundColor Gray
        
        # 3. GET /api/auth/me
        Write-Host "`n3. Testing GET /api/auth/me..." -ForegroundColor Yellow
        $token = $login.data.token
        $me = Invoke-RestMethod -Uri "http://localhost:8000/api/auth/me" `
            -Method GET -Headers @{
                "Authorization"="Bearer $token"
                "Accept"="application/json"
                "Origin"="http://localhost:5173"
            }
        
        if ($me.success) {
            Write-Host "✅ Auth OK" -ForegroundColor Green
            Write-Host "   User: $($me.data.name)" -ForegroundColor Gray
        }
    }
} catch {
    Write-Host "❌ Request FAILED: $_" -ForegroundColor Red
    if ($_.Exception.Response.StatusCode -eq 401) {
        Write-Host "   (Error 401 = problema de credenciales, NO de CORS)" -ForegroundColor Yellow
    }
    exit 1
}

Write-Host "`n✅ Todos los tests pasaron!" -ForegroundColor Green
```

Ejecutar:
```powershell
.\test-cors.ps1
```

---

## Checklist Final

- [ ] Servidor Laravel corriendo en `http://localhost:8000`
- [ ] Preflight OPTIONS devuelve headers CORS correctos
- [ ] POST /api/login funciona sin errores de CORS
- [ ] GET /api/auth/me funciona con token Bearer
- [ ] No hay errores en consola del navegador
- [ ] Headers CORS visibles en DevTools Network
