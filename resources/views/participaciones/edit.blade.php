@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">Editar Participación</div>
        <div class="card-body">
            <form action="{{ route('participaciones.update', $participacion->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="form-group mb-3">
                    <label>Partido</label>
                    <select name="fk_partido" class="form-control @error('fk_partido') is-invalid @enderror" required>
                        @foreach($partidos as $partido)
                            <option value="{{ $partido->id }}" {{ $participacion->fk_partido == $partido->id ? 'selected' : '' }}>{{ $partido->equipoLocal->nombre ?? 'N/A' }} vs {{ $partido->equipoVisitante->nombre ?? 'N/A' }} ({{ \Carbon\Carbon::parse($partido->fecha)->format('d/m/Y') }})</option>
                        @endforeach
                    </select>
                    @error('fk_partido')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group mb-3">
                    <label>Jugador</label>
                    <select name="fk_jugador" class="form-control @error('fk_jugador') is-invalid @enderror" required>
                        @foreach($jugadores as $jugador)
                            <option value="{{ $jugador->id }}" {{ $participacion->fk_jugador == $jugador->id ? 'selected' : '' }}>{{ $jugador->nombre ?? 'N/A' }} {{ $jugador->s_nombre ?? '' }} {{ $jugador->ap_pat ?? '' }} {{ $jugador->ap_mat ?? '' }}</option>
                        @endforeach
                    </select>
                    @error('fk_jugador')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group mb-3">
                    <label>Titular</label>
                    <select name="titular" class="form-control @error('titular') is-invalid @enderror" required>
                        <option value="1" {{ $participacion->titular ? 'selected' : '' }}>Sí</option>
                        <option value="0" {{ !$participacion->titular ? 'selected' : '' }}>No</option>
                    </select>
                    @error('titular')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group mb-3">
                    <label>Minuto de Entrada</label>
                    <input type="number" name="minutos_entrada" class="form-control" value="{{ $participacion->minutos_entrada }}" min="0" max="120">
                </div>

                <div class="form-group mb-3">
                    <label>Minuto de Salida</label>
                    <input type="number" name="minutos_salida" class="form-control" value="{{ $participacion->minutos_salida }}" min="0" max="120">
                </div>

                <button type="submit" class="btn btn-success">Actualizar</button>
                <a href="{{ route('participaciones.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
@endsection
