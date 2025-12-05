<?php

namespace App\Http\Controllers;

use App\Models\Alimentacion;
use App\Models\Estanque;
use App\Models\Especie;
use App\Models\Lote;
use App\Models\Mortalidad;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function stats()
    {
        return response()->json([
            'total_estanques' => Estanque::count(),
            'total_especies' => Especie::count(),
            'total_lotes' => Lote::count(),
            'estanques_por_tipo' => Estanque::selectRaw('tipo, count(*) as count')->groupBy('tipo')->get(),
            'lotes_recientes' => Lote::with('especie', 'estanque')->latest()->take(5)->get(),
        ]);
    }

    public function webIndex()
    {
        $totalAlimentacion = Alimentacion::sum('cantidad_alimento');
        $totalMortalidad = Mortalidad::sum('cantidad_muertos');
        $totalLotes = Lote::sum('cantidad');

        $promedioAlimentacionSemanal = 0;
        if ($totalAlimentacion > 0) {
            $firstDate = Alimentacion::min('fecha');
            $lastDate = Alimentacion::max('fecha');
            if ($firstDate && $lastDate) {
                $weeks = Carbon::parse($firstDate)->diffInWeeks(Carbon::parse($lastDate)) + 1;
                $promedioAlimentacionSemanal = $totalAlimentacion / $weeks;
            }
        }

        $porcentajeMortalidad = $totalLotes > 0 ? ($totalMortalidad / $totalLotes) * 100 : 0;

        $fcr = 0; // Simplificado: total alimento / total lotes
        if ($totalLotes > 0) {
            $fcr = $totalAlimentacion / $totalLotes;
        }

        $stats = [
            'total_estanques' => Estanque::count(),
            'total_especies' => Especie::count(),
            'total_lotes' => Lote::count(),
            'total_alimentacion' => $totalAlimentacion,
            'promedio_alimentacion_semanal' => round($promedioAlimentacionSemanal, 2),
            'porcentaje_mortalidad' => round($porcentajeMortalidad, 2),
            'fcr' => round($fcr, 2),
            'estanques_por_tipo' => Estanque::selectRaw('tipo, count(*) as count')->groupBy('tipo')->get()->toArray(),
            'lotes_recientes' => Lote::with('especie', 'estanque')->latest()->take(5)->get()->toArray(),
        ];

        return view('dashboard', compact('stats'));
    }

    /**
     * @OA\Get(
     *     path="/api/dashboard/chart-data",
     *     summary="Get chart data for dashboard",
     *     tags={"Dashboard"},
     *     security={{"sanctum":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Chart data"
     *     )
     * )
     */
    public function chartData()
    {
        // Datos para gráfica de alimentación semanal
        $alimentacionSemanal = Alimentacion::selectRaw('WEEK(fecha) as semana, SUM(cantidad_alimento) as total')
            ->groupBy('semana')
            ->orderBy('semana')
            ->get();

        // Datos para gráfica de mortalidad por lote
        $mortalidadPorLote = Mortalidad::with('lote.especie')
            ->selectRaw('lote_id, SUM(cantidad_muertos) as total_muertos')
            ->groupBy('lote_id')
            ->get()
            ->map(function ($item) {
                return [
                    'lote' => $item->lote->especie->nombre . ' - Lote ' . $item->lote->id,
                    'muertos' => $item->total_muertos,
                ];
            });

        // Datos para gráfica de FCR por lote (simplificado)
        $fcrPorLote = Lote::with('especie')
            ->get()
            ->map(function ($lote) {
                $alimentacion = Alimentacion::where('lote_id', $lote->id)->sum('cantidad_alimento');
                $fcr = $lote->cantidad > 0 ? $alimentacion / $lote->cantidad : 0;
                return [
                    'lote' => $lote->especie->nombre . ' - Lote ' . $lote->id,
                    'fcr' => round($fcr, 2),
                ];
            });

        return response()->json([
            'alimentacion_semanal' => $alimentacionSemanal,
            'mortalidad_por_lote' => $mortalidadPorLote,
            'fcr_por_lote' => $fcrPorLote,
        ]);
    }
}
