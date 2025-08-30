<?php

namespace App\Http\Controllers;

use App\Models\Quincena;
use App\Models\Distribucion;
use App\Services\FinancialService;
use Illuminate\Http\Request;

class QuincenaController extends Controller
{
    protected $financialService;
    
    public function __construct(FinancialService $financialService)
    {
        $this->financialService = $financialService;
    }
    public function index()
    {
        $quincenas = Quincena::with(['distribuciones', 'gastos'])->orderBy('fecha', 'desc')->paginate(10);
        return view('quincenas.index', compact('quincenas'));
    }

    public function create()
    {
        return view('quincenas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fecha' => 'required|date|unique:quincenas,fecha',
            'sueldo' => 'required|numeric|min:1'
        ]);

        $validated['restante'] = $validated['sueldo'];

        $quincena = Quincena::create($validated);
        $this->financialService->crearDistribucionesAutomaticas($quincena);

        return redirect()->route('quincenas.show', $quincena)->with('success', 'Quincena creada exitosamente');
    }

    public function show(Quincena $quincena)
    {
        $quincena->load(['distribuciones', 'gastos']);
        return view('quincenas.show', compact('quincena'));
    }

    public function edit(Quincena $quincena)
    {
        return view('quincenas.edit', compact('quincena'));
    }

    public function update(Request $request, Quincena $quincena)
    {
        $validated = $request->validate([
            'fecha' => 'required|date|unique:quincenas,fecha,' . $quincena->id,
            'sueldo' => 'required|numeric|min:1'
        ]);

        $diferenciaSueldo = $validated['sueldo'] - $quincena->sueldo;
        $validated['restante'] = $quincena->restante + $diferenciaSueldo;

        $quincena->update($validated);
        $this->financialService->recalcularDistribuciones($quincena, $validated['sueldo']);

        return redirect()->route('quincenas.show', $quincena)->with('success', 'Quincena actualizada exitosamente');
    }

    public function destroy(Quincena $quincena)
    {
        $quincena->delete();
        return redirect()->route('quincenas.index')->with('success', 'Quincena eliminada exitosamente');
    }
}
