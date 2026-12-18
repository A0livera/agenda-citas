@props(['titulo'])
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $titulo }} | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/fondo.js'])
</head>
<body class="flex min-h-screen flex-col bg-white text-tinta antialiased">
    {{-- El panel es una herramienta de trabajo: ahí no hay fondo animado. --}}
    @unless (request()->routeIs('panel', 'panel.*'))
        <canvas id="fondo" class="pointer-events-none fixed inset-0 -z-10 size-full" aria-hidden="true"></canvas>
    @endunless
    @if (config('agenda.demostracion'))
        <p class="bg-amber-100 px-5 py-2.5 text-center text-sm font-medium text-amber-900">
            Demostración pública: no escribas datos reales. Todo se borra cada cierto tiempo.
        </p>
    @endif
    <header class="border-b border-slate-200 bg-white">
        <nav class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-x-4 gap-y-2 px-5 py-4" aria-label="Principal">
            <a href="{{ route('inicio') }}" class="text-lg font-bold text-marca">{{ config('app.name') }}</a>

            @auth
                <div class="flex items-center gap-5">
                    <a href="{{ route('panel') }}" class="font-medium hover:underline">Citas</a>
                    <a href="{{ route('panel.servicios.index') }}" class="font-medium hover:underline">Servicios</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="cursor-pointer font-medium hover:underline">Cerrar sesión</button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="font-medium hover:underline">Iniciar sesión</a>
            @endauth
        </nav>
    </header>

    <main class="mx-auto w-full max-w-5xl flex-1 px-5 py-10">
        @if (session('aviso'))
            <p role="status" class="mb-8 rounded-lg bg-emerald-50 px-4 py-3 text-emerald-900">{{ session('aviso') }}</p>
        @endif

        {{ $slot }}
    </main>

    <footer class="border-t border-slate-200 bg-white px-5 py-6 text-center text-sm text-slate-600">
        Proyecto de demostración con datos ficticios
    </footer>
</body>
</html>
