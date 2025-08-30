<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gasto extends Model
{
    protected $fillable = [
        'fecha',
        'quincena_id',
        'concepto',
        'distribucion',
        'monto',
        'tipo'
    ];

    protected $casts = [
        'fecha' => 'date',
        'monto' => 'decimal:2'
    ];

    public function quincena()
    {
        return $this->belongsTo(Quincena::class);
    }
}
