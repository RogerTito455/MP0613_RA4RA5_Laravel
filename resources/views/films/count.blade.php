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

    @if(empty($counter))
        <div class="alert alert-warning">No se ha encontrado ninguna película</div>
    @else
        <div class="card shadow-sm text-center mx-auto" style="max-width: 320px">
            <div class="card-body">
                <p class="display-3 font-weight-bold mb-0">{{$counter}}</p>
                <p class="text-muted mb-0">películas en el repositorio</p>
            </div>
        </div>
    @endif
@endsection
