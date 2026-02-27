<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\TrayectoriaStoreRequest;
use App\Http\Requests\TrayectoriaUpdateRequest;
use App\Models\Trayectoria;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TrayectoriaController extends Controller
{
    /**
     * Display a listing of trayectorias.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Trayectoria::with(['escuela', 'alumno']);

        // Filters
        if ($request->filled('escuela_id')) {
            $query->where('escuela_id', $request->input('escuela_id'));
        }

        if ($request->filled('alumno_id')) {
            $query->where('alumno_id', $request->input('alumno_id'));
        }

        if ($request->filled('tipo')) {
            $query->where('tipo', 'like', "%{$request->input('tipo')}%");
        }

        if ($request->filled('rama')) {
            $query->where('rama', 'like', "%{$request->input('rama')}%");
        }

        // Date range filter
        if ($request->filled('fecha_from')) {
            $query->where('fecha', '>=', $request->input('fecha_from'));
        }

        if ($request->filled('fecha_to')) {
            $query->where('fecha', '<=', $request->input('fecha_to'));
        }

        // Sorting
        $sortField = $request->input('sort', 'id');
        $sortDirection = $request->input('direction', 'desc');

        $allowedSorts = [
            'id',
            'escuela_id',
            'alumno_id',
            'fecha',
            'nota',
            'tipo',
            'rama',
            'created_at',
            'updated_at'
        ];

        if (in_array($sortField, $allowedSorts) && in_array($sortDirection, ['asc', 'desc'])) {
            $query->orderBy($sortField, $sortDirection);
        }

        // Pagination
        $perPage = min((int) $request->input('per_page', 15), 100);
        $trayectorias = $query->paginate($perPage);

        return response()->json([
            'data' => $trayectorias->items(),
            'meta' => [
                'current_page' => $trayectorias->currentPage(),
                'from' => $trayectorias->firstItem(),
                'last_page' => $trayectorias->lastPage(),
                'per_page' => $trayectorias->perPage(),
                'to' => $trayectorias->lastItem(),
                'total' => $trayectorias->total(),
            ],
        ]);
    }

    /**
     * Store a newly created trayectoria.
     */
    public function store(TrayectoriaStoreRequest $request): JsonResponse
    {
        $trayectoria = Trayectoria::create($request->validated());
        $trayectoria->load(['escuela', 'alumno']);

        return response()->json([
            'data' => $trayectoria,
            'message' => 'Trayectoria creada exitosamente.',
        ], 201);
    }

    /**
     * Display the specified trayectoria.
     */
    public function show(string $id): JsonResponse
    {
        $trayectoria = Trayectoria::with(['escuela', 'alumno'])->findOrFail($id);

        return response()->json([
            'data' => $trayectoria,
        ]);
    }

    /**
     * Update the specified trayectoria.
     */
    public function update(TrayectoriaUpdateRequest $request, string $id): JsonResponse
    {
        $trayectoria = Trayectoria::findOrFail($id);
        $trayectoria->update($request->validated());
        $trayectoria->load(['escuela', 'alumno']);

        return response()->json([
            'data' => $trayectoria->fresh(['escuela', 'alumno']),
            'message' => 'Trayectoria actualizada exitosamente.',
        ]);
    }

    /**
     * Remove the specified trayectoria.
     */
    public function destroy(string $id): JsonResponse
    {
        $trayectoria = Trayectoria::findOrFail($id);
        $trayectoria->delete();

        return response()->json([
            'message' => 'Trayectoria eliminada exitosamente.',
        ], 200);
    }
}
