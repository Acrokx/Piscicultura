<?php

namespace App\Http\Controllers;

use App\Models\Sensor;
use Illuminate\Http\Request;

class SensorController extends Controller
{
    public function index(Request $request)
    {
        $query = Sensor::with('estanque');

        if ($request->has('estanque_id')) {
            $query->where('estanque_id', $request->estanque_id);
        }

        if ($request->has('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        return response()->json($query->get(), 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'estanque_id' => 'required|exists:estanques,id',
            'tipo' => 'required|string',
            'valor' => 'required|numeric',
            'medido_at' => 'nullable|date',
        ]);

        if (!isset($data['medido_at'])) {
            $data['medido_at'] = now();
        }

        return response()->json(Sensor::create($data), 201);
    }

    public function show(Sensor $sensor)
    {
        return response()->json($sensor->load('estanque'), 200);
    }

    public function update(Request $request, Sensor $sensor)
    {
        $data = $request->validate([
            'estanque_id' => 'required|exists:estanques,id',
            'tipo' => 'required|string',
            'valor' => 'required|numeric',
            'medido_at' => 'required|date',
        ]);

        $sensor->update($data);
        return response()->json($sensor->load('estanque'), 200);
    }

    public function destroy(Sensor $sensor)
    {
        $sensor->delete();
        return response()->json(['message' => 'Sensor eliminado'], 200);
    }
}
