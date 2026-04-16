@extends('layouts.app')

@section('content')

<div class="page-header">
    <div class="page-title-wrap">
        <h1>Crear Estadio</h1>
        <p class="page-subtitle">Registra un nuevo estadio en el sistema</p>
    </div>
</div>

<div class="card form-card">
    <div class="card-header">Formulario</div>

    <div class="card-body">
        <form action="{{ route('estadios.store') }}" method="POST">
            @csrf

            <div class="form-grid">

                <div class="col-span-6">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre"
                        class="form-control @error('nombre') is-invalid @enderror"
                        value="{{ old('nombre') }}">
                    @error('nombre')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-6">
                    <label class="form-label">Lugar</label>
                    <input type="text" name="lugar"
                        class="form-control @error('lugar') is-invalid @enderror"
                        value="{{ old('lugar') }}">
                    @error('lugar')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-6">
                    <label class="form-label">Capacidad</label>
                    <input type="number" name="capacidad"
                        class="form-control @error('capacidad') is-invalid @enderror"
                        value="{{ old('capacidad') }}">
                    @error('capacidad')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-6">
                    <label class="form-label">Clima</label>
                    <input type="text" name="clima"
                        class="form-control"
                        value="{{ old('clima') }}">
                </div>

            </div>

            <div class="form-actions mt-4">
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('estadios.index') }}" class="btn-secondary-soft">Cancelar</a>
            </div>

        </form>
    </div>
</div>

@endsection