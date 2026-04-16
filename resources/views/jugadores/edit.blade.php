@extends('layouts.app')

@section('content')

<div class="page-header">
    <div class="page-title-wrap">
        <h1>Editar Jugador</h1>
        <p class="page-subtitle">Modifica la información del jugador</p>
    </div>
</div>

<div class="card form-card">
    <div class="card-header">Formulario</div>

    <div class="card-body">
        <form action="{{ route('jugadores.update', $jugador->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">

                <div class="col-span-6">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre"
                        class="form-control @error('nombre') is-invalid @enderror"
                        value="{{ old('nombre', $jugador->nombre) }}">
                    @error('nombre')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-6">
                    <label class="form-label">Segundo Nombre</label>
                    <input type="text" name="s_nombre"
                        class="form-control @error('s_nombre') is-invalid @enderror"
                        value="{{ old('s_nombre', $jugador->s_nombre) }}">
                    @error('s_nombre')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-6">
                    <label class="form-label">Apellido Paterno</label>
                    <input type="text" name="ap_pat"
                        class="form-control @error('ap_pat') is-invalid @enderror"
                        value="{{ old('ap_pat', $jugador->ap_pat) }}">
                    @error('ap_pat')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-6">
                    <label class="form-label">Apellido Materno</label>
                    <input type="text" name="ap_mat"
                        class="form-control @error('ap_mat') is-invalid @enderror"
                        value="{{ old('ap_mat', $jugador->ap_mat) }}">
                    @error('ap_mat')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-6">
                    <label class="form-label">Género</label>
                    <select name="genero"
                        class="form-select @error('genero') is-invalid @enderror">
                        <option value="">Seleccionar</option>
                        <option value="M" {{ old('genero', $jugador->genero) == 'M' ? 'selected' : '' }}>Masculino</option>
                        <option value="F" {{ old('genero', $jugador->genero) == 'F' ? 'selected' : '' }}>Femenino</option>
                    </select>
                    @error('genero')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-6">
                    <label class="form-label">Fecha de Nacimiento</label>
                    <input type="date" name="fecha_nac"
                        class="form-control @error('fecha_nac') is-invalid @enderror"
                        value="{{ old('fecha_nac', $jugador->fecha_nac) }}">
                    @error('fecha_nac')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-6">
                    <label class="form-label">Nacionalidad</label>
                    <input type="text" name="nacionalidad"
                        class="form-control @error('nacionalidad') is-invalid @enderror"
                        value="{{ old('nacionalidad', $jugador->nacionalidad) }}">
                    @error('nacionalidad')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-6">
                    <label class="form-label">Puesto</label>
                    <select name="puesto"
                        class="form-select @error('puesto') is-invalid @enderror">
                        <option value="">Seleccionar</option>
                        <option value="Portero" {{ old('puesto', $jugador->puesto) == 'Portero' ? 'selected' : '' }}>Portero</option>
                        <option value="Defensa" {{ old('puesto', $jugador->puesto) == 'Defensa' ? 'selected' : '' }}>Defensa</option>
                        <option value="Mediocampista" {{ old('puesto', $jugador->puesto) == 'Mediocampista' ? 'selected' : '' }}>Mediocampista</option>
                        <option value="Delantero" {{ old('puesto', $jugador->puesto) == 'Delantero' ? 'selected' : '' }}>Delantero</option>
                        <option value="DT" {{ old('puesto', $jugador->puesto) == 'DT' ? 'selected' : '' }}>Director Técnico</option>
                    </select>
                    @error('puesto')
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
                                {{ old('fk_equipo', $jugador->fk_equipo) == $equipo->id ? 'selected' : '' }}>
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
                <a href="{{ route('jugadores.index') }}" class="btn-secondary-soft">Cancelar</a>
            </div>
        </form>
    </div>
</div>

@endsection