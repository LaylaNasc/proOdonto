@props(['pageTitle' => 'Pro Odonto', 'fullScreen' => false, 'hideNav' => false])

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle }}</title>
    <link rel="icon" href="" type="image/x-icon">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
          crossorigin="anonymous">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/globalStyles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>

<body class="{{ $fullScreen ? 'login-modern' : '' }}">

    {{-- NAVBAR único, com estratégia --}}
    @unless ($fullScreen || $hideNav)
        <nav class="navbar navbar-expand-lg navbar-dark header">
            <div class="container justify-content-lg-between d-flex gap-3">

                {{-- Logo / link para home do admin --}}
                <a class="navbar-brand"
                   href="{{ auth()->check() ? route('dashboard') : url('/') }}">
                    <img src="{{ asset('assets/img/logoOdonto.png') }}" alt="Pró-Odonto">
                </a>

                @php
                    /** @var \App\Models\User|null $user */
                    $user = auth()->user();
                    /** @var \App\Services\NavRenderService $navRenderService */
                    $navRenderService = app(\App\Services\NavRenderService::class);
                    $navHtml = $navRenderService->renderFor($user);
                @endphp

                {{-- HTML vindo da estratégia --}}
                {!! $navHtml !!}

                {{-- Slot opcional para header background, se existir --}}
                {{ $headerBackground ?? null }}
            </div>
        </nav>
    @endunless

    {{ $slot }}

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
    <script src="{{ asset('assets/js/mascaras.js') }}"></script>
</body>
</html>
