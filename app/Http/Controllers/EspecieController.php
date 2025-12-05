<?php

namespace App\Http\Controllers;

use App\Models\Especie;
use Illuminate\Http\Request;
use OpenApi\Annotations as OA;

/**
 * @OA\Tag(
 *     name="Especies",
 *     description="API Endpoints for Especies"
 * )
 */
class EspecieController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/especies",
     *     summary="Get all especies with filters",
     *     tags={"Especies"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="nombre",
     *         in="query",
     *         description="Filter by nombre",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="List of especies"
     *     )
     * )
     */
    public function index(Request $request)
    {
        $query = Especie::query();

        if ($request->has('nombre')) {
            $query->where('nombre', 'like', '%' . $request->nombre . '%');
        }

        return response()->json($query->get(), 200);
    }

    /**
     * @OA\Post(
     *     path="/api/especies",
     *     summary="Create a new especie",
     *     tags={"Especies"},
     *     security={{"sanctum":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"nombre","nombre_cientifico","tiempo_cosecha"},
     *             @OA\Property(property="nombre", type="string"),
     *             @OA\Property(property="nombre_cientifico", type="string"),
     *             @OA\Property(property="tiempo_cosecha", type="integer")
     *         )
     *     ),
     *     @OA\Response(response=201, description="Especie created")
     * )
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'nombre_cientifico' => 'required|string|max:255',
            'tiempo_cosecha' => 'required|integer|min:1',
        ]);

        return response()->json(Especie::create($data), 201);
    }

    /**
     * @OA\Get(
     *     path="/api/especies/{especie}",
     *     summary="Get a specific especie",
     *     tags={"Especies"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="especie",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Especie details"
     *     )
     * )
     */
    public function show(Especie $especie)
    {
        return response()->json($especie, 200);
    }

    /**
     * @OA\Put(
     *     path="/api/especies/{especie}",
     *     summary="Update an especie",
     *     tags={"Especies"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="especie",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"nombre","nombre_cientifico","tiempo_cosecha"},
     *             @OA\Property(property="nombre", type="string"),
     *             @OA\Property(property="nombre_cientifico", type="string"),
     *             @OA\Property(property="tiempo_cosecha", type="integer")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Especie updated")
     * )
     */
    public function update(Request $request, Especie $especie)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'nombre_cientifico' => 'required|string|max:255',
            'tiempo_cosecha' => 'required|integer|min:1',
        ]);

        $especie->update($data);
        return response()->json($especie, 200);
    }

    /**
     * @OA\Delete(
     *     path="/api/especies/{especie}",
     *     summary="Delete an especie",
     *     tags={"Especies"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="especie",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Especie deleted")
     * )
     */
    public function destroy(Especie $especie)
    {
        $especie->delete();
        return response()->json(['message' => 'Especie eliminada'], 200);
    }
}
