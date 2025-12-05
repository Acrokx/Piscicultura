<!DOCTYPE html>
<html>
<head>
    <title>Reporte de Especies</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Reporte de Especies</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Nombre Científico</th>
                <th>Tiempo de Cosecha</th>
            </tr>
        </thead>
        <tbody>
            @foreach($especies as $especie)
            <tr>
                <td>{{ $especie->id }}</td>
                <td>{{ $especie->nombre }}</td>
                <td>{{ $especie->nombre_cientifico }}</td>
                <td>{{ $especie->tiempo_cosecha }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>