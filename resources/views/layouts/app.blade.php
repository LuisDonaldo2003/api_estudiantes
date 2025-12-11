<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Clientes')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body{padding:20px}</style>
</head>
<body>
<div class="container">
    <h1 class="mb-4">@yield('heading', 'Gestión de Estudiantes')</h1>

    @if(session('status'))
        <div class="alert alert-info">{{ session('status') }}</div>
    @endif

    @yield('content')
</div>
</body>
</html>
