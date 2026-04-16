@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">Editar Equipo</div>
        <div class="card-body">
            <form action="{{ route('equipos.update', $equipo->id) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="form-group mb-3">
                    <label>Nombre</label>
                    <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ $equipo->nombre }}" required>
                    @error('nombre')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group mb-3">
                    <label>Población</label>
                    <input type="number" name="poblacion" class="form-control @error('poblacion') is-invalid @enderror" value="{{ $equipo->poblacion }}" required>
                    @error('poblacion')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group mb-3">
                    <label>Estadio</label>
                    <select name="fk_estadio" class="form-control @error('fk_estadio') is-invalid @enderror">
                        <option value="">Seleccionar estadio (opcional)</option>
                        @foreach($estadios as $estadio)
                            <option value="{{ $estadio->id }}" {{ $equipo->fk_estadio == $estadio->id ? 'selected' : '' }}>{{ $estadio->nombre }} - {{ $estadio->lugar }}</option>
                        @endforeach
                    </select>
                    @error('fk_estadio')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group mb-3">
                    <label>Logo (Imagen)</label>
                    <input type="file" name="logo" class="form-control @error('logo') is-invalid @enderror" accept="image/*">
                    @error('logo')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <button type="submit" class="btn btn-success">Actualizar</button>
                <a href="{{ route('equipos.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
@endsection
