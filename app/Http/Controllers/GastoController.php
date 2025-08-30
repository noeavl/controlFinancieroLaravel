<?php

namespace App\Http\Controllers;

use App\Models\Gasto;
use App\Models\Quincena;
use App\Models\Distribucion;
use App\Services\FinancialService;
use Illuminate\Http\Request;

class GastoController extends Controller
{
    protected $financialService;
    
    public function __construct(FinancialService $financialService)
    {
        $this->financialService = $financialService;
    }
    public function index()
    {
        $gastos = Gasto::with(['quincena'])->orderBy('fecha', 'desc')->paginate(15);
        return view('gastos.index', compact('gastos'));
    }

    public function create()
    {
        $quincenas = Quincena::orderBy('fecha', 'desc')->get();
        $distribuciones = ['50%', '30%', '20%'];
        $tipos = ['Variable', 'Fijo'];
        
        return view('gastos.create', compact('quincenas', 'distribuciones', 'tipos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fecha' => 'required|date|before_or_equal:today',
            'quincena_id' => 'required|exists:quincenas,id',
            'concepto' => 'required|string|max:255',
            'distribucion' => 'required|string|in:50%,30%,20%',
            'monto' => 'required|numeric|min:0.01',
            'tipo' => 'required|in:Variable,Fijo'
        ]);
        
        if (!$this->financialService->validarSaldoSuficiente($validated['quincena_id'], $validated['monto'])) {
            return back()->withErrors(['monto' => 'El monto excede el saldo disponible de la quincena.'])->withInput();
        }

        $gasto = $this->financialService->crearGastoConActualizacion($validated);
        
        if (!$gasto) {
            return back()->withErrors(['error' => 'Error al registrar el gasto. Intenta nuevamente.'])->withInput();
        }

        return redirect()->route('gastos.index')->with('success', 'Gasto registrado exitosamente');
    }

    public function show(Gasto $gasto)
    {
        $gasto->load('quincena');
        return view('gastos.show', compact('gasto'));
    }

    public function edit(Gasto $gasto)
    {
        $quincenas = Quincena::orderBy('fecha', 'desc')->get();
        $distribuciones = ['50%', '30%', '20%'];
        $tipos = ['Variable', 'Fijo'];
        
        return view('gastos.edit', compact('gasto', 'quincenas', 'distribuciones', 'tipos'));
    }

    public function update(Request $request, Gasto $gasto)
    {
        $validated = $request->validate([
            'fecha' => 'required|date|before_or_equal:today',
            'quincena_id' => 'required|exists:quincenas,id',
            'concepto' => 'required|string|max:255',
            'distribucion' => 'required|string|in:50%,30%,20%',
            'monto' => 'required|numeric|min:0.01',
            'tipo' => 'required|in:Variable,Fijo'
        ]);

        $montoAnterior = $gasto->monto;
        $quincenaAnterior = $gasto->quincena_id;
        $distribucionAnterior = $gasto->distribucion;

        $quincenaVieja = Quincena::find($quincenaAnterior);
        $quincenaVieja->update([
            'gastado' => $quincenaVieja->gastado - $montoAnterior,
            'restante' => $quincenaVieja->restante + $montoAnterior
        ]);

        $distribucionVieja = Distribucion::where('quincena_id', $quincenaAnterior)
            ->where('distribucion', $distribucionAnterior)
            ->first();
        if ($distribucionVieja) {
            $distribucionVieja->update([
                'gastado' => $distribucionVieja->gastado - $montoAnterior,
                'restante' => $distribucionVieja->restante + $montoAnterior
            ]);
        }

        $gasto->update($validated);

        $quincenaNueva = Quincena::find($validated['quincena_id']);
        $quincenaNueva->update([
            'gastado' => $quincenaNueva->gastado + $validated['monto'],
            'restante' => $quincenaNueva->restante - $validated['monto']
        ]);

        $distribucionNueva = Distribucion::where('quincena_id', $validated['quincena_id'])
            ->where('distribucion', $validated['distribucion'])
            ->first();
        if ($distribucionNueva) {
            $distribucionNueva->update([
                'gastado' => $distribucionNueva->gastado + $validated['monto'],
                'restante' => $distribucionNueva->restante - $validated['monto']
            ]);
        }

        return redirect()->route('gastos.show', $gasto)->with('success', 'Gasto actualizado exitosamente');
    }

    public function destroy(Gasto $gasto)
    {
        if ($this->financialService->eliminarGastoConActualizacion($gasto)) {
            return redirect()->route('gastos.index')->with('success', 'Gasto eliminado exitosamente');
        } else {
            return redirect()->route('gastos.index')->with('error', 'Error al eliminar el gasto');
        }
    }

    public function gastosByQuincena(Quincena $quincena)
    {
        $gastos = $quincena->gastos()->orderBy('fecha', 'desc')->get();
        return view('gastos.by-quincena', compact('gastos', 'quincena'));
    }
}