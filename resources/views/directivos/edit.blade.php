@extends('layouts.app')

@section('content')

<div class="page-header">
    <div class="page-title-wrap">
        <h1>Editar Directivo</h1>
        <p class="page-subtitle">Modifica la información del directivo</p>
    </div>
</div>

<div class="card form-card">
    <div class="card-header">Formulario</div>

    <div class="card-body">
        <form action="{{ route('directivos.update', $directivo->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">

                <div class="col-span-6">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre"
                        class="form-control @error('nombre') is-invalid @enderror"
                        value="{{ old('nombre', $directivo->nombre) }}" required>
                    @error('nombre')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-6">
                    <label class="form-label">Puesto</label>
                    <input type="text" name="puesto"
                        class="form-control @error('puesto') is-invalid @enderror"
                        value="{{ old('puesto', $directivo->puesto) }}" required>
                    @error('puesto')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-6">
                    <label class="form-label">Teléfono</label>
                    <input type="text" name="telefono"
                        class="form-control @error('telefono') is-invalid @enderror"
                        value="{{ old('telefono', $directivo->telefono) }}">
                    @error('telefono')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-6">
                    <label class="form-label">Correo</label>
                    <input type="email" name="correo"
                        class="form-control @error('correo') is-invalid @enderror"
                        value="{{ old('correo', $directivo->correo) }}">
                    @error('correo')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-12">
                    <label class="form-label">Equipo</label>
                    <select name="fk_equipo"
                        class="form-select @error('fk_equipo') is-invalid @enderror" required>
                        <option value="">Seleccionar equipo</option>
                        @foreach($equipos as $equipo)
                            <option value="{{ $equipo->id }}"
                                {{ old('fk_equipo', $directivo->fk_equipo) == $equipo->id ? 'selected' : '' }}>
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
                <button type="submit" class="btn btn-success">Actualizar</button>
                <a href="{{ route('directivos.index') }}" class="btn-secondary-soft">Cancelar</a>
            </div>

        </form>
    </div>
</div>

@endsection