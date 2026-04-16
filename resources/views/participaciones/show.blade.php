@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">Detalle de la Participación</div>
        <div class="card-body">
            <p><strong>Partido:</strong> {{ $participacion->partido->equipoLocal->nombre ?? 'N/A' }} vs {{ $participacion->partido->equipoVisitante->nombre ?? 'N/A' }}</p>
            <p><strong>Jugador:</strong> {{ $participacion->jugador->nombre ?? 'N/A' }} {{ $participacion->jugador->s_nombre ?? '' }} {{ $participacion->jugador->ap_pat ?? '' }} {{ $participacion->jugador->ap_mat ?? '' }}</p>
            <p><strong>Titular:</strong> {{ $participacion->titular ? 'Sí' : 'No' }}</p>
            <p><strong>Minuto de Entrada:</strong> {{ $participacion->minutos_entrada ? $participacion->minutos_entrada . '\'' : 'No registrado' }}</p>
            <p><strong>Minuto de Salida:</strong> {{ $participacion->minutos_salida ? $participacion->minutos_salida . '\'' : 'No registrado' }}</p>
            <a href="{{ route('participaciones.index') }}" class="btn btn-secondary">Volver</a>
            <a href="{{ route('participaciones.edit', $participacion->id) }}" class="btn btn-warning">Editar</a>
        </div>
    </div>
</div>
@endsection
