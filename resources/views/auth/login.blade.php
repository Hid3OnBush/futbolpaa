@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="page-title-wrap">
        <h1>Iniciar sesión</h1>
        <p class="page-subtitle">Accede al sistema</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-xl-5 col-lg-6 col-md-8">
        <div class="card login-panel-card">

            <!-- HEADER -->
            <div class="card-header login-panel-header">
                <div class="login-icon-wrap">
                    <i class="fa-solid fa-right-to-bracket"></i>
                </div>
                <div>
                    <h3 class="mb-1">Bienvenido</h3>
                    <p class="mb-0 text-muted">Ingresa tus credenciales</p>
                </div>
            </div>

            <!-- BODY -->
            <div class="card-body">
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- EMAIL -->
                    <div class="form-group mb-3">
                        <label class="form-label">Correo electrónico</label>
                        <input type="email" name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}"
                            placeholder="ejemplo@correo.com"
                            required autofocus>

                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- PASSWORD -->
                    <div class="form-group mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Ingresa tu contraseña"
                            required>

                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- OPCIONES -->
                    <div class="login-options mb-4">
                    <div class="form-check login-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">
                            Recordarme
                        </label>
                    </div>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="login-forgot-link">
                            ¿Olvidaste tu contraseña?
                        </a>
                    @endif
                    </div>

                    <!-- BOTÓN -->
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg login-submit-btn">
                            Entrar
                        </button>
                    </div>

                    <!-- LINK REGISTER -->
                    <div class="text-center mt-3">
                        <small class="text-muted">
                            ¿No tienes cuenta?
                            <a href="{{ route('register') }}" class="login-forgot-link">
                                Regístrate
                            </a>
                        </small>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>
@endsection