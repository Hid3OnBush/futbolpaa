@extends('layouts.app')

@section('content')

<div class="page-header">
    <div class="page-title-wrap">
        <h1>Detalle de la Amonestación</h1>
        <p class="page-subtitle">Información completa de la tarjeta registrada</p>
    </div>
</div>

<div class="card form-card">
    <div class="card-header">Información</div>

    <div class="card-body">
        <div class="form-grid">

            <div class="col-span-6">
                <label class="form-label">Partido</label>
                <p>
                    {{ $amonestacion->partido->equipoLocal->nombre ?? 'Local' }}
                    vs
                    {{ $amonestacion->partido->equipoVisitante->nombre ?? 'Visitante' }}
                </p>
            </div>

            <div class="col-span-6">
                <label class="form-label">Jugador</label>
                <p>
                    {{ trim($amonestacion->jugador->nombre . ' ' . ($amonestacion->jugador->s_nombre ?? '') . ' ' . $amonestacion->jugador->ap_pat . ' ' . ($amonestacion->jugador->ap_mat ?? '')) }}
                </p>
            </div>

            <div class="col-span-6">
                <label class="form-label">Equipo</label>
                <p>{{ $amonestacion->jugador->equipo->nombre ?? 'Sin equipo' }}</p>
            </div>

            <div class="col-span-6">
                <label class="form-label">Tarjeta</label>
                <p>
                    @if($amonestacion->tipo_tarjeta == 'Amarilla')
                        <span class="badge bg-warning text-dark">Amarilla</span>
                    @else
                        <span class="badge bg-danger">Roja</span>
                    @endif
                </p>
            </div>

            <div class="col-span-6">
                <label class="form-label">Minuto</label>
                <p>{{ $amonestacion->minuto }}'</p>
            </div>

            <div class="col-span-6">
                <label class="form-label">Motivo</label>
                <p>{{ $amonestacion->motivo ?? '-' }}</p>
            </div>

            <div class="col-span-6">
                <label class="form-label">Sanción</label>
                <p>{{ $amonestacion->sancion ?? '-' }}</p>
            </div>

        </div>

        <div class="form-actions mt-4">
            <a href="{{ route('amonestaciones.index') }}" class="btn-secondary-soft">Volver</a>
        </div>
    </div>
</div>

@endsection