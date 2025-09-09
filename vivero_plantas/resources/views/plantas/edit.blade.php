<!-- resources/views/plantas/edit.blade.php -->

@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar Planta</h1>

    <form action="{{ route('plantas.update', $planta) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre *</label>
            <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre', $planta->nombre) }}" required>
            @error('nombre') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label for="parte_usada" class="form-label">Parte Usada *</label>
            <input type="text" name="parte_usada" id="parte_usada" class="form-control" value="{{ old('parte_usada', $planta->parte_usada) }}" required>
            @error('parte_usada') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label for="uso_medicinal" class="form-label">Uso Medicinal</label>
            <input type="text" name="uso_medicinal" id="uso_medicinal" class="form-control" value="{{ old('uso_medicinal', $planta->uso_medicinal) }}">
            @error('uso_medicinal') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label for="uso_comestible" class="form-label">Uso Comestible</label>
            <input type="text" name="uso_comestible" id="uso_comestible" class="form-control" value="{{ old('uso_comestible', $planta->uso_comestible) }}">
            @error('uso_comestible') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label for="tipo_id" class="form-label">Tipo *</label>
            <select name="tipo_id" id="tipo_id" class="form-select" required>
                <option value="">-- Selecciona un tipo --</option>
                @foreach($tipos as $tipo)
                    <option value="{{ $tipo->id }}" {{ old('tipo_id', $planta->tipo_id) == $tipo->id ? 'selected' : '' }}>{{ $tipo->nombre }}</option>
                @endforeach
            </select>
            @error('tipo_id') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <!-- Nueva sección para imagen -->
        <div class="mb-3">
            <label for="imagen" class="form-label">Imagen</label>
            @if($planta->imagen)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $planta->imagen) }}" alt="{{ $planta->nombre }}" style="max-width: 200px; border-radius:5px;">
                </div>
            @endif
            <input type="file" name="imagen" id="imagen" class="form-control">
            @error('imagen') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Actualizar Planta</button>
        <a href="{{ route('plantas.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
