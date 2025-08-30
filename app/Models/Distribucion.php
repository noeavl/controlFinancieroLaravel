<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Distribucion extends Model
{
    protected $table = 'distribuciones';
    
    protected $fillable = [
        'distribucion',
        'quincena_id',
        'total',
        'gastado',
        'restante'
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'gastado' => 'decimal:2',
        'restante' => 'decimal:2'
    ];

    public function quincena()
    {
        return $this->belongsTo(Quincena::class);
    }
    
    public function getPorcentajeUsadoAttribute()
    {
        return $this->total > 0 ? ($this->gastado / $this->total) * 100 : 0;
    }
    
    public function getEstadoAttribute()
    {
        if ($this->restante < 0) {
            return 'Excedido';
        }
        
        $porcentaje = $this->porcentaje_usado;
        
        if ($porcentaje < 50) {
            return 'Saludable';
        } elseif ($porcentaje < 80) {
            return 'Alerta';
        } else {
            return 'Crítico';
        }
    }
    
    public function getEstadoColorAttribute()
    {
        if ($this->restante < 0) {
            return 'danger';
        }
        
        $porcentaje = $this->porcentaje_usado;
        
        if ($porcentaje < 50) {
            return 'success';
        } elseif ($porcentaje < 80) {
            return 'warning';
        } else {
            return 'danger';
        }
    }
}
