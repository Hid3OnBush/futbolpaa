@extends('layouts.app')

@section('content')

<div class="page-header">
    <div class="page-title-wrap">
        <h1>Crear Directivo</h1>
        <p class="page-subtitle">Registra un nuevo directivo en el sistema</p>
    </div>
</div>

<div class="card form-card">
    <div class="card-header">Formulario</div>

    <div class="card-body">
        <form action="{{ route('directivos.store') }}" method="POST">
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
                    <label class="form-label">Puesto</label>
                    <input type="text" name="puesto"
                        class="form-control @error('puesto') is-invalid @enderror"
                        value="{{ old('puesto') }}">
                    @error('puesto')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-6">
                    <label class="form-label">Teléfono</label>
                    <input type="text" name="telefono"
                        class="form-control @error('telefono') is-invalid @enderror"
                        value="{{ old('telefono') }}">
                    @error('telefono')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-6">
                    <label class="form-label">Correo</label>
                    <input type="email" name="correo"
                        class="form-control @error('correo') is-invalid @enderror"
                        value="{{ old('correo') }}">
                    @error('correo')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-12">
                    <label class="form-label">Equipo</label>
                    <select name="fk_equipo"
                        class="form-select @error('fk_equipo') is-invalid @enderror">
                        <option value="">Seleccionar equipo</option>
                        @foreach($equipos as $equipo)
                            <option value="{{ $equipo->id }}"
                                {{ old('fk_equipo') == $equipo->id ? 'selected' : '' }}>
                                {{ $equipo->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('fk_equipo')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="form-actions mt-4">
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('directivos.index') }}" class="btn-secondary-soft">Cancelar</a>
            </div>

        </form>
    </div>
</div>

@endsection