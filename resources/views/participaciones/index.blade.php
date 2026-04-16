@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span>Participaciones</span>
                        <a href="{{ route('participaciones.create') }}" class="btn btn-primary btn-sm">
                            Nueva Participación
                        </a>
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
                                <th>Titular</th>
                                <th>Entrada</th>
                                <th>Salida</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($participaciones as $participacion)
                                <tr>
                                    <td>
                                        {{ $participacion->partido->equipoLocal->nombre ?? 'N/A' }}
                                        vs
                                        {{ $participacion->partido->equipoVisitante->nombre ?? 'N/A' }}
                                    </td>

                                    <td>
                                        {{ $participacion->jugador->nombre ?? 'N/A' }}
                                        {{ $participacion->jugador->s_nombre ?? '' }}
                                        {{ $participacion->jugador->ap_pat ?? '' }}
                                        {{ $participacion->jugador->ap_mat ?? '' }}
                                    </td>

                                    <td>{{ $participacion->titular ? 'Sí' : 'No' }}</td>

                                    <td>
                                        {{ $participacion->minutos_entrada ? $participacion->minutos_entrada . '\'' : '-' }}
                                    </td>

                                    <td>
                                        {{ $participacion->minutos_salida ? $participacion->minutos_salida . '\'' : '-' }}
                                    </td>

                                    <td>
                                        <a href="{{ route('participaciones.show', $participacion->id) }}" class="btn btn-sm btn-info">Ver</a>
                                        <a href="{{ route('participaciones.edit', $participacion->id) }}" class="btn btn-sm btn-warning">Editar</a>

                                        <form action="{{ route('participaciones.destroy', $participacion->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro?')">
                                                Eliminar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {!! $participaciones->links() !!}
            </div>
        </div>
    </div>
</div>
@endsection