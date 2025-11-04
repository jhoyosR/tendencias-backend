<?php

namespace App\Http\Controllers;

use App\Models\Orden;
use App\Models\OrdenArea;
use App\Models\Historial;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TickController extends Controller
{
    /**
     * Ejecutar tick del temporizador
     */
    public function tick(Request $request): JsonResponse
    {
        try {
            $tickIntervalSeg = config('sla.tick_interval_seg');
            $slaSeg = config('sla.sla_seg');
            $estadoTimeout = config('sla.estado_timeout');

            DB::beginTransaction();

            // Obtener todas las asignaciones en estados activos
            $asignaciones = OrdenArea::whereIn('estado_parcial', ['EN_PROGRESO', 'PENDIENTE'])
                ->with(['orden', 'area'])
                ->get();

            $ordenesAfectadas = [];
            $cambiosTimeout = 0;

            foreach ($asignaciones as $asignacion) {
                // Incrementar segundos acumulados
                $asignacion->seg_acumulados += $tickIntervalSeg;

                // Verificar si supera el SLA y está EN_PROGRESO
                if ($asignacion->estado_parcial === 'EN_PROGRESO' && $asignacion->seg_acumulados >= $slaSeg) {
                    $estadoAnterior = $asignacion->estado_parcial;
                    $asignacion->estado_parcial = $estadoTimeout;
                    $cambiosTimeout++;

                    // Registrar cambio en historial
                    Historial::create([
                        'orden_id' => $asignacion->orden_id,
                        'evento' => 'TIMEOUT',
                        'detalle' => "Área '{$asignacion->area->nombre}' cambió de {$estadoAnterior} a {$estadoTimeout} por superar SLA ({$asignacion->seg_acumulados}s >= {$slaSeg}s)",
                        'estado_global' => $asignacion->orden->estado_global,
                        'actor' => 'SISTEMA',
                    ]);

                    if (!in_array($asignacion->orden_id, $ordenesAfectadas)) {
                        $ordenesAfectadas[] = $asignacion->orden_id;
                    }
                }

                $asignacion->save();
            }

            // Recalcular estado global de las órdenes afectadas
            foreach ($ordenesAfectadas as $ordenId) {
                $this->recalcularEstadoGlobal($ordenId);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Tick ejecutado exitosamente',
                'data' => [
                    'asignaciones_actualizadas' => $asignaciones->count(),
                    'cambios_timeout' => $cambiosTimeout,
                    'ordenes_afectadas' => count($ordenesAfectadas),
                    'tick_interval_seg' => $tickIntervalSeg,
                    'sla_seg' => $slaSeg,
                ],
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error en tick: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Error al ejecutar tick',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Recalcular el estado global de una orden
     */
    private function recalcularEstadoGlobal(int $ordenId): void
    {
        $orden = Orden::with('areas')->find($ordenId);

        if (!$orden) {
            return;
        }

        $estadosParciales = $orden->areas->pluck('pivot.estado_parcial')->toArray();
        $estadoAnterior = $orden->estado_global;
        $nuevoEstadoGlobal = $this->calcularEstadoGlobal($estadosParciales);

        if ($estadoAnterior !== $nuevoEstadoGlobal) {
            $orden->estado_global = $nuevoEstadoGlobal;
            $orden->save();

            // Registrar cambio de estado global
            Historial::create([
                'orden_id' => $orden->id,
                'evento' => 'CAMBIO_ESTADO_GLOBAL',
                'detalle' => "Estado global cambió de {$estadoAnterior} a {$nuevoEstadoGlobal}",
                'estado_global' => $nuevoEstadoGlobal,
                'actor' => 'SISTEMA',
            ]);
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

    /**
     * Obtener configuración actual del temporizador
     */
    public function config(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => [
                'tick_interval_seg' => config('sla.tick_interval_seg'),
                'sla_seg' => config('sla.sla_seg'),
                'estado_timeout' => config('sla.estado_timeout'),
            ],
        ], 200);
    }
}