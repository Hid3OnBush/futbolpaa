@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span>Goles</span>
                        <a href="{{ route('goles.create') }}" class="btn btn-primary btn-sm">Registrar Gol</a>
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
                                <th>Minuto</th>
                                <th>Tipo</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($goles as $gol)
                                <tr>
                                    <!-- PARTIDO -->
                                    <td>
                                        {{ $gol->partido->equipoLocal->nombre ?? 'Local' }}
                                        vs
                                        {{ $gol->partido->equipoVisitante->nombre ?? 'Visitante' }}
                                    </td>

                                    <!-- JUGADOR -->
                                    <td>
                                        {{ trim($gol->jugador->nombre . ' ' . ($gol->jugador->s_nombre ?? '') . ' ' . $gol->jugador->ap_pat . ' ' . ($gol->jugador->ap_mat ?? '')) }}
                                    </td>

                                    <!-- EQUIPO -->
                                    <td>
                                        {{ $gol->jugador->equipo->nombre ?? 'Sin equipo' }}
                                    </td>

                                    <!-- MINUTO -->
                                    <td>{{ $gol->minuto }}'</td>

                                    <!-- TIPO -->
                                    <td>
                                        <span class="badge bg-info text-dark">
                                            {{ $gol->tipo }}
                                        </span>
                                    </td>

                                    <!-- ACCIONES -->
                                    <td>
                                        <a href="{{ route('goles.edit', $gol->id) }}" class="btn btn-sm btn-warning">Editar</a>
                                        <form action="{{ route('goles.destroy', $gol->id) }}" method="POST" style="display:inline;">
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
                                    <td colspan="6" class="text-center">No hay goles registrados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="m-3">
                    {!! $goles->links() !!}
                </div>

            </div>
        </div>
    </div>
</div>
@endsection