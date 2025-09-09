@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Crear Tipo</h1>

    <form action="{{ route('tipos.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre *</label>
            <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre') }}" required>
            @error('nombre') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Guardar Tipo</button>
        <a href="{{ route('tipos.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
