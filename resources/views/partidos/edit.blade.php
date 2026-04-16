@extends('layouts.app')

@section('content')

<div class="page-header">
    <div class="page-title-wrap">
        <h1>Editar Partido</h1>
        <p class="page-subtitle">Modifica la información del partido seleccionado</p>
    </div>
</div>

<div class="card form-card">
    <div class="card-header">Formulario</div>

    <div class="card-body">
        <form action="{{ route('partidos.update', $partido->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">

                <div class="col-span-6">
                    <label class="form-label">Fecha</label>
                    <input type="date" name="fecha"
                        class="form-control @error('fecha') is-invalid @enderror"
                        value="{{ old('fecha', $partido->fecha) }}">
                    @error('fecha')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-6">
                    <label class="form-label">Clima</label>
                    <input type="text" name="clima_partido"
                        class="form-control @error('clima_partido') is-invalid @enderror"
                        value="{{ old('clima_partido', $partido->clima_partido) }}">
                    @error('clima_partido')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-6">
                    <label class="form-label">Equipo Local</label>
                    <select name="fk_equipo_local"
                        class="form-select @error('fk_equipo_local') is-invalid @enderror">
                        <option value="">Seleccionar equipo</option>
                        @foreach($equipos as $equipo)
                            <option value="{{ $equipo->id }}"
                                {{ old('fk_equipo_local', $partido->fk_equipo_local) == $equipo->id ? 'selected' : '' }}>
                                {{ $equipo->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('fk_equipo_local')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-6">
                    <label class="form-label">Equipo Visitante</label>
                    <select name="fk_equipo_visitante"
                        class="form-select @error('fk_equipo_visitante') is-invalid @enderror">
                        <option value="">Seleccionar equipo</option>
                        @foreach($equipos as $equipo)
                            <option value="{{ $equipo->id }}"
                                {{ old('fk_equipo_visitante', $partido->fk_equipo_visitante) == $equipo->id ? 'selected' : '' }}>
                                {{ $equipo->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('fk_equipo_visitante')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-6">
                    <label class="form-label">Estadio</label>
                    <select name="fk_estadio"
                        class="form-select @error('fk_estadio') is-invalid @enderror">
                        <option value="">Seleccionar estadio</option>
                        @foreach($estadios as $estadio)
                            <option value="{{ $estadio->id }}"
                                {{ old('fk_estadio', $partido->fk_estadio) == $estadio->id ? 'selected' : '' }}>
                                {{ $estadio->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('fk_estadio')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-6">
                    <label class="form-label">Estado</label>
                    <select name="estado" id="estado"
                        class="form-select @error('estado') is-invalid @enderror">
                        <option value="">Seleccionar estado</option>
                        <option value="programado" {{ old('estado', $partido->estado) == 'programado' ? 'selected' : '' }}>Programado</option>
                        <option value="jugado" {{ old('estado', $partido->estado) == 'jugado' ? 'selected' : '' }}>Jugado</option>
                        <option value="cancelado" {{ old('estado', $partido->estado) == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                        <option value="pospuesto" {{ old('estado', $partido->estado) == 'pospuesto' ? 'selected' : '' }}>Pospuesto</option>
                    </select>
                    @error('estado')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-6" id="motivo_cancelacion_wrap"
                    style="{{ old('estado', $partido->estado) == 'cancelado' ? '' : 'display:none;' }}">
                    <label class="form-label">Motivo de cancelación</label>
                    <input type="text" name="motivo_cancelacion"
                        class="form-control @error('motivo_cancelacion') is-invalid @enderror"
                        value="{{ old('motivo_cancelacion', $partido->motivo_cancelacion) }}">
                    @error('motivo_cancelacion')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="form-actions mt-4">
                <button type="submit" class="btn btn-success">Actualizar</button>
                <a href="{{ route('partidos.index') }}" class="btn-secondary-soft">Cancelar</a>
            </div>

        </form>
    </div>
</div>

<script>
    const estadoSelect = document.getElementById('estado');
    const motivoWrap = document.getElementById('motivo_cancelacion_wrap');
    const motivoInput = document.querySelector('input[name="motivo_cancelacion"]');

    function toggleMotivo() {
        if (estadoSelect.value === 'cancelado') {
            motivoWrap.style.display = 'block';
        } else {
            motivoWrap.style.display = 'none';
            motivoInput.value = '';
        }
    }

    estadoSelect.addEventListener('change', toggleMotivo);
    toggleMotivo();
</script>

@endsection