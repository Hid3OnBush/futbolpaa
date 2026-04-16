@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span>Estadios</span>
                        <a href="{{ route('estadios.create') }}" class="btn btn-primary btn-sm">Crear Estadio</a>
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
                                <th>Lugar</th>
                                <th>Capacidad</th>
                                <th>Clima</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($estadios as $estadio)
                                <tr>
                                    <td>{{ $estadio->nombre }}</td>
                                    <td>{{ $estadio->lugar }}</td>
                                    <td>{{ $estadio->capacidad }}</td>
                                    <td>{{ $estadio->clima }}</td>
                                    <td>
                                        <a href="{{ route('estadios.edit', $estadio->id) }}" class="btn btn-sm btn-warning">Editar</a>
                                        <form action="{{ route('estadios.destroy', $estadio->id) }}" method="POST" style="display:inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro?')">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {!! $estadios->links() !!}
            </div>
        </div>
    </div>
</div>
@endsection
