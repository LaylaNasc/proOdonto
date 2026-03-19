<nav class="navbar navbar-expand-lg navbar-dark header">
    <div class="container d-flex align-items-center justify-content-between gap-3">

        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
            <img src="{{ asset('assets/img/logoOdonto.png') }}" alt="Pró-Odonto" class="logo-nav">
            <span class="d-none d-md-inline fw-semibold text-white">
                Pró Odonto
            </span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
            aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <ul class="navbar-nav ms-auto align-items-center gap-2 flex-wrap">

                <li class="nav-item">
                    <a class="nav-link"
                        href="{{ route('dentista.dashboard') }}">
                        Dashboard
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle p-medium text-white" href="#" data-bs-toggle="dropdown">
                        Pacientes
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item p-medium" href="{{ route('pacientes.index')}}">
                                Gerenciar Pacientes
                            </a>
                        </li>
                    </ul>
                </li>
                   <li class="nav-item">
                    <a class="nav-link"
                        href="">
                        Faturamento
                    </a>
                </li>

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
