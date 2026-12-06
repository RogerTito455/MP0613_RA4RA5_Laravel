@extends('layouts.master')

@section('header')
    @parent
@endsection

@section('footer')
    @parent
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>{{$title}}</h2>
        <a href="{{ url('/') }}" class="btn btn-outline-dark btn-sm">← Volver</a>
    </div>

    @if(empty($films))
        <div class="alert alert-warning">No se ha encontrado ninguna película</div>
    @else
        <div class="table-responsive shadow-sm">
            <table class="table table-striped table-hover bg-white mb-0">
                <thead class="thead-dark">
                    <tr>
                        <th>Imagen</th>
                        <th>Nombre</th>
                        <th>Año</th>
                        <th>Género</th>
                        <th>País</th>
                        <th>Duración</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($films as $film)
                        <tr>
                            <td><img src="{{$film['img_url']}}" alt="Sin imagen" class="img-thumbnail" style="width: 80px"></td>
                            <td class="align-middle font-weight-bold">{{$film['name']}}</td>
                            <td class="align-middle">{{$film['year']}}</td>
                            <td class="align-middle"><span class="badge badge-secondary">{{$film['genre']}}</span></td>
                            <td class="align-middle">{{$film['country']}}</td>
                            <td class="align-middle">{{$film['duration']}} min</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
