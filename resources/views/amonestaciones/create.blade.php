@extends('layouts.app')

@section('content')

<div class="page-header">
    <div class="page-title-wrap">
        <h1>Registrar Amonestación</h1>
        <p class="page-subtitle">Captura la información de la tarjeta y la sanción del jugador</p>
    </div>
</div>

<div class="card form-card">
    <div class="card-header">Formulario</div>

    <div class="card-body">
        <form action="{{ route('amonestaciones.store') }}" method="POST">
            @csrf

            <div class="form-grid">

                <div class="col-span-6">
                    <label class="form-label">Partido</label>
                    <select name="fk_partido" class="form-select @error('fk_partido') is-invalid @enderror">
                        <option value="">Seleccionar partido</option>
                        @foreach($partidos as $partido)
                            <option value="{{ $partido->id }}" {{ old('fk_partido') == $partido->id ? 'selected' : '' }}>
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

                <div class="col-span-6">
                    <label class="form-label">Jugador</label>
                    <select name="fk_jugador" class="form-select @error('fk_jugador') is-invalid @enderror">
                        <option value="">Seleccionar jugador</option>
                        @foreach($jugadores as $jugador)
                            <option value="{{ $jugador->id }}" {{ old('fk_jugador') == $jugador->id ? 'selected' : '' }}>
                                {{ trim($jugador->nombre . ' ' . ($jugador->s_nombre ?? '') . ' ' . $jugador->ap_pat . ' ' . ($jugador->ap_mat ?? '')) }}
                                ({{ $jugador->equipo->nombre ?? 'Sin equipo' }})
                            </option>
                        @endforeach
                    </select>
                    @error('fk_jugador')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-6">
                    <label class="form-label">Tipo de Tarjeta</label>
                    <select name="tipo_tarjeta" class="form-select @error('tipo_tarjeta') is-invalid @enderror">
                        <option value="">Seleccionar tarjeta</option>
                        <option value="Amarilla" {{ old('tipo_tarjeta') == 'Amarilla' ? 'selected' : '' }}>Tarjeta Amarilla</option>
                        <option value="Roja" {{ old('tipo_tarjeta') == 'Roja' ? 'selected' : '' }}>Tarjeta Roja</option>
                    </select>
                    @error('tipo_tarjeta')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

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

                <div class="col-span-6">
                    <label class="form-label">Motivo</label>
                    <input type="text" name="motivo"
                        class="form-control @error('motivo') is-invalid @enderror"
                        value="{{ old('motivo') }}">
                    @error('motivo')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-6">
                    <label class="form-label">Sanción</label>
                    <input type="text" name="sancion"
                        class="form-control @error('sancion') is-invalid @enderror"
                        value="{{ old('sancion') }}">
                    @error('sancion')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="form-actions mt-4">
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('amonestaciones.index') }}" class="btn-secondary-soft">Cancelar</a>
            </div>

        </form>
    </div>
</div>

@endsection