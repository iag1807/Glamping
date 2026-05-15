<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>Sistema de gestión de reservas de glamping</h1><br>
    <a href="{{ route('Cliente') }}"><button>Registrar cliente</button></a>
    <a href="{{ route('Reserva') }}"><button>Crear una reserva</button></a>
    <a href="{{ route('VerReservas') }}"><button>Ver reservas</button></a>
</body>
</html>