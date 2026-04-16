@extends('layouts.app')

@section('content')

<div class="page-header">
    <div class="page-title-wrap">
        <h1>Crear Participación</h1>
        <p class="page-subtitle">Registra la participación de un jugador en el partido</p>
    </div>
</div>

<div class="card form-card">
    <div class="card-header">Formulario</div>

    <div class="card-body">
        <form action="{{ route('participaciones.store') }}" method="POST">
            @csrf

            <div class="form-grid">

                <div class="col-span-6">
                    <label class="form-label">Partido</label>
                    <select name="fk_partido" class="form-select @error('fk_partido') is-invalid @enderror">
                        <option value="">Seleccionar partido</option>
                        @foreach($partidos as $partido)
                            <option value="{{ $partido->id }}" {{ old('fk_partido') == $partido->id ? 'selected' : '' }}>
                                {{ $partido->equipoLocal->nombre ?? 'N/A' }}
                                vs
                                {{ $partido->equipoVisitante->nombre ?? 'N/A' }}
                                ({{ \Carbon\Carbon::parse($partido->fecha)->format('d/m/Y') }})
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
                                {{ $jugador->nombre ?? 'N/A' }}
                                {{ $jugador->s_nombre ?? '' }}
                                {{ $jugador->ap_pat ?? '' }}
                                {{ $jugador->ap_mat ?? '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('fk_jugador')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-6">
                    <label class="form-label">Titular</label>
                    <select name="titular" class="form-select @error('titular') is-invalid @enderror">
                        <option value="">Seleccionar</option>
                        <option value="1" {{ old('titular') == '1' ? 'selected' : '' }}>Sí</option>
                        <option value="0" {{ old('titular') == '0' ? 'selected' : '' }}>No</option>
                    </select>
                    @error('titular')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-6">
                    <label class="form-label">Minuto de Entrada</label>
                    <input type="number" name="minutos_entrada"
                        class="form-control"
                        value="{{ old('minutos_entrada') }}"
                        min="0" max="120">
                </div>

                <div class="col-span-6">
                    <label class="form-label">Minuto de Salida</label>
                    <input type="number" name="minutos_salida"
                        class="form-control"
                        value="{{ old('minutos_salida') }}"
                        min="0" max="120">
                </div>

            </div>

            <div class="form-actions mt-4">
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('participaciones.index') }}" class="btn-secondary-soft">Cancelar</a>
            </div>

        </form>
    </div>
</div>

@endsection