@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">

                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Jugadores</span>
                    <a href="{{ route('jugadores.create') }}" class="btn btn-primary btn-sm">
                         Nuevo Jugador
                    </a>
                </div>

                @if ($message = Session::get('success'))
                    <div class="alert alert-success m-4">{{ $message }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>Nombre Completo</th>
                                <th>Equipo</th>
                                <th>Puesto</th>
                                <th>Género</th>
                                <th>Fecha Nacimiento</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($jugadores as $jugador)
                                <tr>
                                    <td>
                                        {{ trim(
                                            ($jugador->nombre ?? '') . ' ' .
                                            ($jugador->s_nombre ?? '') . ' ' .
                                            ($jugador->ap_pat ?? '') . ' ' .
                                            ($jugador->ap_mat ?? '')
                                        ) }}
                                    </td>

                                    <td>{{ $jugador->equipo->nombre ?? 'N/A' }}</td>

                                    <td>{{ $jugador->puesto }}</td>

                                    <td>
                                        <span class="badge bg-{{ $jugador->genero == 'M' ? 'primary' : 'info' }}">
                                            {{ $jugador->genero == 'M' ? 'Masculino' : 'Femenino' }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $jugador->fecha_nac 
                                            ? \Carbon\Carbon::parse($jugador->fecha_nac)->format('d/m/Y') 
                                            : '-' }}
                                    </td>

                                    <td class="text-center">
                                        <a href="{{ route('jugadores.show', $jugador->id) }}" class="btn btn-sm btn-info">
                                            Ver
                                        </a>

                                        <a href="{{ route('jugadores.edit', $jugador->id) }}" class="btn btn-sm btn-warning">
                                            Editar
                                        </a>

                                        <form action="{{ route('jugadores.destroy', $jugador->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('¿Estás seguro?')">
                                                Eliminar
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        No hay jugadores registrados.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                <div class="m-3">
                    {!! $jugadores->links() !!}
                </div>

            </div>
        </div>
    </div>
</div>
@endsection