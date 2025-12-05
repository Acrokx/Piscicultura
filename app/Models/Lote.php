<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lote extends Model
{
    use HasFactory;

    protected $fillable = [
        'especie_id',
        'estanque_id',
        'cantidad',
        'fecha_ingreso',
    ];

    protected $casts = [
        'fecha_ingreso' => 'date',
    ];

    public function especie()
    {
        return $this->belongsTo(Especie::class);
    }

    public function estanque()
    {
        return $this->belongsTo(Estanque::class);
    }
}
