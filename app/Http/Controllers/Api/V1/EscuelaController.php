<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\EscuelaStoreRequest;
use App\Http\Requests\EscuelaUpdateRequest;
use App\Models\Escuela;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EscuelaController extends Controller
{
    /**
     * Display a listing of escuelas.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Escuela::query();

        // Search/Filter
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('clave', 'like', "%{$search}%")
                    ->orWhere('denominacion', 'like', "%{$search}%")
                    ->orWhere('distrito', 'like', "%{$search}%");
            });
        }

        // Individual filters
        if ($request->filled('clave')) {
            $query->where('clave', 'like', "%{$request->input('clave')}%");
        }

        if ($request->filled('denominacion')) {
            $query->where('denominacion', 'like', "%{$request->input('denominacion')}%");
        }

        if ($request->filled('distrito')) {
            $query->where('distrito', 'like', "%{$request->input('distrito')}%");
        }

        // Sorting
        $sortField = $request->input('sort', 'id');
        $sortDirection = $request->input('direction', 'asc');

        $allowedSorts = ['id', 'clave', 'denominacion', 'distrito', 'created_at', 'updated_at'];

        if (in_array($sortField, $allowedSorts) && in_array($sortDirection, ['asc', 'desc'])) {
            $query->orderBy($sortField, $sortDirection);
        }

        // Pagination
        $perPage = min((int) $request->input('per_page', 15), 100);
        $escuelas = $query->paginate($perPage);

        return response()->json([
            'data' => $escuelas->items(),
            'meta' => [
                'current_page' => $escuelas->currentPage(),
                'from' => $escuelas->firstItem(),
                'last_page' => $escuelas->lastPage(),
                'per_page' => $escuelas->perPage(),
                'to' => $escuelas->lastItem(),
                'total' => $escuelas->total(),
            ],
        ]);
    }

    /**
     * Store a newly created escuela.
     */
    public function store(EscuelaStoreRequest $request): JsonResponse
    {
        $escuela = Escuela::create($request->validated());

        return response()->json([
            'data' => $escuela,
            'message' => 'Escuela creada exitosamente.',
        ], 201);
    }

    /**
     * Display the specified escuela.
     */
    public function show(string $id): JsonResponse
    {
        $escuela = Escuela::findOrFail($id);

        return response()->json([
            'data' => $escuela,
        ]);
    }

    /**
     * Update the specified escuela.
     */
    public function update(EscuelaUpdateRequest $request, string $id): JsonResponse
    {
        $escuela = Escuela::findOrFail($id);
        $escuela->update($request->validated());

        return response()->json([
            'data' => $escuela->fresh(),
            'message' => 'Escuela actualizada exitosamente.',
        ]);
    }

    /**
     * Remove the specified escuela.
     */
    public function destroy(string $id): JsonResponse
    {
        $escuela = Escuela::findOrFail($id);
        $escuela->delete();

        return response()->json([
            'message' => 'Escuela eliminada exitosamente.',
        ], 200);
    }
}
