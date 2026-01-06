<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    {{-- Fonte padrão do Breeze --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    {{-- Tailwind/Alpine do Breeze --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Bootstrap + seus estilos --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('assets/css/globalStyles.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>

<body class="font-sans antialiased">

    {{-- shell geral pra grudar o footer no rodapé --}}
    <div class="app-shell">

        {{-- NAV DINÂMICO VIA STRATEGY --}}
        @php
            /** @var \App\Models\User|null $user */
            $user = auth()->user();
            $navRenderService = app(\App\Services\NavRenderService::class);
            $navHtml = $navRenderService->renderFor($user);
        @endphp

        {!! $navHtml !!}

        {{-- Título de página (opcional) --}}
        @isset($header)
            <header class="page-header shadow-sm">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        {{-- Conteúdo da página --}}
        <main class="page-content">
            {{ $slot }}
        </main>

        {{-- FOOTER --}}
        <footer class="app-footer footer">
            <div class="container">
                <p class="mb-0 p-regular">
                    © {{ date('Y') }} Copyright: Clínica Odontológica Pró Odonto
                </p>
            </div>
        </footer>
    </div>

    {{-- Scr ipts Bootstrap / jQuery --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
    <script src="{{ asset('assets/js/mascaras.js') }}"></script>

    {{-- Toggle de tema claro/escuro --}}
    <script>
        (function() {
            const body = document.body;
            const storedTheme = localStorage.getItem('proodonto-theme');

            if (storedTheme === 'dark') {
                body.setAttribute('data-theme', 'dark');
            }

            const btn = document.getElementById('themeToggle');
            if (!btn) return;

            // estado inicial do ícone
            if (body.getAttribute('data-theme') === 'dark') {
                btn.innerHTML =
                    '<i class="fa-regular fa-sun me-1"></i><span class="d-none d-lg-inline">Modo claro</span>';
            } else {
                btn.innerHTML =
                    '<i class="fa-regular fa-moon me-1"></i><span class="d-none d-lg-inline">Modo escuro</span>';
            }

            btn.addEventListener('click', function() {
                const isDark = body.getAttribute('data-theme') === 'dark';

                if (isDark) {
                    body.removeAttribute('data-theme');
                    localStorage.setItem('proodonto-theme', 'light');
                    this.innerHTML =
                        '<i class="fa-regular fa-moon me-1"></i><span class="d-none d-lg-inline">Modo escuro</span>';
                } else {
                    body.setAttribute('data-theme', 'dark');
                    localStorage.setItem('proodonto-theme', 'dark');
                    this.innerHTML =
                        '<i class="fa-regular fa-sun me-1"></i><span class="d-none d-lg-inline">Modo claro</span>';
                }
            });
        })();
    </script>
</body>

</html>
