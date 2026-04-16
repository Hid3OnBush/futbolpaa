@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span>Partidos</span>
                        <a href="{{ route('partidos.create') }}" class="btn btn-primary btn-sm">Crear Partido</a>
                    </div>
                </div>

                @if ($message = Session::get('success'))
                    <div class="alert alert-success m-4">{{ $message }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Equipo Local</th>
                                <th>Equipo Visitante</th>
                                <th>Estadio</th>
                                <th>Clima</th>
                                <th>Estado</th>
                                <th>Motivo cancelación</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($partidos as $partido)
                                <tr>
                                    <td>{{ $partido->fecha }}</td>
                                    <td>{{ $partido->equipoLocal->nombre ?? 'N/A' }}</td>
                                    <td>{{ $partido->equipoVisitante->nombre ?? 'N/A' }}</td>
                                    <td>{{ $partido->estadio->nombre ?? 'N/A' }}</td>
                                    <td>{{ $partido->clima_partido ?? 'N/A' }}</td>

                                    <td>
                                        @if($partido->estado == 'cancelado')
                                            <span class="badge bg-danger">Cancelado</span>
                                        @elseif($partido->estado == 'jugado')
                                            <span class="badge bg-success">Jugado</span>
                                        @elseif($partido->estado == 'pospuesto')
                                            <span class="badge bg-warning text-dark">Pospuesto</span>
                                        @else
                                            <span class="badge bg-secondary">Programado</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($partido->estado == 'cancelado')
                                            {{ $partido->motivo_cancelacion ?? '-' }}
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td>
                                        <a href="{{ route('partidos.show', $partido->id) }}" class="btn btn-sm btn-info">Ver</a>
                                        <a href="{{ route('partidos.edit', $partido->id) }}" class="btn btn-sm btn-warning">Editar</a>
                                        <form action="{{ route('partidos.destroy', $partido->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro?')">
                                                Eliminar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">No hay partidos registrados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="m-3">
                    {!! $partidos->links() !!}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection