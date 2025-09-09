<!-- resources/views/plantas/show.blade.php -->

@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detalles de Planta</h1>

    <ul class="list-group mb-3">
        <li class="list-group-item"><strong>Nombre:</strong> {{ $planta->nombre }}</li>
        <li class="list-group-item"><strong>Parte Usada:</strong> {{ $planta->parte_usada }}</li>
        <li class="list-group-item"><strong>Uso Medicinal:</strong> {{ $planta->uso_medicinal ?? '-' }}</li>
        <li class="list-group-item"><strong>Uso Comestible:</strong> {{ $planta->uso_comestible ?? '-' }}</li>
        <li class="list-group-item"><strong>Tipo:</strong> {{ $planta->tipo->nombre }}</li>
    </ul>

    @if($planta->imagen)
        <div class="mb-3">
            <img src="{{ asset('storage/' . $planta->imagen) }}" 
                 alt="{{ $planta->nombre }}" 
                 class="img-fluid rounded shadow"
                 style="max-width: 200px;">
        </div>
    @endif

    <a href="{{ route('plantas.index') }}" class="btn btn-secondary mt-3">Volver al listado</a>
</div>
@endsection
