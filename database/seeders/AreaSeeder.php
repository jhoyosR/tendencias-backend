<?php

namespace Database\Seeders;

use App\Models\Area;
use Illuminate\Database\Seeder;

class AreaSeeder extends Seeder
{
    public function run(): void
    {
        $areas = [
            ['nombre' => 'Soporte Técnico', 'responsable' => 'Carlos Mendoza'],
            ['nombre' => 'Desarrollo', 'responsable' => 'Ana García'],
            ['nombre' => 'Infraestructura', 'responsable' => 'Roberto Silva'],
            ['nombre' => 'QA y Testing', 'responsable' => 'María López'],
            ['nombre' => 'Documentación', 'responsable' => 'Luis Torres'],
        ];

        foreach ($areas as $area) {
            Area::create($area);
        }
    }
}