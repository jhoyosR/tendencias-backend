<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Orden extends Model
{
    use HasFactory;

    protected $table = 'ordenes';

    protected $fillable = [
        'titulo',
        'descripcion',
        'creador',
        'estado_global',
    ];

    public function areas(): BelongsToMany
    {
        return $this->belongsToMany(Area::class, 'orden_area')
            ->withPivot('id', 'asignada_a', 'estado_parcial', 'seg_acumulados')
            ->withTimestamps();
    }

    public function historial(): HasMany
    {
        return $this->hasMany(Historial::class);
    }
}