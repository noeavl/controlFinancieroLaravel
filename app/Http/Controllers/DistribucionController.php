<?php

namespace App\Http\Controllers;

use App\Models\Distribucion;
use App\Models\Quincena;
use Illuminate\Http\Request;

class DistribucionController extends Controller
{
    public function index()
    {
        $distribuciones = Distribucion::with('quincena')->orderBy('created_at', 'desc')->paginate(15);
        return view('distribuciones.index', compact('distribuciones'));
    }

    public function show(Distribucion $distribucion)
    {
        $distribucion->load('quincena');
        return view('distribuciones.show', compact('distribucion'));
    }

    public function edit(Distribucion $distribucion)
    {
        return view('distribuciones.edit', compact('distribucion'));
    }

    public function update(Request $request, Distribucion $distribucion)
    {
        $validated = $request->validate([
            'total' => 'required|numeric|min:0'
        ]);

        $diferencia = $validated['total'] - $distribucion->total;
        $validated['restante'] = $distribucion->restante + $diferencia;

        $distribucion->update($validated);

        return redirect()->route('distribuciones.show', $distribucion)
            ->with('success', 'Distribución actualizada exitosamente');
    }

    public function distribucionesByQuincena(Quincena $quincena)
    {
        $distribuciones = $quincena->distribuciones;
        return view('distribuciones.by-quincena', compact('distribuciones', 'quincena'));
    }
}