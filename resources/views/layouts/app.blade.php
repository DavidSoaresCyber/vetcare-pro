<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'VetCare Pro')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}?v=2">
</head>
<body>
    @php
        $menu = [
            ['tutors.*', 'tutors.index', '👥 Tutores'],
            ['pets.*', 'pets.index', '🐾 Animais'],
            ['veterinarios.*', 'veterinarios.index', '🩺 Veterinários'],
            ['doencas.*', 'doencas.index', '🧬 Doenças'],
            ['consultas.*', 'consultas.index', '📅 Consultas'],
        ];
    @endphp

    <nav class="main-nav">
        <div class="nav-inner">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-mark">✚</span>
                <span>VetCare <strong>Pro</strong><small>GESTÃO VETERINÁRIA</small></span>
            </a>

            <div class="nav-links">
                @foreach ($menu as [$pattern, $route, $label])
                    <a href="{{ route($route) }}"
                       class="{{ request()->routeIs($pattern) ? 'active' : '' }}">{{ $label }}</a>
                @endforeach
            </div>
        </div>
    </nav>

    <main class="page-container">
        @include('partials.alerts')
        @yield('content')
        <footer class="site-footer">VetCare Pro <span>•</span> Cuidado, organização e gestão em um só lugar.</footer>
    </main>
</body>
</html>
