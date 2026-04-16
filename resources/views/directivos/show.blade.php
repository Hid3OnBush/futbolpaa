@extends('layouts.app')

@section('content')

<div class="page-header">
    <div class="page-title-wrap">
        <h1>Detalle del Directivo</h1>
        <p class="page-subtitle">Información completa del directivo</p>
    </div>
</div>

<div class="card form-card">
    <div class="card-header">Información</div>

    <div class="card-body">
        <div class="form-grid">

            <div class="col-span-6">
                <label class="form-label">Nombre</label>
                <p>{{ $directivo->nombre }}</p>
            </div>

            <div class="col-span-6">
                <label class="form-label">Puesto</label>
                <p>{{ $directivo->puesto }}</p>
            </div>

            <div class="col-span-6">
                <label class="form-label">Teléfono</label>
                <p>{{ $directivo->telefono ?? '-' }}</p>
            </div>

            <div class="col-span-6">
                <label class="form-label">Correo</label>
                <p>{{ $directivo->correo ?? '-' }}</p>
            </div>

            <div class="col-span-12">
                <label class="form-label">Equipo</label>
                <p>{{ $directivo->equipo->nombre ?? 'N/A' }}</p>
            </div>

        </div>

        <div class="form-actions mt-4">
            <a href="{{ route('directivos.index') }}" class="btn-secondary-soft">Volver</a>
        </div>
    </div>
</div>

@endsection