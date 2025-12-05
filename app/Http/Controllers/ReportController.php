<?php

namespace App\Http\Controllers;

use App\Models\Estanque;
use App\Models\Especie;
use App\Models\Lote;
use App\Models\Sensor;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function exportEstanquesPdf()
    {
        $estanques = Estanque::all();
        $pdf = Pdf::loadView('reports.estanques', compact('estanques'));
        return $pdf->download('reporte_estanques.pdf');
    }

    public function exportEstanquesExcel()
    {
        return Excel::download(new \App\Exports\EstanquesExport, 'reporte_estanques.xlsx');
    }

    public function exportEspeciesPdf()
    {
        $especies = Especie::all();
        $pdf = Pdf::loadView('reports.especies', compact('especies'));
        return $pdf->download('reporte_especies.pdf');
    }

    public function exportEspeciesExcel()
    {
        return Excel::download(new \App\Exports\EspeciesExport, 'reporte_especies.xlsx');
    }

    public function exportLotesPdf()
    {
        $lotes = Lote::with('especie', 'estanque')->get();
        $pdf = Pdf::loadView('reports.lotes', compact('lotes'));
        return $pdf->download('reporte_lotes.pdf');
    }

    public function exportLotesExcel()
    {
        return Excel::download(new \App\Exports\LotesExport, 'reporte_lotes.xlsx');
    }

    public function exportSensoresPdf()
    {
        $sensores = Sensor::with('estanque')->get();
        $pdf = Pdf::loadView('reports.sensores', compact('sensores'));
        return $pdf->download('reporte_sensores.pdf');
    }

    public function exportSensoresExcel()
    {
        return Excel::download(new \App\Exports\SensoresExport, 'reporte_sensores.xlsx');
    }
}
