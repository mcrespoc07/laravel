<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Blog2 Laravel</title>
    {{-- Carga la hoja de estilos de Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Carga archivo CSS personalizado desde la carpeta public/css --}}
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">
</head>
<body>
     {{-- BARRA DE NAVEGACIÓN --}}
    <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
        <div class="container">
            {{-- Enlace al Home que lleva a la lista de posts --}}
            <a class="navbar-brand" href="{{ route('posts.index') }}">Blog2</a>
            <a class="btn btn-primary" href="{{ route('posts.create') }}">Crear Post</a>
        </div>
    </nav>

    {{-- CONTENIDO PRINCIPAL --}}
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        {{-- Marcador de posición para insertar el contenido de las vistas --}}
        @yield('content')
    </div>
</body>
</html>
