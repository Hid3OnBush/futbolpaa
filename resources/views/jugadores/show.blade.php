@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">Detalle del Jugador</div>
        <div class="card-body">
            <p><strong>Nombre Completo:</strong> {{ $jugador->nombre }} {{ $jugador->s_nombre }} {{ $jugador->ap_pat }} {{ $jugador->ap_mat }}</p>
            <p><strong>Género:</strong> {{ $jugador->genero == 'M' ? 'Masculino' : 'Femenino' }}</p>
            <p><strong>Fecha de Nacimiento:</strong> {{ \Carbon\Carbon::parse($jugador->fecha_nac)->format('d/m/Y') }}</p>
            <p><strong>Puesto:</strong> {{ $jugador->puesto }}</p>
            <p><strong>Equipo:</strong> {{ $jugador->equipo->nombre ?? 'N/A' }}</p>
            <p><strong>Jefe:</strong> {{ $jugador->jefe->nombre ?? 'N/A' }} {{ $jugador->jefe->ap_pat ?? '' }}</p>
            <a href="{{ route('jugadores.index') }}" class="btn btn-secondary">Volver</a>
            <a href="{{ route('jugadores.edit', $jugador->id) }}" class="btn btn-warning">Editar</a>
        </div>
    </div>
</div>
@endsection
