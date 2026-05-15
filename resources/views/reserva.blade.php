<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Reserva</title>
    <link rel="stylesheet" href="{{ asset('css/style2.css') }}">
    <style>
        .error-message { color: red; font-size: 0.9em; margin-top: 5px; }
        .alert { padding: 10px; margin: 10px 0; border-radius: 4px; }
        .alert-success { background-color: #d4edda; color: #155724; }
        .alert-error { background-color: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <form action="{{ route('reserva.store') }}" method="POST">
        @csrf
        <h1>Crear Reserva</h1>
        
        <div class="container">
            <label for="cliente_id">Cliente</label>
            <select name="cliente_id" id="cliente_id" required>
                <option value="">Seleccione un cliente</option>
                @foreach ($clientes as $cliente)
                    <option value="{{ $cliente->id }}" {{ old('cliente_id') == $cliente->id ? 'selected' : '' }}>
                        {{ $cliente->nombres }} {{ $cliente->apellidos }}
                    </option>
                @endforeach
            </select><br>
            @error('cliente_id')
                <span class="error-message">{{ $message }}</span>
            @enderror

            <label for="fecha_ingreso">Fecha de ingreso</label>
            <input type="date" name="fecha_ingreso" id="fecha_ingreso" value="{{ old('fecha_ingreso') }}" required><br>
            @error('fecha_ingreso')
                <span class="error-message">{{ $message }}</span>
            @enderror

            <label for="fecha_salida">Fecha de salida</label>
            <input type="date" name="fecha_salida" id="fecha_salida" value="{{ old('fecha_salida') }}" required><br>
            @error('fecha_salida')
                <span class="error-message">{{ $message }}</span>
            @enderror

            <label for="tipo_glamping">Tipo de glamping</label>
            <select name="tipo_glamping" id="tipo_glamping" required>
                <option value="">Seleccione tipo</option>
                <option value="cabaña" {{ old('tipo_glamping') == 'cabaña' ? 'selected' : '' }}>Cabaña</option>
                <option value="burbuja" {{ old('tipo_glamping') == 'burbuja' ? 'selected' : '' }}>Burbuja</option>
                <option value="domo" {{ old('tipo_glamping') == 'domo' ? 'selected' : '' }}>Domo</option>
            </select><br>
            @error('tipo_glamping')
                <span class="error-message">{{ $message }}</span>
            @enderror

            <label for="estado">Estado</label>
            <select name="estado" id="estado" required>
                <option value="">Seleccione estado</option>
                <option value="pendiente" {{ old('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                <option value="confirmada" {{ old('estado') == 'confirmada' ? 'selected' : '' }}>Confirmada</option>
                <option value="cancelada" {{ old('estado') == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
            </select><br>
            @error('estado')
                <span class="error-message">{{ $message }}</span>
            @enderror

            <input type="submit" value="Crear Reserva"><br><br>
        </div>

        @if ($message = session('success'))
        <div class="alert alert-success">{{ $message }}</div>
        @endif

        @if ($message = session('error'))
        <div class="alert alert-error">{{ $message }}</div>
        @endif
    </form>
    <button><a href="/">Volver</a></button>
</body>
</html>
