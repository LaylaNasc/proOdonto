<ul class="navbar-nav ms-auto mb-2 mb-lg-0">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
           href="{{ route('dashboard') }}">
            Dashboard
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('pacientes.*') ? 'active' : '' }}"
           href="{{ route('pacientes.index') }}">
            Meus pacientes
        </a>
    </li>

    {{-- Ex: prontuários, evolução, relatórios de prótese --}}
</ul>
