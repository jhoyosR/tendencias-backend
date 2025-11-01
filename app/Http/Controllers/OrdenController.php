<?php

namespace App\Http\Controllers;

use App\Models\Orden;
use App\Models\Historial;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class OrdenController extends Controller
{
    /**
     * Crear una nueva orden
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'titulo' => 'required|string|max:200',
                'descripcion' => 'nullable|string',
                'creador' => 'required|string|max:100',
            ]);

            $orden = Orden::create([
                'titulo' => $validated['titulo'],
                'descripcion' => $validated['descripcion'] ?? null,
                'creador' => $validated['creador'],
                'estado_global' => 'NUEVA',
            ]);

            // Registrar en historial
            Historial::create([
                'orden_id' => $orden->id,
                'evento' => 'CREACION',
                'detalle' => 'Orden creada',
                'estado_global' => 'NUEVA',
                'actor' => $validated['creador'],
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Orden creada exitosamente',
                'data' => $orden->load('areas', 'historial'),
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear la orden',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Listar todas las órdenes
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Orden::with(['areas', 'historial']);

            // Filtros opcionales
            if ($request->has('estado_global')) {
                $query->where('estado_global', $request->estado_global);
            }

            if ($request->has('creador')) {
                $query->where('creador', 'like', '%' . $request->creador . '%');
            }

            // Paginación
            $perPage = $request->get('per_page', 15);
            $ordenes = $query->orderBy('created_at', 'desc')->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $ordenes,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener las órdenes',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Obtener una orden específica
     */
    public function show(string $id): JsonResponse
    {
        try {
            $orden = Orden::with(['areas', 'historial' => function ($query) {
                $query->orderBy('created_at', 'desc');
            }])->find($id);

            if (!$orden) {
                return response()->json([
                    'success' => false,
                    'message' => 'Orden no encontrada',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $orden,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener la orden',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}