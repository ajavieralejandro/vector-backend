<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class CursoController extends Controller
{
    /**
     * Normalizar cursoId "5-2" a variantes de formato
     * Retorna array con posibles formatos: ["5º 2º", "5° 2°", "5º2º", "5 2", "5°2°"]
     */
    private function generarVariantesCurso(string $cursoId): array
    {
        if (strpos($cursoId, '-') === false) {
            return [$cursoId];
        }

        $parts = explode('-', $cursoId);
        if (count($parts) !== 2) {
            return [$cursoId];
        }

        $anio = trim($parts[0]);
        $division = trim($parts[1]);

        return [
            "{$anio}º {$division}º",  // "5º 2º"
            "{$anio}° {$division}°",  // "5° 2°"
            "{$anio}º{$division}º",   // "5º2º"
            "{$anio} {$division}",    // "5 2"
            "{$anio}°{$division}°",  // "5°2°"
            "{$anio}-{$division}",    // "5-2" (original)
        ];
    }

    /**
     * Normalizar string de curso para comparación
     * Elimina espacios, normaliza °/º, etc.
     */
    private function normalizarCursoString(string $curso): string
    {
        // Reemplazar ° y º por espacio, luego normalizar espacios
        $normalizado = preg_replace('/[°º]/', ' ', $curso);
        $normalizado = preg_replace('/\s+/', ' ', trim($normalizado));
        return strtolower($normalizado);
    }

    /**
     * Parsear curso string para extraer anio y division
     * Ej: "5º 2º" -> ["5", "2"]
     */
    private function parsearCursoString(string $curso): ?array
    {
        // Extraer números del string
        preg_match_all('/\d+/', $curso, $matches);
        if (count($matches[0]) >= 2) {
            return [$matches[0][0], $matches[0][1]];
        }
        return null;
    }

    /**
     * Listar cursos desde stg_pendientes_2025_normalizada
     * GET /api/cursos
     */
    public function index(): JsonResponse
    {
        try {
            $cursos = DB::connection('mysql_prueba_colegio')
                ->table('stg_pendientes_2025_normalizada')
                ->select('curso')
                ->whereNotNull('curso')
                ->whereRaw("TRIM(curso) <> ''")
                ->distinct()
                ->orderBy('curso')
                ->get();

            // Transformar a formato esperado: [{ id: "5-2", nombre: "5º 2º" }, ...]
            $cursosFormateados = $cursos->map(function ($item) {
                $cursoString = $item->curso;
                $parsed = $this->parsearCursoString($cursoString);
                
                if ($parsed) {
                    $id = "{$parsed[0]}-{$parsed[1]}";
                    return [
                        'id' => $id,
                        'nombre' => $cursoString,
                    ];
                }
                
                // Si no se puede parsear, usar el string como id y nombre
                return [
                    'id' => $cursoString,
                    'nombre' => $cursoString,
                ];
            })->unique('id')->values();

            return response()->json([
                'ok' => true,
                'data' => $cursosFormateados,
            ], 200);
        } catch (\Exception $e) {
            // Nunca devolver 500, siempre JSON válido
            return response()->json([
                'ok' => true,
                'data' => [],
                'message' => 'No hay cursos disponibles',
            ], 200);
        }
    }

    /**
     * Obtener alumnos de un curso desde stg_pendientes (2025 o 2024)
     * GET /api/cursos/{cursoId}/alumnos
     */
    public function alumnos(string $cursoId): JsonResponse
    {
        try {
            // 1) Parsear cursoId: "5-2" => anio=5, division=2
            $parts = explode('-', $cursoId);
            if (count($parts) !== 2) {
                return response()->json([
                    'ok' => true,
                    'data' => [],
                    'message' => "Formato de cursoId inválido: '{$cursoId}'",
                ], 200);
            }

            $anio = trim($parts[0]);
            $division = trim($parts[1]);

            // 3) Consultar DB secundaria: primero stg_pendientes_2025_normalizada
            $alumnos = DB::connection('mysql_prueba_colegio')
                ->table('stg_pendientes_2025_normalizada')
                ->select('legajo', 'alumno')
                ->where(function($q) use ($anio, $division) {
                    $q->where('curso', 'like', "{$anio}%{$division}%");
                })
                ->whereNotNull('legajo')
                ->where('legajo', '>', 0)
                ->whereNotNull('alumno')
                ->whereRaw("TRIM(alumno) <> ''")
                ->distinct()
                ->orderBy('alumno', 'ASC')
                ->get()
                ->map(function ($item) {
                    return [
                        'id' => (int) $item->legajo,
                        'legajo' => (int) $item->legajo,
                        'alumno' => trim($item->alumno),
                    ];
                })
                ->unique('legajo')
                ->values();

            // 4) Si count == 0, repetir contra stg_pendientes_2024_normalizada
            if ($alumnos->count() === 0) {
                $alumnos = DB::connection('mysql_prueba_colegio')
                    ->table('stg_pendientes_2024_normalizada')
                    ->select('legajo', 'alumno')
                    ->where(function($q) use ($anio, $division) {
                        $q->where('curso', 'like', "{$anio}%{$division}%");
                    })
                    ->whereNotNull('legajo')
                    ->where('legajo', '>', 0)
                    ->whereNotNull('alumno')
                    ->whereRaw("TRIM(alumno) <> ''")
                    ->distinct()
                    ->orderBy('alumno', 'ASC')
                    ->get()
                    ->map(function ($item) {
                        return [
                            'id' => (int) $item->legajo,
                            'legajo' => (int) $item->legajo,
                            'alumno' => trim($item->alumno),
                        ];
                    })
                    ->unique('legajo')
                    ->values();
            }

            // 5) RESPUESTA
            return response()->json([
                'ok' => true,
                'data' => $alumnos,
            ], 200);
        } catch (\Exception $e) {
            // NUNCA devolver 500, SIEMPRE JSON válido
            return response()->json([
                'ok' => true,
                'data' => [],
                'message' => 'No hay alumnos disponibles para este curso',
            ], 200);
        }
    }
}
