<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sensor extends Model
{
    use HasFactory;

    protected $fillable = [
        'estanque_id',
        'tipo',
        'valor',
        'medido_at',
    ];

    protected $casts = [
        'medido_at' => 'datetime',
    ];

    public function estanque()
    {
        return $this->belongsTo(Estanque::class);
    }
}