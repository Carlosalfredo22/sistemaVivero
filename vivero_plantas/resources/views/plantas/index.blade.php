<!-- resources/views/plantas/index.blade.php -->

@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Listado de Plantas</h1>

    <a href="{{ route('plantas.create') }}" class="btn btn-success mb-3">Nueva Planta</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Parte Usada</th>
                <th>Uso Medicinal</th>
                <th>Uso Comestible</th>
                <th>Tipo</th>
                <th>Imagen</th> <!-- Moved here -->
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($plantas as $planta)
            <tr>
                <td>{{ $planta->nombre }}</td>
                <td>{{ $planta->parte_usada }}</td>
                <td>{{ $planta->uso_medicinal ?? '-' }}</td>
                <td>{{ $planta->uso_comestible ?? '-' }}</td>
                <td>{{ $planta->tipo->nombre }}</td>
                <td>
                    @if($planta->imagen)
                        <img src="{{ asset('storage/' . $planta->imagen) }}" 
                             alt="{{ $planta->nombre }}" 
                             style="width: 80px; height: auto; border-radius: 5px;">
                    @else
                        -
                    @endif
                </td>
                <td>
                    <a href="{{ route('plantas.show', $planta) }}" class="btn btn-info btn-sm">Ver</a>
                    <a href="{{ route('plantas.edit', $planta) }}" class="btn btn-warning btn-sm">Editar</a>

                    <form action="{{ route('plantas.destroy', $planta) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"
                            onclick="return confirm('¿Estás seguro de eliminar esta planta?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
