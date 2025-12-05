<?php

namespace App\Http\Controllers;

use App\Models\Lote;
use App\Models\Especie;
use App\Models\Estanque;
use Illuminate\Http\Request;

class LoteWebController extends Controller
{
    public function index()
    {
        $lotes = Lote::with('especie', 'estanque')->get();
        return view('lotes.index', compact('lotes'));
    }

    public function create()
    {
        $especies = Especie::all();
        $estanques = Estanque::all();
        return view('lotes.create', compact('especies', 'estanques'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'especie_id' => 'required|exists:especies,id',
            'estanque_id' => 'required|exists:estanques,id',
            'cantidad' => 'required|integer|min:1',
            'fecha_ingreso' => 'required|date',
        ]);

        Lote::create($request->all());

        return redirect()->route('lotes.index')->with('success', 'Lote creado exitosamente');
    }

    public function show(Lote $lote)
    {
        $lote->load('especie', 'estanque');
        return view('lotes.show', compact('lote'));
    }

    public function edit(Lote $lote)
    {
        $lote->load('especie', 'estanque');
        $especies = Especie::all();
        $estanques = Estanque::all();
        return view('lotes.edit', compact('lote', 'especies', 'estanques'));
    }

    public function update(Request $request, Lote $lote)
    {
        $request->validate([
            'especie_id' => 'required|exists:especies,id',
            'estanque_id' => 'required|exists:estanques,id',
            'cantidad' => 'required|integer|min:1',
            'fecha_ingreso' => 'required|date',
        ]);

        $lote->update($request->all());

        return redirect()->route('lotes.index')->with('success', 'Lote actualizado exitosamente');
    }

    public function destroy(Lote $lote)
    {
        $lote->delete();

        return redirect()->route('lotes.index')->with('success', 'Lote eliminado exitosamente');
    }
}
