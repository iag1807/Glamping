<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Cliente</title>
    <link rel="stylesheet" href="{{ asset('css/style2.css') }}">
    <style>
        .error-message { color: red; font-size: 0.9em; margin-top: 5px; }
        .success-message { color: green; font-size: 1em; margin: 10px 0; }
        .alert { padding: 10px; margin: 10px 0; border-radius: 4px; }
        .alert-success { background-color: #d4edda; color: #155724; }
        .alert-error { background-color: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <form action="{{ route('cliente.store') }}" method="POST">
        @csrf
        <h1>Registrar Cliente</h1><br>
        <div class="container">
            <label for="nombres">Nombres:</label>
            <input type="text" id="nombres" name="nombres" value="{{ old('nombres') }}" required><br>
            @error('nombres')
                <span class="error-message">{{ $message }}</span>
            @enderror

            <label for="apellidos">Apellidos:</label>
            <input type="text" id="apellidos" name="apellidos" value="{{ old('apellidos') }}" required><br>
            @error('apellidos')
                <span class="error-message">{{ $message }}</span>
            @enderror

            <label for="tipo_documento">Tipo de Documento:</label>
            <select id="tipo_documento" name="tipo_documento" required>
                <option value="">Seleccione tipo</option>
                <option value="cedula" {{ old('tipo_documento') == 'cedula' ? 'selected' : '' }}>Cédula</option>
                <option value="pasaporte" {{ old('tipo_documento') == 'pasaporte' ? 'selected' : '' }}>Pasaporte</option>
                <option value="tarjeta_identidad" {{ old('tipo_documento') == 'tarjeta_identidad' ? 'selected' : '' }}>Tarjeta de Identidad</option>
            </select><br>
            @error('tipo_documento')
                <span class="error-message">{{ $message }}</span>
            @enderror

            <label for="numero_documento">Número de Documento:</label>
            <input type="text" id="numero_documento" name="numero_documento" value="{{ old('numero_documento') }}" required><br>
            @error('numero_documento')
                <span class="error-message">{{ $message }}</span>
            @enderror

            <label for="telefono">Teléfono:</label>
            <input type="text" id="telefono" name="telefono" value="{{ old('telefono') }}" required><br>
            @error('telefono')
                <span class="error-message">{{ $message }}</span>
            @enderror

            <label for="direccion">Dirección:</label>
            <input type="text" id="direccion" name="direccion" value="{{ old('direccion') }}" required><br>
            @error('direccion')
                <span class="error-message">{{ $message }}</span>
            @enderror

            <label for="genero">Género:</label>
            <select id="genero" name="genero" required>
                <option value="">Seleccione género</option>
                <option value="masculino" {{ old('genero') == 'masculino' ? 'selected' : '' }}>Masculino</option>
                <option value="femenino" {{ old('genero') == 'femenino' ? 'selected' : '' }}>Femenino</option>
                <option value="otro" {{ old('genero') == 'otro' ? 'selected' : '' }}>Otro</option>
            </select><br>
            @error('genero')
                <span class="error-message">{{ $message }}</span>
            @enderror

            <input type="submit" value="Registrar"><br><br>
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
