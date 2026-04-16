<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>

<body>
    <div id="app" class="app-layout">

        <!-- SIDEBAR -->
        <aside class="sidebar text-white">
            <div>
                <div class="sidebar-brand">
                    <div class="brand-logo">
                        <i class="fa-solid fa-futbol"></i>
                    </div>
                    <div>
                        <h4 class="mb-0">PANEL SOCCER</h4>
                        <small>Sistema deportivo</small>
                    </div>
                </div>

                @auth
                    <div class="sidebar-section-title">Menú</div>

                    <ul class="nav flex-column sidebar-nav">

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('equipos.*') ? 'active-link' : '' }}"
                               href="{{ route('equipos.index') }}">
                                <i class="fa-solid fa-trophy"></i>
                                <span>Equipos</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('estadios.*') ? 'active-link' : '' }}"
                               href="{{ route('estadios.index') }}">
                                <i class="fa-solid fa-city"></i>
                                <span>Estadios</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('jugadores.*') ? 'active-link' : '' }}"
                               href="{{ route('jugadores.index') }}">
                                <i class="fa-solid fa-user"></i>
                                <span>Jugadores</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('partidos.*') ? 'active-link' : '' }}"
                               href="{{ route('partidos.index') }}">
                                <i class="fa-solid fa-futbol"></i>
                                <span>Partidos</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('participaciones.*') ? 'active-link' : '' }}"
                               href="{{ route('participaciones.index') }}">
                                <i class="fa-solid fa-clipboard-list"></i>
                                <span>Participaciones</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('goles.*') ? 'active-link' : '' }}"
                               href="{{ route('goles.index') }}">
                                <i class="fa-solid fa-bullseye"></i>
                                <span>Goles</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('amonestaciones.*') ? 'active-link' : '' }}"
                               href="{{ route('amonestaciones.index') }}">
                                <i class="fa-solid fa-square"></i>
                                <span>Amonestaciones</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('directivos.*') ? 'active-link' : '' }}"
                               href="{{ route('directivos.index') }}">
                                <i class="fa-solid fa-user-tie"></i>
                                <span>Directivos</span>
                            </a>
                        </li>

                    </ul>
                @endauth

                @guest
                    <hr class="sidebar-divider">

                    <ul class="nav flex-column sidebar-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="fa-solid fa-lock"></i>
                                <span>Login</span>
                            </a>
                        </li>

                        @if (Route::has('register'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register') }}">
                                    <i class="fa-solid fa-user-plus"></i>
                                    <span>Register</span>
                                </a>
                            </li>
                        @endif
                    </ul>
                @endguest
            </div>

            <div class="sidebar-footer">
                <small>© {{ date('Y') }} PROGRAMACIÓN WEB</small>
            </div>
        </aside>

        <!-- CONTENIDO -->
        <div class="content-area">

            <!-- TOPBAR -->
            <nav class="topbar navbar navbar-expand-lg">
                <div class="container-fluid px-4">
                    <div>
                        <div class="topbar-title">Dashboard</div>
                        <div class="topbar-subtitle">Panel administrativo</div>
                    </div>

                    <ul class="navbar-nav ms-auto">
                        @auth
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle user-dropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fa-solid fa-circle-user me-2"></i>{{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                    <a class="dropdown-item"
                                       href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fa-solid fa-right-from-bracket me-2"></i>Logout
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endauth
                    </ul>
                </div>
            </nav>

            <!-- MAIN -->
            <main class="main-content">
                @yield('content')
            </main>

        </div>
    </div>
</body>
</html>