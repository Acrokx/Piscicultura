<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;

class EspeciesExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return \App\Models\Especie::all();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nombre',
            'Nombre Científico',
            'Tiempo de Cosecha',
            'Fecha Creación',
        ];
    }
}
