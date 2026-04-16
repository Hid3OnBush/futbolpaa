@extends('layouts.app')

@section('content')

<div class="page-header">
    <div class="page-title-wrap">
        <h1>Crear Equipo</h1>
        <p class="page-subtitle">Registra un nuevo equipo en el sistema</p>
    </div>
</div>

<div class="card form-card">
    <div class="card-header">Formulario</div>

    <div class="card-body">
        <form action="{{ route('equipos.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-grid">

                <div class="col-span-6">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre"
                        class="form-control @error('nombre') is-invalid @enderror"
                        value="{{ old('nombre') }}">
                    @error('nombre')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-6">
                    <label class="form-label">Población</label>
                    <input type="number" name="poblacion"
                        class="form-control @error('poblacion') is-invalid @enderror"
                        value="{{ old('poblacion') }}">
                    @error('poblacion')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-6">
                    <label class="form-label">Estadio</label>
                    <select name="fk_estadio"
                        class="form-select @error('fk_estadio') is-invalid @enderror">
                        <option value="">Seleccionar (opcional)</option>
                        @foreach($estadios as $estadio)
                            <option value="{{ $estadio->id }}"
                                {{ old('fk_estadio') == $estadio->id ? 'selected' : '' }}>
                                {{ $estadio->nombre }} - {{ $estadio->lugar }}
                            </option>
                        @endforeach
                    </select>
                    @error('fk_estadio')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-6">
                    <label class="form-label">Logo (Imagen)</label>
                    <input type="file" name="logo"
                        class="form-control @error('logo') is-invalid @enderror"
                        accept="image/*">
                    @error('logo')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="form-actions mt-4">
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('equipos.index') }}" class="btn-secondary-soft">Cancelar</a>
            </div>

        </form>
    </div>
</div>

@endsection