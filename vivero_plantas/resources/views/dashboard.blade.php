<!-- resources/views/dashboard.blade.php -->

@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Dashboard</h1>

    <div class="mb-3">
        <a href="{{ route('plantas.index') }}" class="btn btn-primary">Gestionar Plantas</a>
        <a href="{{ route('tipos.index') }}" class="btn btn-secondary">Gestionar Tipos</a>
    </div>
</div>
@endsection
