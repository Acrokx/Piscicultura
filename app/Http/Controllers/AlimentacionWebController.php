<?php

namespace App\Http\Controllers;

use App\Models\Alimentacion;
use App\Models\Lote;
use Illuminate\Http\Request;

class AlimentacionWebController extends Controller
{
    public function index(Request $request)
    {
        $query = Alimentacion::with('lote');

        if ($request->has('fecha')) {
            $query->where('fecha', $request->fecha);
        }

        $alimentaciones = $query->get();
        $totalAlimento = Alimentacion::sum('cantidad_alimento');

        return view('alimentaciones.index', compact('alimentaciones', 'totalAlimento'));
    }

    public function create()
    {
        $lotes = Lote::all();
        return view('alimentaciones.create', compact('lotes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'lote_id' => 'required|exists:lotes,id',
            'fecha' => 'required|date',
            'cantidad_alimento' => 'required|numeric|min:0',
            'tipo_alimento' => 'required|string',
        ]);

        Alimentacion::create($request->all());

        return redirect()->route('alimentaciones.index')->with('success', 'Alimentación registrada exitosamente');
    }

    public function show(Alimentacion $alimentacion)
    {
        $alimentacion->load('lote');
        return view('alimentaciones.show', compact('alimentacion'));
    }

    public function edit(Alimentacion $alimentacion)
    {
        $alimentacion->load('lote');
        $lotes = Lote::all();
        return view('alimentaciones.edit', compact('alimentacion', 'lotes'));
    }

    public function update(Request $request, Alimentacion $alimentacion)
    {
        $request->validate([
            'lote_id' => 'required|exists:lotes,id',
            'fecha' => 'required|date',
            'cantidad_alimento' => 'required|numeric|min:0',
            'tipo_alimento' => 'required|string',
        ]);

        $alimentacion->update($request->all());

        return redirect()->route('alimentaciones.index')->with('success', 'Alimentación actualizada exitosamente');
    }

    public function destroy(Alimentacion $alimentacion)
    {
        $alimentacion->delete();

        return redirect()->route('alimentaciones.index')->with('success', 'Alimentación eliminada exitosamente');
    }
}
