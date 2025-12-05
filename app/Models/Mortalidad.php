<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mortalidad extends Model
{
    use HasFactory;

    protected $table = 'mortalidades';

    protected $fillable = [
        'lote_id',
        'fecha',
        'cantidad_muertos',
        'causa',
    ];

    protected $casts = [
        'fecha' => 'date',
    ];

    public function lote()
    {
        return $this->belongsTo(Lote::class);
    }
}
