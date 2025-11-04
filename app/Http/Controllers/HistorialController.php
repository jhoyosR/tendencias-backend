<?php

namespace App\Http\Controllers;

use App\Models\Orden;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class HistorialController extends Controller
{
    /**
     * Obtener historial de una orden específica
     */
    public function index(string $ordenId): JsonResponse
    {
        try {
            $orden = Orden::find($ordenId);

            if (!$orden) {
                return response()->json([
                    'success' => false,
                    'message' => 'Orden no encontrada',
                ], 404);
            }

            $historial = $orden->historial()
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'evento' => $item->evento,
                        'detalle' => $item->detalle,
                        'estado_global' => $item->estado_global,
                        'actor' => $item->actor,
                        'fecha' => $item->created_at->format('Y-m-d H:i:s'),
                        'timestamp' => $item->created_at->timestamp,
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => [
                    'orden_id' => $orden->id,
                    'orden_titulo' => $orden->titulo,
                    'total_eventos' => $historial->count(),
                    'historial' => $historial,
                ],
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener el historial',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}