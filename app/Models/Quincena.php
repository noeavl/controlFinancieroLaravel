<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quincena extends Model
{
    protected $fillable = [
        'fecha',
        'sueldo',
        'gastado',
        'restante'
    ];

    protected $casts = [
        'fecha' => 'date',
        'sueldo' => 'decimal:2',
        'gastado' => 'decimal:2',
        'restante' => 'decimal:2'
    ];

    public function distribuciones()
    {
        return $this->hasMany(Distribucion::class);
    }

    public function gastos()
    {
        return $this->hasMany(Gasto::class);
    }
    
    public function getPorcentajeGastadoAttribute()
    {
        return $this->sueldo > 0 ? ($this->gastado / $this->sueldo) * 100 : 0;
    }
    
    public function getEstadoAttribute()
    {
        $porcentaje = $this->porcentaje_gastado;
        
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
        $porcentaje = $this->porcentaje_gastado;
        
        if ($porcentaje < 50) {
            return 'success';
        } elseif ($porcentaje < 80) {
            return 'warning';
        } else {
            return 'danger';
        }
    }
}
