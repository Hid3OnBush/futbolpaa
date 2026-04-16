@extends('layouts.app')

@section('content')

<div class="page-header">
    <div class="page-title-wrap">
        <h1>Detalle del Gol</h1>
        <p class="page-subtitle">Información completa del gol registrado</p>
    </div>
</div>

<div class="card form-card">
    <div class="card-header">Información</div>

    <div class="card-body">
        <div class="form-grid">

            <!-- PARTIDO -->
            <div class="col-span-6">
                <label class="form-label">Partido</label>
                <p>
                    {{ $gol->partido->equipoLocal->nombre ?? 'Local' }}
                    vs
                    {{ $gol->partido->equipoVisitante->nombre ?? 'Visitante' }}
                </p>
            </div>

            <!-- JUGADOR -->
            <div class="col-span-6">
                <label class="form-label">Jugador</label>
                <p>
                    {{ trim($gol->jugador->nombre . ' ' . ($gol->jugador->s_nombre ?? '') . ' ' . $gol->jugador->ap_pat . ' ' . ($gol->jugador->ap_mat ?? '')) }}
                </p>
            </div>

            <!-- EQUIPO -->
            <div class="col-span-6">
                <label class="form-label">Equipo</label>
                <p>{{ $gol->jugador->equipo->nombre ?? 'Sin equipo' }}</p>
            </div>

            <!-- MINUTO -->
            <div class="col-span-6">
                <label class="form-label">Minuto</label>
                <p>{{ $gol->minuto }}'</p>
            </div>

            <!-- TIPO -->
            <div class="col-span-6">
                <label class="form-label">Tipo de Gol</label>
                <p>
                    <span class="badge bg-info text-dark">
                        {{ $gol->tipo }}
                    </span>
                </p>
            </div>

        </div>

        <div class="form-actions mt-4">
            <a href="{{ route('goles.index') }}" class="btn-secondary-soft">Volver</a>
        </div>
    </div>
</div>

@endsection