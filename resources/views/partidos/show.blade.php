@extends('layouts.app')

@section('content')

<div class="page-header">
    <div class="page-title-wrap">
        <h1>Detalle del Partido</h1>
        <p class="page-subtitle">Información completa del partido seleccionado</p>
    </div>
</div>

<div class="card form-card mb-4">
    <div class="card-header">Resumen del Partido</div>

    <div class="card-body">
        <div class="text-center mb-4">
            <h2 class="fw-bold mb-2">
                {{ $partido->equipoLocal->nombre ?? 'Local' }}
                <span class="mx-3">{{ $golesLocal }} - {{ $golesVisitante }}</span>
                {{ $partido->equipoVisitante->nombre ?? 'Visitante' }}
            </h2>
        </div>

        <div class="form-grid">

            <div class="col-span-6">
                <label class="form-label">Fecha</label>
                <p>{{ $partido->fecha }}</p>
            </div>

            <div class="col-span-6">
                <label class="form-label">Clima</label>
                <p>{{ $partido->clima_partido ?? 'N/A' }}</p>
            </div>

            <div class="col-span-6">
                <label class="form-label">Equipo Local</label>
                <p>{{ $partido->equipoLocal->nombre ?? 'N/A' }}</p>
            </div>

            <div class="col-span-6">
                <label class="form-label">Equipo Visitante</label>
                <p>{{ $partido->equipoVisitante->nombre ?? 'N/A' }}</p>
            </div>

            <div class="col-span-6">
                <label class="form-label">Estadio</label>
                <p>{{ $partido->estadio->nombre ?? 'N/A' }}</p>
            </div>

            <div class="col-span-6">
                <label class="form-label">Estado</label>
                <p>
                    @if($partido->estado == 'cancelado')
                        <span class="badge bg-danger">Cancelado</span>
                    @elseif($partido->estado == 'jugado')
                        <span class="badge bg-success">Jugado</span>
                    @elseif($partido->estado == 'pospuesto')
                        <span class="badge bg-warning text-dark">Pospuesto</span>
                    @else
                        <span class="badge bg-secondary">Programado</span>
                    @endif
                </p>
            </div>

            @if($partido->estado == 'cancelado' && $partido->motivo_cancelacion)
                <div class="col-span-12">
                    <label class="form-label">Motivo de cancelación</label>
                    <p>{{ $partido->motivo_cancelacion }}</p>
                </div>
            @endif

        </div>
    </div>
</div>

<div class="card form-card mb-4">
    <div class="card-header">Detalle de Goles</div>
    <div class="card-body">
        @if($goles->count())
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Minuto</th>
                            <th>Jugador</th>
                            <th>Equipo</th>
                            <th>Tipo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($goles as $gol)
                            <tr>
                                <td>{{ $gol->minuto }}'</td>
                                <td>
                                    {{ trim($gol->nombre . ' ' . ($gol->s_nombre ?? '') . ' ' . $gol->ap_pat . ' ' . ($gol->ap_mat ?? '')) }}
                                </td>
                                <td>
                                    @if($gol->fk_equipo == $partido->fk_equipo_local)
                                        {{ $partido->equipoLocal->nombre ?? 'N/A' }}
                                    @elseif($gol->fk_equipo == $partido->fk_equipo_visitante)
                                        {{ $partido->equipoVisitante->nombre ?? 'N/A' }}
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td>{{ $gol->tipo ?? 'Normal' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="mb-0">No hay goles registrados para este partido.</p>
        @endif
    </div>
</div>

<div class="card form-card">
    <div class="card-header">Amonestaciones</div>
    <div class="card-body">
        @if($amonestaciones->count())
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Minuto</th>
                            <th>Jugador</th>
                            <th>Equipo</th>
                            <th>Tarjeta</th>
                            <th>Motivo</th>
                            <th>Sanción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($amonestaciones as $amonestacion)
                            <tr>
                                <td>{{ $amonestacion->minuto }}'</td>
                                <td>
                                    {{ trim($amonestacion->nombre . ' ' . ($amonestacion->s_nombre ?? '') . ' ' . $amonestacion->ap_pat . ' ' . ($amonestacion->ap_mat ?? '')) }}
                                </td>
                                <td>
                                    @if($amonestacion->fk_equipo == $partido->fk_equipo_local)
                                        {{ $partido->equipoLocal->nombre ?? 'N/A' }}
                                    @elseif($amonestacion->fk_equipo == $partido->fk_equipo_visitante)
                                        {{ $partido->equipoVisitante->nombre ?? 'N/A' }}
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td>{{ $amonestacion->tipo_tarjeta }}</td>
                                <td>{{ $amonestacion->motivo ?? 'N/A' }}</td>
                                <td>{{ $amonestacion->sancion ?? 'N/A' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="mb-0">No hay amonestaciones registradas para este partido.</p>
        @endif

        <div class="form-actions mt-4">
            <a href="{{ route('partidos.index') }}" class="btn-secondary-soft">Volver</a>
        </div>
    </div>
</div>

@endsection