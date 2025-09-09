<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Planta extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'parte_usada',
        'uso_medicinal',
        'uso_comestible',
        'tipo_id',
        'imagen',
    ];

    public function tipo()
    {
        return $this->belongsTo(Tipo::class);
    }
}
