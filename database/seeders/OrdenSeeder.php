<?php

namespace Database\Seeders;

use App\Models\Orden;
use App\Models\Area;
use App\Models\Historial;
use Illuminate\Database\Seeder;

class OrdenSeeder extends Seeder
{
    public function run(): void
    {
        $areas = Area::all();
        
        // Orden 1: Monoarea
        $orden1 = Orden::create([
            'titulo' => 'Instalar certificado SSL en servidor producción',
            'descripcion' => 'Se requiere renovar el certificado SSL que expira en 3 días',
            'creador' => 'Juan Pérez',
            'estado_global' => 'NUEVA',
        ]);
        $orden1->areas()->attach($areas[2]->id, [
            'asignada_a' => 'Roberto Silva',
            'estado_parcial' => 'NUEVA',
            'seg_acumulados' => 0,
        ]);
        Historial::create([
            'orden_id' => $orden1->id,
            'evento' => 'CREACION',
            'detalle' => 'Orden creada y asignada a Infraestructura',
            'estado_global' => 'NUEVA',
            'actor' => 'Juan Pérez',
        ]);

        // Orden 2: Multiárea (2 áreas)
        $orden2 = Orden::create([
            'titulo' => 'Migrar base de datos a nuevo servidor',
            'descripcion' => 'Migración de PostgreSQL 12 a PostgreSQL 15 con validación',
            'creador' => 'María González',
            'estado_global' => 'ASIGNADA',
        ]);
        $orden2->areas()->attach($areas[1]->id, [
            'asignada_a' => 'Ana García',
            'estado_parcial' => 'ASIGNADA',
            'seg_acumulados' => 0,
        ]);
        $orden2->areas()->attach($areas[2]->id, [
            'asignada_a' => 'Roberto Silva',
            'estado_parcial' => 'ASIGNADA',
            'seg_acumulados' => 0,
        ]);
        Historial::create([
            'orden_id' => $orden2->id,
            'evento' => 'CREACION',
            'detalle' => 'Orden creada y asignada a Desarrollo e Infraestructura',
            'estado_global' => 'ASIGNADA',
            'actor' => 'María González',
        ]);

        // Orden 3: Monoarea
        $orden3 = Orden::create([
            'titulo' => 'Revisar error 500 en módulo de reportes',
            'descripcion' => 'Los usuarios reportan error al generar reportes mensuales',
            'creador' => 'Carlos Ramírez',
            'estado_global' => 'NUEVA',
        ]);
        $orden3->areas()->attach($areas[0]->id, [
            'asignada_a' => 'Carlos Mendoza',
            'estado_parcial' => 'NUEVA',
            'seg_acumulados' => 0,
        ]);
        Historial::create([
            'orden_id' => $orden3->id,
            'evento' => 'CREACION',
            'detalle' => 'Orden creada y asignada a Soporte Técnico',
            'estado_global' => 'NUEVA',
            'actor' => 'Carlos Ramírez',
        ]);

        // Orden 4: Multiárea (3 áreas)
        $orden4 = Orden::create([
            'titulo' => 'Implementar nueva funcionalidad de notificaciones push',
            'descripcion' => 'Desarrollar, probar y documentar sistema de notificaciones',
            'creador' => 'Laura Martínez',
            'estado_global' => 'ASIGNADA',
        ]);
        $orden4->areas()->attach($areas[1]->id, [
            'asignada_a' => 'Ana García',
            'estado_parcial' => 'ASIGNADA',
            'seg_acumulados' => 0,
        ]);
        $orden4->areas()->attach($areas[3]->id, [
            'asignada_a' => 'María López',
            'estado_parcial' => 'ASIGNADA',
            'seg_acumulados' => 0,
        ]);
        $orden4->areas()->attach($areas[4]->id, [
            'asignada_a' => 'Luis Torres',
            'estado_parcial' => 'ASIGNADA',
            'seg_acumulados' => 0,
        ]);
        Historial::create([
            'orden_id' => $orden4->id,
            'evento' => 'CREACION',
            'detalle' => 'Orden creada y asignada a Desarrollo, QA y Testing, y Documentación',
            'estado_global' => 'ASIGNADA',
            'actor' => 'Laura Martínez',
        ]);

        // Orden 5: Monoarea
        $orden5 = Orden::create([
            'titulo' => 'Actualizar documentación de API REST',
            'descripcion' => 'Incluir nuevos endpoints agregados en la versión 2.5',
            'creador' => 'Diego Vargas',
            'estado_global' => 'NUEVA',
        ]);
        $orden5->areas()->attach($areas[4]->id, [
            'asignada_a' => 'Luis Torres',
            'estado_parcial' => 'NUEVA',
            'seg_acumulados' => 0,
        ]);
        Historial::create([
            'orden_id' => $orden5->id,
            'evento' => 'CREACION',
            'detalle' => 'Orden creada y asignada a Documentación',
            'estado_global' => 'NUEVA',
            'actor' => 'Diego Vargas',
        ]);

        // Orden 6: Monoarea
        $orden6 = Orden::create([
            'titulo' => 'Optimizar consultas lentas en dashboard',
            'descripcion' => 'Algunas queries tardan más de 5 segundos en el dashboard principal',
            'creador' => 'Sandra Morales',
            'estado_global' => 'ASIGNADA',
        ]);
        $orden6->areas()->attach($areas[1]->id, [
            'asignada_a' => 'Ana García',
            'estado_parcial' => 'ASIGNADA',
            'seg_acumulados' => 0,
        ]);
        Historial::create([
            'orden_id' => $orden6->id,
            'evento' => 'CREACION',
            'detalle' => 'Orden creada y asignada a Desarrollo',
            'estado_global' => 'ASIGNADA',
            'actor' => 'Sandra Morales',
        ]);

        // Orden 7: Multiárea (4 áreas)
        $orden7 = Orden::create([
            'titulo' => 'Auditoría completa de seguridad del sistema',
            'descripcion' => 'Revisión de vulnerabilidades, pruebas de penetración y actualización de documentación',
            'creador' => 'Roberto Campos',
            'estado_global' => 'ASIGNADA',
        ]);
        $orden7->areas()->attach($areas[0]->id, [
            'asignada_a' => 'Carlos Mendoza',
            'estado_parcial' => 'ASIGNADA',
            'seg_acumulados' => 0,
        ]);
        $orden7->areas()->attach($areas[1]->id, [
            'asignada_a' => 'Ana García',
            'estado_parcial' => 'ASIGNADA',
            'seg_acumulados' => 0,
        ]);
        $orden7->areas()->attach($areas[2]->id, [
            'asignada_a' => 'Roberto Silva',
            'estado_parcial' => 'ASIGNADA',
            'seg_acumulados' => 0,
        ]);
        $orden7->areas()->attach($areas[4]->id, [
            'asignada_a' => 'Luis Torres',
            'estado_parcial' => 'ASIGNADA',
            'seg_acumulados' => 0,
        ]);
        Historial::create([
            'orden_id' => $orden7->id,
            'evento' => 'CREACION',
            'detalle' => 'Orden creada y asignada a Soporte Técnico, Desarrollo, Infraestructura y Documentación',
            'estado_global' => 'ASIGNADA',
            'actor' => 'Roberto Campos',
        ]);

        // Orden 8: Monoarea
        $orden8 = Orden::create([
            'titulo' => 'Configurar backup automático diario',
            'descripcion' => 'Implementar respaldos automáticos a las 2:00 AM',
            'creador' => 'Patricia Ríos',
            'estado_global' => 'NUEVA',
        ]);
        $orden8->areas()->attach($areas[2]->id, [
            'asignada_a' => 'Roberto Silva',
            'estado_parcial' => 'NUEVA',
            'seg_acumulados' => 0,
        ]);
        Historial::create([
            'orden_id' => $orden8->id,
            'evento' => 'CREACION',
            'detalle' => 'Orden creada y asignada a Infraestructura',
            'estado_global' => 'NUEVA',
            'actor' => 'Patricia Ríos',
        ]);

        // Orden 9: Monoarea
        $orden9 = Orden::create([
            'titulo' => 'Ejecutar suite de pruebas de regresión',
            'descripcion' => 'Validar que la última actualización no rompió funcionalidades existentes',
            'creador' => 'Fernando Castro',
            'estado_global' => 'ASIGNADA',
        ]);
        $orden9->areas()->attach($areas[3]->id, [
            'asignada_a' => 'María López',
            'estado_parcial' => 'ASIGNADA',
            'seg_acumulados' => 0,
        ]);
        Historial::create([
            'orden_id' => $orden9->id,
            'evento' => 'CREACION',
            'detalle' => 'Orden creada y asignada a QA y Testing',
            'estado_global' => 'ASIGNADA',
            'actor' => 'Fernando Castro',
        ]);

        // Orden 10: Monoarea
        $orden10 = Orden::create([
            'titulo' => 'Investigar alto consumo de CPU en servidor web',
            'descripcion' => 'El servidor web-01 muestra 95% de uso de CPU constantemente',
            'creador' => 'Andrés Ruiz',
            'estado_global' => 'NUEVA',
        ]);
        $orden10->areas()->attach($areas[0]->id, [
            'asignada_a' => 'Carlos Mendoza',
            'estado_parcial' => 'NUEVA',
            'seg_acumulados' => 0,
        ]);
        Historial::create([
            'orden_id' => $orden10->id,
            'evento' => 'CREACION',
            'detalle' => 'Orden creada y asignada a Soporte Técnico',
            'estado_global' => 'NUEVA',
            'actor' => 'Andrés Ruiz',
        ]);
    }
}