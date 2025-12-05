<!DOCTYPE html>
<html>
<head>
    <title>Reporte de Sensores</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Reporte de Sensores</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Estanque</th>
                <th>Tipo</th>
                <th>Valor</th>
                <th>Fecha Medición</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sensores as $sensor)
            <tr>
                <td>{{ $sensor->id }}</td>
                <td>{{ $sensor->estanque->nombre ?? 'N/A' }}</td>
                <td>{{ $sensor->tipo }}</td>
                <td>{{ $sensor->valor }}</td>
                <td>{{ $sensor->medido_at->format('d/m/Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>