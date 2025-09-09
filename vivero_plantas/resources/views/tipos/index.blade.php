@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Listado de Tipos</h1>

    <a href="{{ route('tipos.create') }}" class="btn btn-success mb-3">Nuevo Tipo</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tipos as $tipo)
            <tr>
                <td>{{ $tipo->nombre }}</td>
                <td>
                    <a href="{{ route('tipos.show', $tipo) }}" class="btn btn-info btn-sm">Ver</a>
                    <a href="{{ route('tipos.edit', $tipo) }}" class="btn btn-warning btn-sm">Editar</a>

                    <form action="{{ route('tipos.destroy', $tipo) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"
                            onclick="return confirm('¿Estás seguro de eliminar este tipo?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
