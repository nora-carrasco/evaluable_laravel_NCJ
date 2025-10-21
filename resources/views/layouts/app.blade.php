<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'AE_NCJ')</title>  <!-- Título dinámico -->
</head>
<body>
    <header>
        <h1>Encabezado de la App - AE_NCJ</h1>  <!-- Header fijo -->
    </header>

    <main>
        @yield('content')  <!-- Contenido dinámico de vistas hijas -->
    </main>

    <footer>
        <p>Pie de página - Derechos reservados 2025</p>  <!-- Footer fijo -->
    </footer>
</body>
</html>