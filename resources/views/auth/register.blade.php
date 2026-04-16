@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="page-title-wrap">
        <h1>Registro</h1>
        <p class="page-subtitle">Crea una cuenta en el sistema</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-xl-5 col-lg-6 col-md-8">
        <div class="card login-panel-card">

            <div class="card-header login-panel-header">
                <div class="login-icon-wrap">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
                <div>
                    <h3 class="mb-1">Crear cuenta</h3>
                    <p class="mb-0 text-muted">Llena los datos para registrarte</p>
                </div>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- NOMBRE -->
                    <div class="form-group mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}"
                            placeholder="Tu nombre"
                            required>

                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- EMAIL -->
                    <div class="form-group mb-3">
                        <label class="form-label">Correo</label>
                        <input type="email" name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}"
                            placeholder="ejemplo@correo.com"
                            required>

                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- PASSWORD -->
                    <div class="form-group mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Crea una contraseña"
                            required>

                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- CONFIRM -->
                    <div class="form-group mb-4">
                        <label class="form-label">Confirmar contraseña</label>
                        <input type="password" name="password_confirmation"
                            class="form-control"
                            placeholder="Repite tu contraseña"
                            required>
                    </div>

                    <!-- BOTÓN -->
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg login-submit-btn">
                            Crear cuenta
                        </button>
                    </div>

                    <!-- LINK LOGIN -->
                    <div class="text-center mt-3">
                        <small class="text-muted">
                            ¿Ya tienes cuenta?
                            <a href="{{ route('login') }}" class="login-forgot-link">
                                Inicia sesión
                            </a>
                        </small>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection