<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;

class LotesExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return \App\Models\Lote::with('especie', 'estanque')->get()->map(function ($lote) {
            return [
                'ID' => $lote->id,
                'Especie' => $lote->especie->nombre ?? 'N/A',
                'Estanque' => $lote->estanque->nombre ?? 'N/A',
                'Cantidad' => $lote->cantidad,
                'Fecha Ingreso' => $lote->fecha_ingreso->format('d/m/Y'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Especie',
            'Estanque',
            'Cantidad',
            'Fecha Ingreso',
        ];
    }
}
