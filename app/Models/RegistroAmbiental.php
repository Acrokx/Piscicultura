<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegistroAmbiental extends Model
{
    use HasFactory;

    protected $table = 'registros_ambientales';

    protected $fillable = [
        'estanque_id',
        'fecha',
        'ph',
        'oxigeno',
        'temperatura',
    ];

    protected $casts = [
        'fecha' => 'date',
    ];

    public function estanque()
    {
        return $this->belongsTo(Estanque::class);
    }
}
