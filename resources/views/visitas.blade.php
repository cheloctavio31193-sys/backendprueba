<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fb;
            color: #1f2937;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.08);
        }

        h1 {
            margin-top: 0;
            color: #2563eb;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }

        th, td {
            border: 1px solid #e5e7eb;
            padding: 10px 12px;
            text-align: left;
        }

        th {
            background: #eff6ff;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Visitas registradas</h1>
        <p>Aquí puedes ver un listado de visitas de ejemplo.</p>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Usuario</th>
                    <th>Fecha</th>
                    <th>Detalle</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($visitas as $visita)
                    <tr>
                        <td>{{ $visita['id'] }}</td>
                        <td>{{ $visita['usuario'] }}</td>
                        <td>{{ $visita['fecha'] }}</td>
                        <td>{{ $visita['detalle'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">No hay visitas registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
