<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;

class SensoresExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return \App\Models\Sensor::with('estanque')->get()->map(function ($sensor) {
            return [
                'ID' => $sensor->id,
                'Estanque' => $sensor->estanque->nombre ?? 'N/A',
                'Tipo' => $sensor->tipo,
                'Valor' => $sensor->valor,
                'Fecha Medición' => $sensor->medido_at->format('d/m/Y H:i'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Estanque',
            'Tipo',
            'Valor',
            'Fecha Medición',
        ];
    }
}
