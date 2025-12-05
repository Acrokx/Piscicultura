<!DOCTYPE html>
<html>
<head>
    <title>Reporte de Estanques</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Reporte de Estanques</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Área</th>
                <th>Tipo</th>
                <th>Capacidad Peces</th>
            </tr>
        </thead>
        <tbody>
            @foreach($estanques as $estanque)
            <tr>
                <td>{{ $estanque->id }}</td>
                <td>{{ $estanque->nombre }}</td>
                <td>{{ $estanque->area }}</td>
                <td>{{ $estanque->tipo }}</td>
                <td>{{ $estanque->capacidad_peces }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>