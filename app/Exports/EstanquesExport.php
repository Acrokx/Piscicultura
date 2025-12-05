<?php

namespace App\Exports;

use App\Models\Estanque;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class EstanquesExport implements FromCollection, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Estanque::all();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nombre',
            'Área',
            'Tipo',
            'Capacidad Peces',
            'Fecha Creación',
        ];
    }
}
