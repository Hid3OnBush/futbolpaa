@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span>Equipos</span>
                        <a href="{{ route('equipos.create') }}" class="btn btn-primary btn-sm">Crear Equipo</a>
                    </div>
                </div>

                @if ($message = Session::get('success'))
                    <div class="alert alert-success m-4">{{ $message }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Logo</th>
                                <th>Nombre</th>
                                <th>Población</th>
                                <th>Estadio</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($equipos as $equipo)
                                <tr>
                                    <td>
                                        @if($equipo->logo)
                                            <img src="{{ route('equipos.logo', $equipo->id) }}" alt="Logo" style="max-width: 50px; height: 50px; object-fit: cover; border-radius: 3px;">
                                        @else
                                            <span class="text-muted">Sin logo</span>
                                        @endif
                                    </td>
                                    <td>{{ $equipo->nombre }}</td>
                                    <td>{{ $equipo->poblacion }}</td>
                                    <td>{{ $equipo->estadio ? $equipo->estadio->nombre . ' - ' . $equipo->estadio->lugar : 'N/A' }}</td>
                                    <td>
                                        <a href="{{ route('equipos.show', $equipo->id) }}" class="btn btn-sm btn-info">Ver</a>
                                        <a href="{{ route('equipos.edit', $equipo->id) }}" class="btn btn-sm btn-warning">Editar</a>
                                        <form action="{{ route('equipos.destroy', $equipo->id) }}" method="POST" style="display:inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro?')">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {!! $equipos->links() !!}
            </div>
        </div>
    </div>
</div>
@endsection
