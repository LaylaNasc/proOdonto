<ul class="navbar-nav ms-auto mb-2 mb-lg-0">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('paciente.dashboard') ? 'active' : '' }}"
           href="{{ route('paciente.dashboard') }}">
            Minha conta
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('paciente.proteses') ? 'active' : '' }}"
           href="{{ route('paciente.proteses') }}">
            Minhas próteses
        </a>
    </li>
</ul>
