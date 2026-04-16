@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span>Directivos</span>
                        <a href="{{ route('directivos.create') }}" class="btn btn-primary btn-sm">Crear Directivo</a>
                    </div>
                </div>

                @if ($message = Session::get('success'))
                    <div class="alert alert-success m-4">{{ $message }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Puesto</th>
                                <th>Teléfono</th>
                                <th>Correo</th>
                                <th>Equipo</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($directivos as $directivo)
                                <tr>
                                    <td>{{ $directivo->nombre }}</td>
                                    <td>{{ $directivo->puesto }}</td>
                                    <td>{{ $directivo->telefono ?? '-' }}</td>
                                    <td>{{ $directivo->correo ?? '-' }}</td>
                                    <td>{{ $directivo->equipo->nombre ?? 'N/A' }}</td>
                                    <td>
                                        <a href="{{ route('directivos.show', $directivo->id) }}" class="btn btn-sm btn-info">Ver</a>
                                        <a href="{{ route('directivos.edit', $directivo->id) }}" class="btn btn-sm btn-warning">Editar</a>
                                        <form action="{{ route('directivos.destroy', $directivo->id) }}" method="POST" style="display:inline;">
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
                                    <td colspan="6" class="text-center">No hay directivos registrados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="m-3">
                    {!! $directivos->links() !!}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection