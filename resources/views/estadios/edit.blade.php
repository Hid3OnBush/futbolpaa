@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">Editar Estadio</div>
        <div class="card-body">
            <form action="{{ route('estadios.update', $estadio->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="form-group mb-3">
                    <label>Nombre</label>
                    <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ $estadio->nombre }}" required>
                    @error('nombre')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group mb-3">
                    <label>Lugar</label>
                    <input type="text" name="lugar" class="form-control @error('lugar') is-invalid @enderror" value="{{ $estadio->lugar }}" required>
                    @error('lugar')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group mb-3">
                    <label>Capacidad</label>
                    <input type="number" name="capacidad" class="form-control @error('capacidad') is-invalid @enderror" value="{{ $estadio->capacidad }}" required>
                    @error('capacidad')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group mb-3">
                    <label>Clima</label>
                    <input type="text" name="clima" class="form-control" value="{{ $estadio->clima }}">
                </div>

                <button type="submit" class="btn btn-success">Actualizar</button>
                <a href="{{ route('estadios.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
@endsection
