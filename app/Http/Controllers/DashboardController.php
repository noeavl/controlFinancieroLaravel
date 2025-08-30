<?php

namespace App\Http\Controllers;

use App\Models\Quincena;
use App\Models\Gasto;
use App\Models\Distribucion;

class DashboardController extends Controller
{
    public function index()
    {
        $quincenaActual = Quincena::with(['distribuciones', 'gastos'])
            ->orderBy('fecha', 'desc')
            ->first();
            
        $totalQuincenas = Quincena::count();
        $totalGastado = Gasto::sum('monto');
        $promedioGasto = $totalQuincenas > 0 ? $totalGastado / $totalQuincenas : 0;
        
        $gastosPorTipo = Gasto::selectRaw('tipo, SUM(monto) as total')
            ->groupBy('tipo')
            ->pluck('total', 'tipo');
            
        $gastosPorDistribucion = Gasto::selectRaw('distribucion, SUM(monto) as total')
            ->groupBy('distribucion')
            ->pluck('total', 'distribucion');

        return view('dashboard', compact(
            'quincenaActual',
            'totalQuincenas', 
            'totalGastado',
            'promedioGasto',
            'gastosPorTipo',
            'gastosPorDistribucion'
        ));
    }
}
