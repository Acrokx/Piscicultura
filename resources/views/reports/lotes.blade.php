<!DOCTYPE html>
<html>
<head>
    <title>Reporte de Lotes</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Reporte de Lotes</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Especie</th>
                <th>Estanque</th>
                <th>Cantidad</th>
                <th>Fecha Ingreso</th>
            </tr>
        </thead>
        <tbody>
            @foreach($lotes as $lote)
            <tr>
                <td>{{ $lote->id }}</td>
                <td>{{ $lote->especie->nombre ?? 'N/A' }}</td>
                <td>{{ $lote->estanque->nombre ?? 'N/A' }}</td>
                <td>{{ $lote->cantidad }}</td>
                <td>{{ $lote->fecha_ingreso->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>