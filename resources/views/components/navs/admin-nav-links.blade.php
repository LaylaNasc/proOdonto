<nav class="navbar navbar-expand-lg navbar-dark header">
    <div class="container d-flex align-items-center justify-content-between gap-3">

        {{-- Logo --}}
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
            <img src="{{ asset('assets/img/logoOdonto.png') }}" alt="Pró-Odonto" class="logo-nav">
            <span class="d-none d-md-inline fw-semibold text-white">
                Pró Odonto
            </span>
        </a>

        {{-- Botão mobile --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
            aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Links --}}
        <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <ul class="navbar-nav ms-auto align-items-center gap-2 flex-wrap">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                        href="{{ route('dashboard') }}">
                        Dashboard
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle p-medium text-white" href="#" data-bs-toggle="dropdown">
                        Usuário
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item p-medium" href="{{ route('usuarios.index') }}">
                                Gerenciar Usuários
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item p-medium" href="{{ route('convenios.index') }}">
                                Gerenciar Convênios
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item p-medium" href="">
                                Gerenciar Pacientes
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white p-medium" href="#">
                        Log
                    </a>
                </li>

                {{-- Toggle claro/escuro --}}
                <li class="nav-item">
                    {{-- <button type="button" class="btn btn-sm btn-light rounded-pill theme-toggle-btn" id="themeToggle">
                        <i class="fa-regular fa-moon me-1"></i>
                        <span class="d-none d-lg-inline">Modo escuro</span>
                    </button> --}}
                    <button type="button" class="btn btn-sm btn-outline-light rounded-pill theme-toggle-btn"
                        id="themeToggle">
                        <i class="fa-regular fa-moon"></i>
                    </button>
                </li>

                {{-- Perfil e Logout --}}
                <li class="nav-item dropdown">
                    <div class="gap-1 text-white d-flex align-items-center dropdown-toggle" style="width: fit-content"
                        id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                        {{-- <img src="/assets/img/icons/user.svg" alt="Ícone de usuário"> --}}
                        <p class="m-0 text-white p-medium-bold">
                            Olá, {{ Auth::user()->name ?? Auth::user()->username }}
                        </p>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                        <li>
                            <a class="dropdown-item p-medium" href="{{ route('profile.edit') }}">
                                Editar Perfil
                            </a>
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="gap-2 dropdown-item d-flex align-items-center p-medium">
                                    <img src="/assets/img/icons/SignOut.svg" alt="Ícone de deslogar">
                                    Sair
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>

            </ul>
        </div>
    </div>
</nav>
