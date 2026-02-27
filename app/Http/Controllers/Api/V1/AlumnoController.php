<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\AlumnoStoreRequest;
use App\Http\Requests\AlumnoUpdateRequest;
use App\Models\Alumno;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AlumnoController extends Controller
{
    /**
     * Display a listing of alumnos.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Alumno::query();

        // Search/Filter
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('dni', 'like', "%{$search}%")
                    ->orWhere('clave', 'like', "%{$search}%")
                    ->orWhere('nombre_apellido', 'like', "%{$search}%");
            });
        }

        // Individual filters
        if ($request->filled('dni')) {
            $query->where('dni', 'like', "%{$request->input('dni')}%");
        }

        if ($request->filled('clave')) {
            $query->where('clave', 'like', "%{$request->input('clave')}%");
        }

        if ($request->filled('nombre_apellido')) {
            $query->where('nombre_apellido', 'like', "%{$request->input('nombre_apellido')}%");
        }

        if ($request->filled('curso')) {
            $query->where('curso', 'like', "%{$request->input('curso')}%");
        }

        // Sorting
        $sortField = $request->input('sort', 'id');
        $sortDirection = $request->input('direction', 'asc');

        $allowedSorts = ['id', 'clave', 'dni', 'nombre_apellido', 'curso', 'created_at', 'updated_at'];

        if (in_array($sortField, $allowedSorts) && in_array($sortDirection, ['asc', 'desc'])) {
            $query->orderBy($sortField, $sortDirection);
        }

        // Pagination
        $perPage = min((int) $request->input('per_page', 15), 100);
        $alumnos = $query->paginate($perPage);

        return response()->json([
            'data' => $alumnos->items(),
            'meta' => [
                'current_page' => $alumnos->currentPage(),
                'from' => $alumnos->firstItem(),
                'last_page' => $alumnos->lastPage(),
                'per_page' => $alumnos->perPage(),
                'to' => $alumnos->lastItem(),
                'total' => $alumnos->total(),
            ],
        ]);
    }

    /**
     * Store a newly created alumno.
     */
    public function store(AlumnoStoreRequest $request): JsonResponse
    {
        $alumno = Alumno::create($request->validated());

        return response()->json([
            'data' => $alumno,
            'message' => 'Alumno creado exitosamente.',
        ], 201);
    }

    /**
     * Display the specified alumno.
     */
    public function show(string $id): JsonResponse
    {
        $alumno = Alumno::findOrFail($id);

        return response()->json([
            'data' => $alumno,
        ]);
    }

    /**
     * Update the specified alumno.
     */
    public function update(AlumnoUpdateRequest $request, string $id): JsonResponse
    {
        $alumno = Alumno::findOrFail($id);
        $alumno->update($request->validated());

        return response()->json([
            'data' => $alumno->fresh(),
            'message' => 'Alumno actualizado exitosamente.',
        ]);
    }

    /**
     * Remove the specified alumno.
     */
    public function destroy(string $id): JsonResponse
    {
        $alumno = Alumno::findOrFail($id);
        $alumno->delete();

        return response()->json([
            'message' => 'Alumno eliminado exitosamente.',
        ], 200);
    }
}
