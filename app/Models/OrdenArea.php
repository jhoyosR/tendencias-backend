<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrdenArea extends Pivot
{
    use HasFactory;

    protected $table = 'orden_area';

    public $incrementing = true;

    protected $fillable = [
        'orden_id',
        'area_id',
        'asignada_a',
        'estado_parcial',
        'seg_acumulados',
    ];

    public function orden(): BelongsTo
    {
        return $this->belongsTo(Orden::class);
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }
}