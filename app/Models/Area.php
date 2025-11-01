<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Area extends Model
{
    use HasFactory;

    protected $table = 'areas';

    protected $fillable = [
        'nombre',
        'responsable',
    ];

    public function ordenes(): BelongsToMany
    {
        return $this->belongsToMany(Orden::class, 'orden_area')
            ->withPivot('id', 'asignada_a', 'estado_parcial', 'seg_acumulados')
            ->withTimestamps();
    }
}