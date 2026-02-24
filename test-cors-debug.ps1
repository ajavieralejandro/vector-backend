# Script de debug CORS
Write-Host "=== Debug CORS ===" -ForegroundColor Cyan

$headers = @{
    "Origin" = "http://localhost:5173"
    "Access-Control-Request-Method" = "POST"
    "Access-Control-Request-Headers" = "Content-Type,Authorization"
}

try {
    $response = Invoke-WebRequest -Uri "http://localhost:8000/api/login" `
        -Method OPTIONS -Headers $headers -UseBasicParsing

    Write-Host "`n✅ Status Code: $($response.StatusCode)" -ForegroundColor Green
    Write-Host "`n📋 Todos los Headers de Respuesta:" -ForegroundColor Yellow
    $response.Headers.GetEnumerator() | Sort-Object Name | ForEach-Object {
        Write-Host "  $($_.Key): $($_.Value)" -ForegroundColor Gray
    }

    Write-Host "`n🔍 Headers CORS Específicos:" -ForegroundColor Yellow
    if ($response.Headers['Access-Control-Allow-Origin']) {
        Write-Host "  ✅ Access-Control-Allow-Origin: $($response.Headers['Access-Control-Allow-Origin'])" -ForegroundColor Green
    } else {
        Write-Host "  ❌ Access-Control-Allow-Origin: NO ENCONTRADO" -ForegroundColor Red
    }

    if ($response.Headers['Access-Control-Allow-Methods']) {
        Write-Host "  ✅ Access-Control-Allow-Methods: $($response.Headers['Access-Control-Allow-Methods'])" -ForegroundColor Green
    } else {
        Write-Host "  ❌ Access-Control-Allow-Methods: NO ENCONTRADO" -ForegroundColor Red
    }

    if ($response.Headers['Access-Control-Allow-Headers']) {
        Write-Host "  ✅ Access-Control-Allow-Headers: $($response.Headers['Access-Control-Allow-Headers'])" -ForegroundColor Green
    } else {
        Write-Host "  ❌ Access-Control-Allow-Headers: NO ENCONTRADO" -ForegroundColor Red
    }

    if ($response.Headers['Access-Control-Allow-Credentials']) {
        Write-Host "  ✅ Access-Control-Allow-Credentials: $($response.Headers['Access-Control-Allow-Credentials'])" -ForegroundColor Green
    }

} catch {
    Write-Host "`n❌ Error al hacer la petición:" -ForegroundColor Red
    Write-Host "  $($_.Exception.Message)" -ForegroundColor Yellow
    
    if ($_.Exception.Response) {
        Write-Host "`n📋 Headers de Error:" -ForegroundColor Yellow
        $_.Exception.Response.Headers.GetEnumerator() | ForEach-Object {
            Write-Host "  $($_.Key): $($_.Value)" -ForegroundColor Gray
        }
    }
}
