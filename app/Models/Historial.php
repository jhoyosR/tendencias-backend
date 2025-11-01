<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Historial extends Model
{
    use HasFactory;

    protected $table = 'historial';

    protected $fillable = [
        'orden_id',
        'evento',
        'detalle',
        'estado_global',
        'actor',
    ];

    public function orden(): BelongsTo
    {
        return $this->belongsTo(Orden::class);
    }
}