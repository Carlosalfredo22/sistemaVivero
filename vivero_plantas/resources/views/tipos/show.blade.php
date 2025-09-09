@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detalles del Tipo</h1>

    <ul class="list-group">
        <li class="list-group-item"><strong>Nombre:</strong> {{ $tipo->nombre }}</li>
    </ul>

    <a href="{{ route('tipos.index') }}" class="btn btn-secondary mt-3">Volver al listado</a>
</div>
@endsection
