<?php

namespace App\Services;

use App\Models\Quincena;
use App\Models\Distribucion;
use App\Models\Gasto;
use Illuminate\Support\Facades\DB;

class FinancialService
{
    public function crearDistribucionesAutomaticas(Quincena $quincena)
    {
        $distribuciones = [
            ['distribucion' => '50%', 'porcentaje' => 0.50],
            ['distribucion' => '30%', 'porcentaje' => 0.30],
            ['distribucion' => '20%', 'porcentaje' => 0.20]
        ];

        foreach ($distribuciones as $dist) {
            $total = $quincena->sueldo * $dist['porcentaje'];
            
            Distribucion::create([
                'distribucion' => $dist['distribucion'],
                'quincena_id' => $quincena->id,
                'total' => $total,
                'gastado' => 0,
                'restante' => $total
            ]);
        }
    }

    public function actualizarSaldosQuincena(Quincena $quincena, float $montoGasto, string $operacion = 'sumar')
    {
        $multiplicador = $operacion === 'sumar' ? 1 : -1;
        
        $quincena->update([
            'gastado' => $quincena->gastado + ($montoGasto * $multiplicador),
            'restante' => $quincena->restante - ($montoGasto * $multiplicador)
        ]);
    }

    public function actualizarSaldosDistribucion(int $quincenaId, string $nombreDistribucion, float $montoGasto, string $operacion = 'sumar')
    {
        $distribucion = Distribucion::where('quincena_id', $quincenaId)
            ->where('distribucion', $nombreDistribucion)
            ->first();

        if ($distribucion) {
            $multiplicador = $operacion === 'sumar' ? 1 : -1;
            
            $distribucion->update([
                'gastado' => $distribucion->gastado + ($montoGasto * $multiplicador),
                'restante' => $distribucion->restante - ($montoGasto * $multiplicador)
            ]);
        }
    }

    public function recalcularDistribuciones(Quincena $quincena, float $nuevoSueldo)
    {
        $distribuciones = $quincena->distribuciones;
        
        foreach ($distribuciones as $distribucion) {
            $porcentaje = floatval(rtrim($distribucion->distribucion, '%')) / 100;
            $nuevoTotal = $nuevoSueldo * $porcentaje;
            $diferencia = $nuevoTotal - $distribucion->total;
            
            $distribucion->update([
                'total' => $nuevoTotal,
                'restante' => $distribucion->restante + $diferencia
            ]);
        }
    }

    public function validarSaldoSuficiente(int $quincenaId, float $monto): bool
    {
        $quincena = Quincena::find($quincenaId);
        return $quincena && $quincena->restante >= $monto;
    }

    public function obtenerEstadisticasGenerales(): array
    {
        return [
            'total_quincenas' => Quincena::count(),
            'total_gastado' => Gasto::sum('monto'),
            'total_sueldo' => Quincena::sum('sueldo'),
            'promedio_gasto_por_quincena' => $this->promedioGastoPorQuincena(),
            'quincena_mas_gastadora' => $this->quincenaMasGastadora(),
            'distribucion_mas_usada' => $this->distribucionMasUsada()
        ];
    }

    private function promedioGastoPorQuincena(): float
    {
        $totalQuincenas = Quincena::count();
        $totalGastado = Gasto::sum('monto');
        
        return $totalQuincenas > 0 ? $totalGastado / $totalQuincenas : 0;
    }

    private function quincenaMasGastadora(): ?Quincena
    {
        return Quincena::orderBy('gastado', 'desc')->first();
    }

    private function distribucionMasUsada(): ?string
    {
        $distribucion = Gasto::selectRaw('distribucion, COUNT(*) as total')
            ->groupBy('distribucion')
            ->orderBy('total', 'desc')
            ->first();

        return $distribucion ? $distribucion->distribucion : null;
    }

    public function eliminarGastoConActualizacion(Gasto $gasto): bool
    {
        try {
            DB::beginTransaction();

            $this->actualizarSaldosQuincena($gasto->quincena, $gasto->monto, 'restar');
            $this->actualizarSaldosDistribucion($gasto->quincena_id, $gasto->distribucion, $gasto->monto, 'restar');
            
            $gasto->delete();

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollback();
            return false;
        }
    }

    public function crearGastoConActualizacion(array $datosGasto): ?Gasto
    {
        try {
            DB::beginTransaction();

            $gasto = Gasto::create($datosGasto);
            
            $quincena = Quincena::find($datosGasto['quincena_id']);
            $this->actualizarSaldosQuincena($quincena, $datosGasto['monto'], 'sumar');
            $this->actualizarSaldosDistribucion($datosGasto['quincena_id'], $datosGasto['distribucion'], $datosGasto['monto'], 'sumar');

            DB::commit();
            return $gasto;
        } catch (\Exception $e) {
            DB::rollback();
            return null;
        }
    }
}