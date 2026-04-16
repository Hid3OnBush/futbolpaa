@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">Detalle del Equipo</div>
        <div class="card-body">
            <p><strong>Nombre:</strong> {{ $equipo->nombre }}</p>
            <p><strong>Población:</strong> {{ $equipo->poblacion }}</p>
            <p><strong>Estadio:</strong> {{ $equipo->estadio ? $equipo->estadio->nombre . ' - ' . $equipo->estadio->lugar : 'N/A' }}</p>
            @if($equipo->logo)
                <p><strong>Logo:</strong></p>
                <img src="{{ route('equipos.logo', $equipo->id) }}" alt="Logo del Equipo" style="max-width: 200px; border-radius: 5px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            @else
                <p><strong>Logo:</strong> No disponible</p>
            @endif
            <a href="{{ route('equipos.index') }}" class="btn btn-secondary">Volver</a>
        </div>
    </div>
</div>
@endsection
