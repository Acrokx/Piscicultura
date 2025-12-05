<?php

namespace App\Http\Controllers;

use App\Models\Estanque;
use Illuminate\Http\Request;

class EstanqueWebController extends Controller
{
    public function index()
    {
        $estanques = Estanque::all();
        return view('estanques.index', compact('estanques'));
    }

    public function create()
    {
        return view('estanques.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'area' => 'required|numeric|min:0',
            'tipo' => 'required|string|in:tierra,cemento,geomembrana',
            'capacidad_peces' => 'required|integer|min:1',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('estanques', 'public');
        }

        Estanque::create($data);

        return redirect()->route('estanques.index')->with('success', 'Estanque creado exitosamente');
    }

    public function show(Estanque $estanque)
    {
        return view('estanques.show', compact('estanque'));
    }

    public function edit(Estanque $estanque)
    {
        return view('estanques.edit', compact('estanque'));
    }

    public function update(Request $request, Estanque $estanque)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'area' => 'required|numeric|min:0',
            'tipo' => 'required|string|in:tierra,cemento,geomembrana',
            'capacidad_peces' => 'required|integer|min:1',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($estanque->photo) {
                \Storage::disk('public')->delete($estanque->photo);
            }
            $data['photo'] = $request->file('photo')->store('estanques', 'public');
        }

        $estanque->update($data);

        return redirect()->route('estanques.index')->with('success', 'Estanque actualizado exitosamente');
    }

    public function destroy(Estanque $estanque)
    {
        $estanque->delete();

        return redirect()->route('estanques.index')->with('success', 'Estanque eliminado exitosamente');
    }
}
