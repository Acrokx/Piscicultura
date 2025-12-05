<?php

namespace App\Http\Controllers;

use App\Models\Estanque;
use Illuminate\Http\Request;
use OpenApi\Annotations as OA;

/**
 * @OA\Tag(
 *     name="Estanques",
 *     description="API Endpoints for Estanques"
 * )
 */
class EstanqueController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/estanques",
     *     summary="Get all estanques with filters",
     *     tags={"Estanques"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="nombre",
     *         in="query",
     *         description="Filter by nombre",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="tipo",
     *         in="query",
     *         description="Filter by tipo",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="List of estanques"
     *     )
     * )
     */
    public function index(Request $request)
    {
        $query = Estanque::query();

        if ($request->has('nombre')) {
            $query->where('nombre', 'like', '%' . $request->nombre . '%');
        }

        if ($request->has('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        return response()->json($query->get(), 200);
    }

    /**
     * @OA\Post(
     *     path="/api/estanques",
     *     summary="Create a new estanque",
     *     tags={"Estanques"},
     *     security={{"sanctum":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 required={"nombre","area","tipo","capacidad_peces"},
     *                 @OA\Property(property="nombre", type="string"),
     *                 @OA\Property(property="area", type="number"),
     *                 @OA\Property(property="tipo", type="string"),
     *                 @OA\Property(property="capacidad_peces", type="integer"),
     *                 @OA\Property(property="photo", type="string", format="binary", description="Photo file")
     *             )
     *         )
     *     ),
     *     @OA\Response(response=201, description="Estanque created")
     * )
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'area' => 'required|numeric|min:0',
            'tipo' => 'required|string|in:tierra,cemento,geomembrana',
            'capacidad_peces' => 'required|integer|min:1',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('estanques', 'public');
        }

        return response()->json(Estanque::create($data), 201);
    }

    /**
     * @OA\Get(
     *     path="/api/estanques/{estanque}",
     *     summary="Get a specific estanque",
     *     tags={"Estanques"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="estanque",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Estanque details"
     *     )
     * )
     */
    public function show(Estanque $estanque)
    {
        return response()->json($estanque, 200);
    }

    /**
     * @OA\Put(
     *     path="/api/estanques/{estanque}",
     *     summary="Update an estanque",
     *     tags={"Estanques"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="estanque",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 required={"nombre","area","tipo","capacidad_peces"},
     *                 @OA\Property(property="nombre", type="string"),
     *                 @OA\Property(property="area", type="number"),
     *                 @OA\Property(property="tipo", type="string"),
     *                 @OA\Property(property="capacidad_peces", type="integer"),
     *                 @OA\Property(property="photo", type="string", format="binary", description="Photo file")
     *             )
     *         )
     *     ),
     *     @OA\Response(response=200, description="Estanque updated")
     * )
     */
    public function update(Request $request, Estanque $estanque)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'area' => 'required|numeric|min:0',
            'tipo' => 'required|string|in:tierra,cemento,geomembrana',
            'capacidad_peces' => 'required|integer|min:1',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($estanque->photo) {
                \Storage::disk('public')->delete($estanque->photo);
            }
            $data['photo'] = $request->file('photo')->store('estanques', 'public');
        }

        $estanque->update($data);
        return response()->json($estanque, 200);
    }

    /**
     * @OA\Delete(
     *     path="/api/estanques/{estanque}",
     *     summary="Delete an estanque",
     *     tags={"Estanques"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="estanque",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Estanque deleted")
     * )
     */
    public function destroy(Estanque $estanque)
    {
        $estanque->delete();
        return response()->json(['message' => 'Estanque eliminado'], 200);
    }
}
