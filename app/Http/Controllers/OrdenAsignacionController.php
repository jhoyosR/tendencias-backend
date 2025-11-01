<?php

namespace App\Http\Controllers;

use App\Models\Orden;
use App\Models\Area;
use App\Models\Historial;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrdenAsignacionController extends Controller
{
    /**
     * Asignar áreas a una orden
     */
    public function store(Request $request, string $ordenId): JsonResponse
    {
        try {
            $validated = $request->validate([
                'areas' => 'required|array|min:1',
                'areas.*.area_id' => 'required|exists:areas,id',
                'areas.*.asignada_a' => 'nullable|string|max:100',
                'actor' => 'required|string|max:100',
            ]);

            $orden = Orden::find($ordenId);

            if (!$orden) {
                return response()->json([
                    'success' => false,
                    'message' => 'Orden no encontrada',
                ], 404);
            }

            DB::beginTransaction();

            $areasAsignadas = [];

            foreach ($validated['areas'] as $areaData) {
                // Verificar si ya está asignada
                $existeAsignacion = $orden->areas()->where('area_id', $areaData['area_id'])->exists();

                if ($existeAsignacion) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => "El área con ID {$areaData['area_id']} ya está asignada a esta orden",
                    ], 422);
                }

                $area = Area::find($areaData['area_id']);
                
                $orden->areas()->attach($areaData['area_id'], [
                    'asignada_a' => $areaData['asignada_a'] ?? $area->responsable,
                    'estado_parcial' => 'ASIGNADA',
                    'seg_acumulados' => 0,
                ]);

                $areasAsignadas[] = $area->nombre;
            }

            // Actualizar estado global
            $orden->estado_global = 'ASIGNADA';
            $orden->save();

            // Registrar en historial
            Historial::create([
                'orden_id' => $orden->id,
                'evento' => 'ASIGNACION',
                'detalle' => 'Áreas asignadas: ' . implode(', ', $areasAsignadas),
                'estado_global' => 'ASIGNADA',
                'actor' => $validated['actor'],
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Áreas asignadas exitosamente',
                'data' => $orden->load('areas', 'historial'),
            ], 201);

        } catch (ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al asignar áreas',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Cambiar estado parcial de un área en una orden
     */
    public function updateEstadoParcial(Request $request, string $ordenId, string $areaId): JsonResponse
    {
        try {
            $validated = $request->validate([
                'estado_parcial' => 'required|string|in:NUEVA,ASIGNADA,EN_PROGRESO,PENDIENTE,COMPLETADA,CERRADA_SIN_SOLUCIÓN,VENCIDA',
                'actor' => 'required|string|max:100',
                'detalle' => 'nullable|string',
            ]);

            $orden = Orden::find($ordenId);

            if (!$orden) {
                return response()->json([
                    'success' => false,
                    'message' => 'Orden no encontrada',
                ], 404);
            }

            $area = Area::find($areaId);

            if (!$area) {
                return response()->json([
                    'success' => false,
                    'message' => 'Área no encontrada',
                ], 404);
            }

            // Verificar que el área esté asignada a la orden
            $asignacion = $orden->areas()->where('area_id', $areaId)->first();

            if (!$asignacion) {
                return response()->json([
                    'success' => false,
                    'message' => 'El área no está asignada a esta orden',
                ], 404);
            }

            DB::beginTransaction();

            $estadoAnterior = $asignacion->pivot->estado_parcial;

            // Actualizar estado parcial
            $orden->areas()->updateExistingPivot($areaId, [
                'estado_parcial' => $validated['estado_parcial'],
            ]);

            // Recalcular estado global
            $estadosParcialesActualizados = $orden->areas()->get()->pluck('pivot.estado_parcial')->toArray();
            $estadosParcialesActualizados = array_map(function($estado) use ($areaId, $validated, $orden) {
                if ($orden->areas()->where('area_id', $areaId)->exists()) {
                    $currentArea = $orden->areas()->where('area_id', $areaId)->first();
                    if ($currentArea && $currentArea->id == $areaId) {
                        return $validated['estado_parcial'];
                    }
                }
                return $estado;
            }, $estadosParcialesActualizados);

            $nuevoEstadoGlobal = $this->calcularEstadoGlobal($estadosParcialesActualizados);
            
            $orden->estado_global = $nuevoEstadoGlobal;
            $orden->save();

            // Registrar en historial
            Historial::create([
                'orden_id' => $orden->id,
                'evento' => 'CAMBIO_ESTADO_PARCIAL',
                'detalle' => $validated['detalle'] ?? "Área '{$area->nombre}' cambió de {$estadoAnterior} a {$validated['estado_parcial']}",
                'estado_global' => $nuevoEstadoGlobal,
                'actor' => $validated['actor'],
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Estado parcial actualizado exitosamente',
                'data' => $orden->load('areas', 'historial'),
            ], 200);

        } catch (ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el estado parcial',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Calcular estado global basado en estados parciales
     */
    private function calcularEstadoGlobal(array $estadosParciales): string
    {
        if (empty($estadosParciales)) {
            return 'NUEVA';
        }

        // Si todos están COMPLETADA
        if (!in_array(false, array_map(fn($e) => $e === 'COMPLETADA', $estadosParciales))) {
            return 'COMPLETADA';
        }

        // Si al menos una está CERRADA_SIN_SOLUCIÓN
        if (in_array('CERRADA_SIN_SOLUCIÓN', $estadosParciales)) {
            return 'CERRADA_SIN_SOLUCIÓN';
        }

        // Si al menos una está VENCIDA
        if (in_array('VENCIDA', $estadosParciales)) {
            return 'VENCIDA';
        }

        // Si al menos una está EN_PROGRESO
        if (in_array('EN_PROGRESO', $estadosParciales)) {
            return 'EN_PROGRESO';
        }

        // Si al menos una está PENDIENTE
        if (in_array('PENDIENTE', $estadosParciales)) {
            return 'PENDIENTE';
        }

        // Si todas están ASIGNADA
        if (!in_array(false, array_map(fn($e) => $e === 'ASIGNADA', $estadosParciales))) {
            return 'ASIGNADA';
        }

        // Por defecto
        return 'ASIGNADA';
    }
}