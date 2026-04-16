@extends('layouts.app')

@section('content')

<div class="page-header">
    <div class="page-title-wrap">
        <h1>Registrar Gol</h1>
        <p class="page-subtitle">Captura la información del gol anotado</p>
    </div>
</div>

<div class="card form-card">
    <div class="card-header">Formulario</div>

    <div class="card-body">
        <form action="{{ route('goles.store') }}" method="POST">
            @csrf

            <div class="form-grid">

                <!-- PARTIDO -->
                <div class="col-span-6">
                    <label class="form-label">Partido</label>
                    <select name="fk_partido" class="form-select @error('fk_partido') is-invalid @enderror">
                        <option value="">Seleccionar partido</option>
                        @foreach($partidos as $partido)
                            <option value="{{ $partido->id }}"
                                {{ old('fk_partido') == $partido->id ? 'selected' : '' }}>
                                {{ $partido->equipoLocal->nombre ?? 'Local' }}
                                vs
                                {{ $partido->equipoVisitante->nombre ?? 'Visitante' }}
                                - {{ $partido->fecha }}
                            </option>
                        @endforeach
                    </select>
                    @error('fk_partido')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <!-- JUGADOR -->
                <div class="col-span-6">
                    <label class="form-label">Jugador</label>
                    <select name="fk_jugador" class="form-select @error('fk_jugador') is-invalid @enderror">
                        <option value="">Seleccionar jugador</option>
                        @foreach($jugadores as $jugador)
                            <option value="{{ $jugador->id }}"
                                {{ old('fk_jugador') == $jugador->id ? 'selected' : '' }}>
                                {{ trim($jugador->nombre . ' ' . ($jugador->s_nombre ?? '') . ' ' . $jugador->ap_pat . ' ' . ($jugador->ap_mat ?? '')) }}
                                ({{ $jugador->equipo->nombre ?? 'Sin equipo' }})
                            </option>
                        @endforeach
                    </select>
                    @error('fk_jugador')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <!-- MINUTO -->
                <div class="col-span-6">
                    <label class="form-label">Minuto</label>
                    <input type="number" name="minuto"
                        min="0" max="120"
                        class="form-control @error('minuto') is-invalid @enderror"
                        value="{{ old('minuto') }}">
                    @error('minuto')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <!-- TIPO -->
                <div class="col-span-6">
                    <label class="form-label">Tipo de Gol</label>
                    <select name="tipo" class="form-select @error('tipo') is-invalid @enderror">
                        <option value="">Seleccionar tipo</option>
                        <option value="Jugada" {{ old('tipo') == 'Jugada' ? 'selected' : '' }}>Jugada</option>
                        <option value="Penal" {{ old('tipo') == 'Penal' ? 'selected' : '' }}>Penal</option>
                        <option value="Tiro Libre" {{ old('tipo') == 'Tiro Libre' ? 'selected' : '' }}>Tiro Libre</option>
                        <option value="Autogol" {{ old('tipo') == 'Autogol' ? 'selected' : '' }}>Autogol</option>
                    </select>
                    @error('tipo')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="form-actions mt-4">
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('goles.index') }}" class="btn-secondary-soft">Cancelar</a>
            </div>

        </form>
    </div>
</div>

@endsection