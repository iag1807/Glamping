<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Reservas</title>
    <link rel="stylesheet" href="{{ asset('css/style3.css') }}">

</head>
<body>
    <h1>Reservas</h1>
    <div class="container">
        @if ($reservas->isEmpty())
            <p>No hay reservas registradas.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Documento</th>
                        <th>Fecha Ingreso</th>
                        <th>Fecha Salida</th>
                        <th>Tipo Glamping</th>
                        <th>Estado</th>
                        <th>Fecha Reserva</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reservas as $reserva)
                        <tr>
                            <td>
                                <strong>{{ $reserva->cliente->nombres }} {{ $reserva->cliente->apellidos }}</strong><br>
                                <small>{{ $reserva->cliente->telefono }}</small>
                            </td>
                            <td>
                                {{ $reserva->cliente->tipo_documento }}: {{ $reserva->cliente->numero_documento }}
                            </td>
                            <td>{{ \Carbon\Carbon::parse($reserva->fecha_ingreso)->format('d/m/Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($reserva->fecha_salida)->format('d/m/Y') }}</td>
                            <td>{{ ucfirst($reserva->tipo_glamping) }}</td>
                            <td>
                                <span class="badge badge-{{ $reserva->estado }}">
                                    {{ ucfirst($reserva->estado) }}
                                </span>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($reserva->fecha_reserva)->format('d/m/Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
    <a href="/"><button type="button">Volver</button></a>
</body>
</html>
