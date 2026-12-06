@extends('layouts.master')

@section('title', 'Lista de Películas')

@section('header')
    @parent
@endsection

@section('footer')
    @parent
@endsection

@section('content')

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-md-5 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-dark text-white">
                    <h2 class="h5 mb-0">Lista de Películas</h2>
                </div>
                <div class="list-group list-group-flush">
                    <a class="list-group-item list-group-item-action" href="{{ route('oldFilms') }}">Pelis antiguas</a>
                    <a class="list-group-item list-group-item-action" href="{{ route('newFilms') }}">Pelis nuevas</a>
                    <a class="list-group-item list-group-item-action" href="{{ route('listFilms') }}">Todas las películas</a>
                    <a class="list-group-item list-group-item-action" href="{{ route('filmsByYear') }}">Películas por año</a>
                    <a class="list-group-item list-group-item-action" href="{{ route('filmsByGenre') }}">Películas por género</a>
                    <a class="list-group-item list-group-item-action" href="{{ route('filmsBySortYear') }}">Películas ordenadas por año (descendente)</a>
                    <a class="list-group-item list-group-item-action" href="{{ route('countFilms') }}">Contador de películas</a>
                </div>
            </div>
        </div>

        <div class="col-md-7 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-dark text-white">
                    <h2 class="h5 mb-0">Añadir Película</h2>
                </div>
                <div class="card-body">
                    <form action="{{ route('film') }}" method="POST">
                        {{ csrf_field() }}

                        <div class="form-group">
                            <label for="name">Nombre</label>
                            <input type="text" class="form-control" name="name" id="name" value="{{ old('name') }}" required>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-sm-6">
                                <label for="year">Año de estreno</label>
                                <input type="number" class="form-control" name="year" id="year" value="{{ old('year') }}" required>
                            </div>
                            <div class="form-group col-sm-6">
                                <label for="duration">Duración (min)</label>
                                <input type="number" class="form-control" name="duration" id="duration" value="{{ old('duration') }}" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-sm-6">
                                <label for="genre">Género</label>
                                <input type="text" class="form-control" name="genre" id="genre" value="{{ old('genre') }}" required>
                            </div>
                            <div class="form-group col-sm-6">
                                <label for="country">País</label>
                                <input type="text" class="form-control" name="country" id="country" value="{{ old('country') }}" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="img_url">Imagen URL</label>
                            <input type="text" class="form-control" name="img_url" id="img_url" value="{{ old('img_url') }}" placeholder="https://..." required>
                        </div>

                        <input type="submit" class="btn btn-primary btn-block" value="Enviar" />
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
