@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span>Amonestaciones</span>
                        <a href="{{ route('amonestaciones.create') }}" class="btn btn-primary btn-sm">Registrar Amonestación</a>
                    </div>
                </div>

                @if ($message = Session::get('success'))
                    <div class="alert alert-success m-4">{{ $message }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Partido</th>
                                <th>Jugador</th>
                                <th>Equipo</th>
                                <th>Tarjeta</th>
                                <th>Minuto</th>
                                <th>Motivo</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($amonestaciones as $amonestacion)
                                <tr>
                                    <td>
                                        {{ $amonestacion->partido->equipoLocal->nombre ?? 'Local' }}
                                        vs
                                        {{ $amonestacion->partido->equipoVisitante->nombre ?? 'Visitante' }}
                                    </td>

                                    <td>
                                        {{ trim($amonestacion->jugador->nombre . ' ' . ($amonestacion->jugador->s_nombre ?? '') . ' ' . $amonestacion->jugador->ap_pat . ' ' . ($amonestacion->jugador->ap_mat ?? '')) }}
                                    </td>

                                    <td>
                                        {{ $amonestacion->jugador->equipo->nombre ?? 'Sin equipo' }}
                                    </td>

                                    <td>
                                        @if($amonestacion->tipo_tarjeta == 'Amarilla')
                                            <span class="badge bg-warning text-dark">Amarilla</span>
                                        @else
                                            <span class="badge bg-danger">Roja</span>
                                        @endif
                                    </td>

                                    <td>{{ $amonestacion->minuto }}'</td>

                                    <td>{{ $amonestacion->motivo ?? '-' }}</td>

                                    <td>
                                        <a href="{{ route('amonestaciones.edit', $amonestacion->id) }}" class="btn btn-sm btn-warning">Editar</a>
                                        <form action="{{ route('amonestaciones.destroy', $amonestacion->id) }}" method="POST" style="display:inline;">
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
                                    <td colspan="7" class="text-center">No hay amonestaciones registradas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="m-3">
                    {!! $amonestaciones->links() !!}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection