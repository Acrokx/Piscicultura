<?php

namespace App\Http\Controllers;

use App\Models\Lote;
use Illuminate\Http\Request;
use OpenApi\Annotations as OA;

/**
 * @OA\Tag(
 *     name="Lotes",
 *     description="API Endpoints for Lotes"
 * )
 */
class LoteController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/lotes",
     *     summary="Get all lotes with filters",
     *     tags={"Lotes"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="especie_id",
     *         in="query",
     *         description="Filter by especie_id",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="estanque_id",
     *         in="query",
     *         description="Filter by estanque_id",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="List of lotes"
     *     )
     * )
     */
    public function index(Request $request)
    {
        $query = Lote::with('especie', 'estanque');

        if ($request->has('especie_id')) {
            $query->where('especie_id', $request->especie_id);
        }

        if ($request->has('estanque_id')) {
            $query->where('estanque_id', $request->estanque_id);
        }

        return response()->json($query->get(), 200);
    }

    /**
     * @OA\Post(
     *     path="/api/lotes",
     *     summary="Create a new lote",
     *     tags={"Lotes"},
     *     security={{"sanctum":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"especie_id","estanque_id","cantidad","fecha_ingreso"},
     *             @OA\Property(property="especie_id", type="integer"),
     *             @OA\Property(property="estanque_id", type="integer"),
     *             @OA\Property(property="cantidad", type="integer"),
     *             @OA\Property(property="fecha_ingreso", type="string", format="date")
     *         )
     *     ),
     *     @OA\Response(response=201, description="Lote created")
     * )
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'especie_id' => 'required|exists:especies,id',
            'estanque_id' => 'required|exists:estanques,id',
            'cantidad' => 'required|integer|min:1',
            'fecha_ingreso' => 'required|date',
        ]);

        return response()->json(Lote::create($data), 201);
    }

    /**
     * @OA\Get(
     *     path="/api/lotes/{lote}",
     *     summary="Get a specific lote",
     *     tags={"Lotes"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="lote",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Lote details"
     *     )
     * )
     */
    public function show(Lote $lote)
    {
        return response()->json($lote->load('especie', 'estanque'), 200);
    }

    /**
     * @OA\Put(
     *     path="/api/lotes/{lote}",
     *     summary="Update a lote",
     *     tags={"Lotes"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="lote",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"especie_id","estanque_id","cantidad","fecha_ingreso"},
     *             @OA\Property(property="especie_id", type="integer"),
     *             @OA\Property(property="estanque_id", type="integer"),
     *             @OA\Property(property="cantidad", type="integer"),
     *             @OA\Property(property="fecha_ingreso", type="string", format="date")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Lote updated")
     * )
     */
    public function update(Request $request, Lote $lote)
    {
        $data = $request->validate([
            'especie_id' => 'required|exists:especies,id',
            'estanque_id' => 'required|exists:estanques,id',
            'cantidad' => 'required|integer|min:1',
            'fecha_ingreso' => 'required|date',
        ]);

        $lote->update($data);
        return response()->json($lote->load('especie', 'estanque'), 200);
    }

    /**
     * @OA\Delete(
     *     path="/api/lotes/{lote}",
     *     summary="Delete a lote",
     *     tags={"Lotes"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="lote",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Lote deleted")
     * )
     */
    public function destroy(Lote $lote)
    {
        $lote->delete();
        return response()->json(['message' => 'Lote eliminado'], 200);
    }
}
