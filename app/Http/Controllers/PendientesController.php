<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PendientesController extends Controller
{
    public function test(): JsonResponse
    {
        try {
            $dbName = DB::connection('mysql_prueba_colegio')
                ->select('SELECT database() as db');

            $count2024 = DB::connection('mysql_prueba_colegio')
                ->table('stg_pendientes_2024_normalizada')
                ->count();

            $count2025 = DB::connection('mysql_prueba_colegio')
                ->table('stg_pendientes_2025_normalizada')
                ->count();

            // sample limpio (evita header row)
            $sample = DB::connection('mysql_prueba_colegio')
                ->table('stg_pendientes_2025_normalizada')
                ->select('legajo', 'alumno', 'curso', 'materia', 'nota_texto', 'nota_num')
                ->whereNotNull('legajo')
                ->where('legajo', '>', 0)
                ->where('alumno', '<>', 'alumno')
                ->where('curso', '<>', 'curso')
                ->limit(5)
                ->get();

            return response()->json([
                'ok' => true,
                'message' => 'Conexión a prueba-colegio OK',
                'data' => [
                    'database' => $dbName[0]->db ?? 'unknown',
                    'total_2024' => $count2024,
                    'total_2025' => $count2025,
                    'sample_tabla' => $sample,
                    'connection' => 'mysql_prueba_colegio',
                ],
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'message' => 'Error conectando a prueba-colegio',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function resumen(Request $request): JsonResponse
    {
        try {
            $anio = (int) $request->input('anio', 2025);
            if (!in_array($anio, [2024, 2025], true)) {
                return response()->json([
                    'ok' => false,
                    'message' => 'El parámetro anio debe ser 2024 o 2025',
                ], 400);
            }

            $tabla = $anio === 2024
                ? 'stg_pendientes_2024_normalizada'
                : 'stg_pendientes_2025_normalizada';

            $query = DB::connection('mysql_prueba_colegio')
                ->table($tabla)
                ->selectRaw("
                    ? as anio,
                    legajo,
                    alumno,
                    curso,
                    COUNT(*) as total_materias,
                    GROUP_CONCAT(DISTINCT materia ORDER BY materia SEPARATOR ', ') as materias_lista
                ", [$anio])
                ->whereNotNull('legajo')
                ->where('legajo', '>', 0)
                ->where('alumno', '<>', 'alumno')
                ->where('curso', '<>', 'curso')
                ->groupBy('legajo', 'alumno', 'curso');

            if ($request->filled('legajo')) {
                $query->where('legajo', (int) $request->input('legajo'));
            }

            if ($request->filled('curso')) {
                $curso = $request->input('curso');
                $query->where('curso', 'like', "%{$curso}%");
            }

            if ($request->filled('search')) {
                $search = $request->input('search');
                $query->where(function ($q) use ($search) {
                    $q->where('alumno', 'like', "%{$search}%")
                      ->orWhere('legajo', 'like', "%{$search}%");
                });
            }

            $data = $query->orderBy('alumno')->limit(200)->get();

            return response()->json([
                'ok' => true,
                'message' => "Resumen {$anio} OK",
                'data' => $data,
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'message' => 'Error obteniendo resumen',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}