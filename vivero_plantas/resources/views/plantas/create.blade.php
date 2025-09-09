<!-- resources/views/plantas/create.blade.php -->

@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Crear Planta</h1>

    <form action="{{ route('plantas.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Mensaje de errores global -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <p class="text-muted"><small>Los campos marcados con * son obligatorios</small></p>

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre *</label>
            <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre') }}" required>
            @error('nombre') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label for="parte_usada" class="form-label">Parte Usada *</label>
            <input type="text" name="parte_usada" id="parte_usada" class="form-control" value="{{ old('parte_usada') }}" required>
            @error('parte_usada') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label for="uso_medicinal" class="form-label">Uso Medicinal</label>
            <textarea name="uso_medicinal" id="uso_medicinal" rows="3" class="form-control">{{ old('uso_medicinal') }}</textarea>
            @error('uso_medicinal') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label for="uso_comestible" class="form-label">Uso Comestible</label>
            <textarea name="uso_comestible" id="uso_comestible" rows="3" class="form-control">{{ old('uso_comestible') }}</textarea>
            @error('uso_comestible') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label for="tipo_id" class="form-label">Tipo *</label>
            <select name="tipo_id" id="tipo_id" class="form-select" required>
                <option value="">-- Selecciona un tipo --</option>
                @foreach($tipos as $tipo)
                    <option value="{{ $tipo->id }}" {{ old('tipo_id') == $tipo->id ? 'selected' : '' }}>{{ $tipo->nombre }}</option>
                @endforeach
            </select>
            @error('tipo_id') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <!-- Campo de imagen -->
        <div class="mb-3">
            <label for="imagen" class="form-label">Imagen de la Planta</label>
            <input type="file" name="imagen" id="imagen" class="form-control" accept="image/*">
            @error('imagen') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Guardar Planta</button>
            <a href="{{ route('plantas.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection
