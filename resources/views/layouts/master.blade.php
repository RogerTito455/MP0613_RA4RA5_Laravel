<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Películas')</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>

<body class="bg-light d-flex flex-column min-vh-100">

    <header class="bg-dark text-white mb-4">
        @section('header')
        <nav class="navbar navbar-dark container">
            <a class="navbar-brand font-weight-bold" href="{{ url('/') }}">🎬 Films</a>
            <a class="btn btn-outline-light btn-sm" href="{{ route('listFilms') }}">Ver todas</a>
        </nav>
        <div class="container pb-4 d-flex align-items-center">
            <a href="{{ url('/') }}">
                <img src="{{ asset('img/header.jpg') }}" alt="Cabecera" class="img-fluid rounded shadow" style="max-height: 140px">
            </a>
            <div class="ml-4 d-none d-md-block">
                <h1 class="display-4 mb-0">Películas</h1>
                <p class="lead text-white-50 mb-0">Nuestro repositorio de cine</p>
            </div>
        </div>
        @show
    </header>

    <main class="container flex-grow-1">
        @yield('content')
    </main>

    <footer class="bg-dark text-white-50 mt-5">
        @section('footer')
        <div class="container py-4 text-center">
            <img src="{{ asset('img/footer.jpg') }}" alt="Pie de página" class="img-fluid rounded mb-3">
            <p class="small mb-0">DAW2 · MP0613 Desarrollo web en entorno servidor · Pr45</p>
        </div>
        @show
    </footer>

</body>

</html>
