<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alimentacion extends Model
{
    use HasFactory;

    protected $table = 'alimentaciones';

    protected $fillable = [
        'lote_id',
        'fecha',
        'cantidad_alimento',
        'tipo_alimento',
    ];

    protected $casts = [
        'fecha' => 'date',
    ];

    public function lote()
    {
        return $this->belongsTo(Lote::class);
    }
}
